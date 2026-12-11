<?php

namespace App\Http\Livewire\Trips;

use App\Mail\TripUpdatesMail;
use App\Models\DeliveryNote;
use App\Models\Driver;
use App\Models\Horse;
use App\Models\Trailer;
use App\Models\Trip;
use App\Models\TripStatus;
use App\Models\TripTransportOrder;
use App\Models\Vehicle;
use App\Services\Cartrack\CartrackSyncService;
use App\Services\FanTracker\FanTrackerSyncService;
use App\Services\EzyTrack\EzyTrackSyncService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class TripStatusManager extends Component
{
    // ── Trip header scalars ───────────────────────────────────────────────────
    public ?int    $trip_id                 = null;
    public ?string $trip_number             = null;
    public ?string $trip_status             = null;
    public ?string $selectedStatus          = null;
    public ?string $trip_status_date        = null;
    public ?string $trip_status_description = null;
    public bool    $customer_updates        = false;

    // ── Mileage / hours ───────────────────────────────────────────────────────
    public $starting_mileage = null;
    public $ending_mileage   = null;
    public $starting_hours   = null;
    public $ending_hours     = null;

    // ── Freight ───────────────────────────────────────────────────────────────
    public ?int   $currency_id             = null;
    public string $freight_calculation     = '';
    public string $calculation_measurement = '';

    // ── Trip scalar flags ─────────────────────────────────────────────────────
    public bool    $trip_transporter_agreement = false;
    public ?string $trip_cargo_type            = null;

    // ── Routing ───────────────────────────────────────────────────────────────
    public bool  $useTtoPath = false;
    public array $tto_ids    = [];

    // ── NEW path: per-TTO delivery note data ──────────────────────────────────
    public array $deliveryNotes = [];

    // ── LEGACY path: flat properties ─────────────────────────────────────────
    public ?string $cargo_type                    = null;
    public ?int    $units_of_measure_id           = null;
    public ?string $loaded_date                   = null;
    public   $distance                      = null;
    public   $loaded_quantity               = null;
    public   $loaded_litreage               = null;
    public   $loaded_litreage_at_20         = null;
    public   $loaded_weight                 = null;
    public   $loaded_rate                   = null;
    public   $loaded_freight                = null;
    public   $transporter_loaded_rate       = null;
    public   $transporter_loaded_freight    = null;
    public ?string $offloaded_date                = null;
    public   $offloaded_quantity            = null;
    public   $offloaded_litreage            = null;
    public   $offloaded_litreage_at_20      = null;
    public   $offloaded_weight              = null;
    public   $offloaded_distance            = null;
    public   $offloaded_rate                = null;
    public   $offloaded_freight             = null;
    public   $transporter_offloaded_rate    = null;
    public   $transporter_offloaded_freight = null;
    public ?string $comments                      = null;
    public ?int    $legacy_delivery_note_id       = null;

    // ── Liquid dips / shoretank readings (both paths share the field names) ──
    public   $loaded_dip_litreage           = null;
    public   $loaded_dip_litreage_at_20     = null;
    public   $offloaded_dip_litreage        = null;
    public   $offloaded_dip_litreage_at_20  = null;
    public   $shoretank_litreage            = null;
    public   $shoretank_litreage_at_20      = null;

    private const READING_FIELDS = [
        'loaded_dip_litreage', 'loaded_dip_litreage_at_20',
        'offloaded_dip_litreage', 'offloaded_dip_litreage_at_20',
        'shoretank_litreage', 'shoretank_litreage_at_20',
    ];

    protected $listeners = ['openTripStatusModal' => 'status'];

    // ─────────────────────────────────────────────────────────────────────────
    // CAST HELPERS
    // ─────────────────────────────────────────────────────────────────────────

    private function toFloat($value): ?float
    {
        return (is_numeric($value) && $value !== '') ? (float) $value : null;
    }

    private function toInt($value): ?int
    {
        return (is_numeric($value) && $value !== '') ? (int) $value : null;
    }

    // ─────────────────────────────────────────────────────────────────────────
    // RENDER
    // ─────────────────────────────────────────────────────────────────────────

    public function render()
    {
        $trip_transport_orders = ! empty($this->tto_ids)
            ? TripTransportOrder::with('transport_order.cargo')
                ->whereIn('id', $this->tto_ids)
                ->get()
            : collect();

        $currencies = \App\Models\Currency::orderBy('name')->get();

        return view('livewire.trips.trip-status-manager', [
            'trip_transport_orders' => $trip_transport_orders,
            'currencies'            => $currencies,
        ]);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // OPEN MODAL
    // ─────────────────────────────────────────────────────────────────────────

    private function toDateTimeLocal($value): ?string
    {
        return $value ? Carbon::parse($value)->format('Y-m-d\TH:i') : null;
    }

    public function status(int $id): void
    {
        $trip = Trip::withTrashed()
            ->with([
                'trip_transport_orders.transport_order.cargo',
                'trip_transport_orders.transport_order',
                'trip_destinations',
                'delivery_note',
                'cargo',
            ])
            ->findOrFail($id);

        $this->trip_id                    = $trip->id;
        $this->trip_number                = $trip->trip_number;
        $this->trip_status                = $trip->trip_status;
        $this->selectedStatus             = $trip->trip_status;
        $this->currency_id                = $this->toInt($trip->currency_id);
        $this->freight_calculation = $trip->freight_calculation 
        ?: $trip->trip_transport_orders()
            ->with('transport_order')
            ->first()
            ?->transport_order
            ?->freight_calculation 
        ?: '';
        // Liquid trips choose Ambient vs 20°C here (not at scheduling); default to 20°C.
        $this->calculation_measurement    = $trip->calculation_measurement
            ?: (($trip->cargo?->type ?? '') === 'Liquid' ? 'litreage_at_20' : '');
        $this->trip_status_date = $this->toDateTimeLocal($trip->trip_status_date);
        $this->trip_status_description    = $trip->trip_status_description;
        $this->customer_updates           = (bool) ($trip->customer_updates ?? false);
        $this->ending_mileage             = $this->toFloat($trip->ending_mileage);
        $this->starting_mileage           = $this->toFloat($trip->starting_mileage);
        $this->ending_hours               = $this->toFloat($trip->ending_hours);
        $this->starting_hours             = $this->toFloat($trip->starting_hours);
        $this->trip_transporter_agreement = (bool) $trip->transporter_agreement;
        $this->trip_cargo_type            = $trip->cargo?->type ?? '';

        // trip->delivery_note (legacy) takes priority over TTO path
        $this->useTtoPath = $trip->trip_transport_orders->count() > 0
                         && is_null($trip->delivery_note);

        $this->tto_ids = $trip->trip_transport_orders->pluck('id')->toArray();

        if ($this->useTtoPath) {
           
            $this->loadTtoPath($trip);
        } else {
            
            $this->loadLegacyPath($trip);
        }

        $this->dispatchBrowserEvent('show-statusModal');
    }

    // ─────────────────────────────────────────────────────────────────────────
    // PATH LOADERS
    // ─────────────────────────────────────────────────────────────────────────

    private function loadTtoPath(Trip $trip): void
    {

      

        $destinationTotals   = $this->aggregateDestinationTotals($trip);
        $this->deliveryNotes = [];

        foreach ($trip->trip_transport_orders as $tto) {

            $dn = $this->resolveDeliveryNote($trip, $tto);

            if (! $dn->exists) {
                $to = $tto->transport_order;

                $dn->user_id                    = Auth::id();
                $dn->trip_id                    = $trip->id;
                $dn->trip_transport_order_id    = $tto->id;
                $dn->transport_order_id         = $tto->transport_order_id;
                $dn->units_of_measure_id        = $to->units_of_measure_id ?? $trip->units_of_measure_id;
                $dn->distance                   = $trip->distance;
                $dn->loaded_quantity            = $to->quantity             ?? $trip->quantity;
                $dn->loaded_litreage            = $to->litreage             ?? $trip->litreage;
                $dn->loaded_litreage_at_20      = $to->litreage_at_20       ?? $trip->litreage_at_20;
                $dn->loaded_weight              = $to->weight               ?? $trip->weight;
                $dn->loaded_rate                = $to->rate                 ?? $trip->rate;
                $dn->loaded_freight             = $to->freight              ?? $trip->freight;
                $dn->transporter_loaded_rate    = $trip->transporter_rate;
                $dn->transporter_loaded_freight = $trip->transporter_freight;
                $dn->loaded_date                = $trip->start_date;
                $dn->save();

            } else {
               

                $needsSave = false;
                if (is_null($dn->trip_transport_order_id)) {
                    $dn->trip_transport_order_id = $tto->id;
                    $needsSave = true;
                }
                if (! $dn->transporter_loaded_rate && ! $dn->transporter_loaded_freight) {
                    $dn->transporter_loaded_rate    = $trip->transporter_rate;
                    $dn->transporter_loaded_freight = $trip->transporter_freight;
                    $needsSave = true;
                }
                if ($needsSave) $dn->save();
            }

           

            $this->deliveryNotes[$tto->id] = [
                'delivery_note_id'              => $dn->id,
                'units_of_measure_id'           => $this->toInt($dn->units_of_measure_id),
                'distance'                      => $this->toFloat($dn->distance),
                'loaded_date'                   => $this->toDateTimeLocal($dn->loaded_date),
                'loaded_quantity'               => $this->toFloat($dn->loaded_quantity),
                'loaded_litreage'               => $this->toFloat($dn->loaded_litreage),
                'loaded_litreage_at_20'         => $this->toFloat($dn->loaded_litreage_at_20),
                'loaded_weight'                 => $this->toFloat($dn->loaded_weight),
                'loaded_rate'                   => $this->toFloat($dn->loaded_rate),
                'loaded_freight'                => $this->toFloat($dn->loaded_freight),
                'transporter_loaded_rate'       => $this->toFloat($dn->transporter_loaded_rate),
                'transporter_loaded_freight'    => $this->toFloat($dn->transporter_loaded_freight),
                'offloaded_date'                => $this->toDateTimeLocal($dn->offloaded_date),
                'offloaded_quantity'            => $this->toFloat($dn->offloaded_quantity)       ?? $this->toFloat($destinationTotals['quantity']),
                'offloaded_litreage'            => $this->toFloat($dn->offloaded_litreage)       ?? $this->toFloat($destinationTotals['litreage']),
                'offloaded_litreage_at_20'      => $this->toFloat($dn->offloaded_litreage_at_20) ?? $this->toFloat($destinationTotals['litreage_at_20']),
                'offloaded_weight'              => $this->toFloat($dn->offloaded_weight)         ?? $this->toFloat($destinationTotals['weight']),
                'offloaded_distance'            => $this->toFloat($dn->offloaded_distance),
                'offloaded_rate'                => $this->toFloat($dn->offloaded_rate)           ?? $this->toFloat($dn->loaded_rate),
                'offloaded_freight'             => $this->toFloat($dn->offloaded_freight)        ?? $this->toFloat($dn->loaded_freight),
                'transporter_offloaded_rate'    => $this->toFloat($dn->transporter_offloaded_rate)    ?? $this->toFloat($dn->transporter_loaded_rate),
                'transporter_offloaded_freight' => $this->toFloat($dn->transporter_offloaded_freight) ?? $this->toFloat($dn->transporter_loaded_freight),
                'comments'                      => $dn->comments,
            ];

            foreach (self::READING_FIELDS as $field) {
                $this->deliveryNotes[$tto->id][$field] = $this->toFloat($dn->$field);
            }
        }
    }

    private function loadLegacyPath(Trip $trip): void
    {
        $this->cargo_type = $trip->cargo?->type ?? '';

        $dn = $trip->delivery_note;

        if (! $dn) {
            $dn                             = new DeliveryNote();
            $dn->user_id                    = Auth::id();
            $dn->trip_id                    = $trip->id;
            $dn->units_of_measure_id        = $trip->units_of_measure_id;
            $dn->distance                   = $trip->distance;
            $dn->loaded_quantity            = $trip->quantity;
            $dn->loaded_litreage            = $trip->litreage;
            $dn->loaded_litreage_at_20      = $trip->litreage_at_20;
            $dn->loaded_weight              = $trip->weight;
            $dn->loaded_rate                = $trip->rate;
            $dn->loaded_freight             = $trip->freight;
            $dn->transporter_loaded_rate    = $trip->transporter_rate;
            $dn->transporter_loaded_freight = $trip->transporter_freight;
            $dn->loaded_date                = $trip->start_date;
            $dn->save();
        } else {
            if (! $dn->transporter_loaded_rate && ! $dn->transporter_loaded_freight) {
                $dn->transporter_loaded_rate    = $trip->transporter_rate;
                $dn->transporter_loaded_freight = $trip->transporter_freight;
                $dn->save();
            }
        }

        $this->legacy_delivery_note_id    = $dn->id;
        $this->units_of_measure_id        = $this->toInt($dn->units_of_measure_id);
        $this->distance                   = $this->toFloat($dn->distance);
        $this->loaded_date                = $this->toDateTimeLocal($dn->loaded_date);;
        $this->loaded_quantity            = $this->toFloat($dn->loaded_quantity);
        $this->loaded_litreage            = $this->toFloat($dn->loaded_litreage);
        $this->loaded_litreage_at_20      = $this->toFloat($dn->loaded_litreage_at_20);
        $this->loaded_weight              = $this->toFloat($dn->loaded_weight);
        $this->loaded_rate                = $this->toFloat($dn->loaded_rate);
        $this->loaded_freight             = $this->toFloat($dn->loaded_freight);
        $this->transporter_loaded_rate    = $this->toFloat($dn->transporter_loaded_rate);
        $this->transporter_loaded_freight = $this->toFloat($dn->transporter_loaded_freight);
        $this->offloaded_date             = $this->toDateTimeLocal($dn->offloaded_date);
        $this->offloaded_quantity         = $this->toFloat($dn->offloaded_quantity);
        $this->offloaded_litreage         = $this->toFloat($dn->offloaded_litreage);
        $this->offloaded_litreage_at_20   = $this->toFloat($dn->offloaded_litreage_at_20);
        $this->offloaded_weight           = $this->toFloat($dn->offloaded_weight);
        $this->offloaded_distance         = $this->toFloat($dn->offloaded_distance);
        $this->comments                   = $dn->comments;

        foreach (self::READING_FIELDS as $field) {
            $this->$field = $this->toFloat($dn->$field);
        }

        if (! $dn->status) {
            $this->offloaded_rate                = $this->toFloat($dn->loaded_rate);
            $this->offloaded_freight             = $this->toFloat($dn->loaded_freight);
            $this->transporter_offloaded_rate    = $this->toFloat($dn->transporter_loaded_rate);
            $this->transporter_offloaded_freight = $this->toFloat($dn->transporter_loaded_freight);
        } else {
            $this->offloaded_rate                = $this->toFloat($dn->offloaded_rate);
            $this->offloaded_freight             = $this->toFloat($dn->offloaded_freight);
            $this->transporter_offloaded_rate    = $this->toFloat($dn->transporter_offloaded_rate);
            $this->transporter_offloaded_freight = $this->toFloat($dn->transporter_offloaded_freight);
        }

        $destinationTotals = $this->aggregateDestinationTotals($trip);

        if (is_null($this->offloaded_weight))         $this->offloaded_weight         = $this->toFloat($destinationTotals['weight']);
        if (is_null($this->offloaded_quantity))        $this->offloaded_quantity       = $this->toFloat($destinationTotals['quantity']);
        if (is_null($this->offloaded_litreage))        $this->offloaded_litreage       = $this->toFloat($destinationTotals['litreage']);
        if (is_null($this->offloaded_litreage_at_20))  $this->offloaded_litreage_at_20 = $this->toFloat($destinationTotals['litreage_at_20']);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // LIVEWIRE PROPERTY UPDATERS — coerce empty strings to null
    // ─────────────────────────────────────────────────────────────────────────

    public function updatedEndingMileage($value): void
    {
        $this->ending_mileage = ($value === '' || $value === null) ? null : (float) $value;
    }

    public function updatedStartingMileage($value): void
    {
        $this->starting_mileage = ($value === '' || $value === null) ? null : (float) $value;
    }

    public function updatedEndingHours($value): void
    {
        $this->ending_hours = ($value === '' || $value === null) ? null : (float) $value;
    }

    public function updatedStartingHours($value): void
    {
        $this->starting_hours = ($value === '' || $value === null) ? null : (float) $value;
    }

    // ─────────────────────────────────────────────────────────────────────────
    // SUBMIT
    // ─────────────────────────────────────────────────────────────────────────

    public function update(): void
    {
        $this->validate($this->validationRules());

        DB::transaction(function () {
            $trip = Trip::withTrashed()
                ->with(['trip_transport_orders', 'trailers', 'breakdown_assignments.trailers', 'delivery_note'])
                ->findOrFail($this->trip_id);

            $trip->trip_status             = $this->selectedStatus;
            $trip->trip_status_date        = $this->trip_status_date;
            $trip->trip_status_description = $this->trip_status_description;
            $trip->ending_mileage          = $this->ending_mileage;
            $trip->starting_mileage        = $this->starting_mileage;
            $trip->ending_hours            = $this->ending_hours;
            $trip->starting_hours          = $this->starting_hours;
            $trip->freight_calculation     = $this->freight_calculation;
            $trip->calculation_measurement = $this->calculation_measurement;

            if ($this->selectedStatus === 'Offloaded') {
                $trip->end_date = $this->useTtoPath
                    ? (collect($this->deliveryNotes)->first()['offloaded_date'] ?? null)
                    : $this->offloaded_date;
            }

            $trip->save();

            $this->updateAssetMileage($trip);

            $truckMileage = $this->fetchTruckMileage($trip);

            TripStatus::create([
                'user_id'          => Auth::id(),
                'trip_id'          => $trip->id,
                'status'           => $this->selectedStatus,
                'date'             => $this->trip_status_date,
                'description'      => $this->trip_status_description,
                'is_custom_update' => false,
                'truck_mileage'    => $truckMileage['mileage'],
                'mileage_source'   => $truckMileage['source'],
            ]);

            if (in_array($this->selectedStatus, ['Loaded', 'Offloaded'])) {
                $this->useTtoPath
                    ? $this->saveTtoDeliveryNotes($trip)
                    : $this->saveLegacyDeliveryNote($trip);
            }

            if (in_array($this->selectedStatus, ['Offloaded', 'Cancelled', 'Scheduled'])) {
                $this->releaseAssets($trip);
            }

            $this->sendCustomerNotification($trip);
        });

        $this->resetInputFields();
        $this->dispatchBrowserEvent('hide-statusModal');
        $this->dispatchBrowserEvent('alert', ['type' => 'success', 'message' => \App\Support\Localization::msg('Trip Status Updated Successfully!!')]);
        $this->emit('tripStatusUpdated', $this->trip_id);
    }

    private function saveTtoDeliveryNotes(Trip $trip): void
    {
        foreach ($trip->trip_transport_orders as $tto) {
            $data = $this->deliveryNotes[$tto->id] ?? null;
            if (! $data) continue;

            $dn = isset($data['delivery_note_id'])
                ? DeliveryNote::find($data['delivery_note_id'])
                : null;

            if (! $dn) {
                $dn = $this->resolveDeliveryNote($trip, $tto);
            }

            $dn->trip_transport_order_id       = $tto->id;
            $dn->transport_order_id            = $tto->transport_order_id;
            $dn->user_id                       = $dn->user_id ?? Auth::id();
            $dn->trip_id                       = $trip->id;
            $dn->units_of_measure_id           = $data['units_of_measure_id'];
            $dn->distance                      = $data['distance'];
            $dn->loaded_date                   = $data['loaded_date'];
            $dn->loaded_quantity               = $data['loaded_quantity'];
            $dn->loaded_litreage               = $data['loaded_litreage'];
            $dn->loaded_litreage_at_20         = $data['loaded_litreage_at_20'];
            $dn->loaded_weight                 = $data['loaded_weight'];
            $dn->loaded_rate                   = $data['loaded_rate'];
            $dn->loaded_freight                = $data['loaded_freight'];
            $dn->transporter_loaded_rate       = $data['transporter_loaded_rate'];
            $dn->transporter_loaded_freight    = $data['transporter_loaded_freight'];
            $dn->offloaded_date                = $data['offloaded_date'];
            $dn->offloaded_quantity            = $data['offloaded_quantity'];
            $dn->offloaded_litreage            = $data['offloaded_litreage'];
            $dn->offloaded_litreage_at_20      = $data['offloaded_litreage_at_20'];
            $dn->offloaded_weight              = $data['offloaded_weight'];
            $dn->offloaded_distance            = $data['offloaded_distance'];
            $dn->offloaded_rate                = $data['offloaded_rate'];
            $dn->offloaded_freight             = $data['offloaded_freight'];
            $dn->transporter_offloaded_rate    = $data['transporter_offloaded_rate'];
            $dn->transporter_offloaded_freight = $data['transporter_offloaded_freight'];
            $dn->comments                      = $data['comments'];
            foreach (self::READING_FIELDS as $field) {
                $dn->$field = $this->toFloat($data[$field] ?? null);
            }
            $dn->freight_calculation           = $this->freight_calculation;
            $dn->calculation_measurement       = $this->calculation_measurement;
            $dn->status                        = 1;
            $dn->save();

            $this->deliveryNotes[$tto->id]['delivery_note_id'] = $dn->id;
        }
    }

    private function saveLegacyDeliveryNote(Trip $trip): void
    {
        $dn = $this->legacy_delivery_note_id
            ? DeliveryNote::find($this->legacy_delivery_note_id)
            : $trip->delivery_note;

        if (! $dn) {
            $dn          = new DeliveryNote();
            $dn->user_id = Auth::id();
            $dn->trip_id = $trip->id;
        }

        $dn->units_of_measure_id           = $this->units_of_measure_id;
        $dn->distance                      = $this->distance;
        $dn->loaded_date                   = $this->loaded_date;
        $dn->loaded_quantity               = $this->loaded_quantity;
        $dn->loaded_litreage               = $this->loaded_litreage;
        $dn->loaded_litreage_at_20         = $this->loaded_litreage_at_20;
        $dn->loaded_weight                 = $this->loaded_weight;
        $dn->loaded_rate                   = $this->loaded_rate;
        $dn->loaded_freight                = $this->loaded_freight;
        $dn->transporter_loaded_rate       = $this->transporter_loaded_rate;
        $dn->transporter_loaded_freight    = $this->transporter_loaded_freight;
        $dn->offloaded_date                = $this->offloaded_date;
        $dn->offloaded_quantity            = $this->offloaded_quantity;
        $dn->offloaded_litreage            = $this->offloaded_litreage;
        $dn->offloaded_litreage_at_20      = $this->offloaded_litreage_at_20;
        $dn->offloaded_weight              = $this->offloaded_weight;
        $dn->offloaded_distance            = $this->offloaded_distance;
        $dn->offloaded_rate                = $this->offloaded_rate;
        $dn->offloaded_freight             = $this->offloaded_freight;
        $dn->transporter_offloaded_rate    = $this->transporter_offloaded_rate;
        $dn->transporter_offloaded_freight = $this->transporter_offloaded_freight;
        $dn->comments                      = $this->comments;
        foreach (self::READING_FIELDS as $field) {
            $dn->$field = $this->toFloat($this->$field);
        }
        $dn->freight_calculation           = $this->freight_calculation;
        $dn->calculation_measurement       = $this->calculation_measurement;
        $dn->status                        = 1;
        $dn->save();

        $this->legacy_delivery_note_id = $dn->id;
    }

    // ─────────────────────────────────────────────────────────────────────────
    // VALIDATION
    // ─────────────────────────────────────────────────────────────────────────

    private function validationRules(): array
    {
        $base = [
            'selectedStatus'          => 'required',
            'trip_status_date'        => 'required|date',
            'trip_status_description' => 'nullable|string',
        ];

        if (! in_array($this->selectedStatus, ['Loaded', 'Offloaded'])) {
            return $base;
        }

        $base['freight_calculation'] = 'nullable|in:flat_rate,rate_weight,rate_weight_distance,rate_distance';

        if ($this->selectedStatus === 'Loaded') {
            // Only loading date required when status is Loaded
            if ($this->useTtoPath) {
                return array_merge($base, [
                    'deliveryNotes.*.loaded_date' => 'required|date',
                ]);
            }
            return array_merge($base, [
                'loaded_date' => 'required|date',
            ]);
        }

        // Offloaded — loading fields are disabled/already saved
        // Only offloaded_date required
        if ($this->useTtoPath) {
            return array_merge($base, [
                'deliveryNotes.*.offloaded_date' => 'required|date',
            ]);
        }

        return array_merge($base, [
            'offloaded_date' => 'required|date',
        ]);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // FREIGHT RECALCULATION
    // ─────────────────────────────────────────────────────────────────────────

    public function updated(string $propertyName): void
    {
        // Coerce empty strings to null for all float properties
        $floatProps = [
            'distance', 'loaded_weight', 'loaded_quantity', 'loaded_litreage',
            'loaded_litreage_at_20', 'loaded_rate', 'loaded_freight',
            'transporter_loaded_rate', 'transporter_loaded_freight',
            'offloaded_weight', 'offloaded_quantity', 'offloaded_litreage',
            'offloaded_litreage_at_20', 'offloaded_distance', 'offloaded_rate',
            'offloaded_freight', 'transporter_offloaded_rate', 'transporter_offloaded_freight',
            ...self::READING_FIELDS,
        ];

        if (in_array($propertyName, $floatProps) && $this->$propertyName === '') {
            $this->$propertyName = null;
            return;
        }

        if (in_array($propertyName, ['freight_calculation', 'calculation_measurement'])) {
            if ($this->useTtoPath) {
                foreach ($this->tto_ids as $ttoId) {
                    $this->recalculateDeliveryNoteFreight($ttoId);
                }
            } else {
                $this->recalculateLegacyFreight();
            }
            return;
        }

        if ($this->useTtoPath && str_starts_with($propertyName, 'deliveryNotes.')) {
            $parts = explode('.', $propertyName);
            if (count($parts) < 3) return;
            $ttoId = (int) $parts[1];
            $field = $parts[2];

            // Coerce empty string to null for TTO numeric fields
            $numericDnFields = [
                'loaded_weight', 'loaded_quantity', 'loaded_litreage', 'loaded_litreage_at_20',
                'loaded_rate', 'loaded_freight', 'transporter_loaded_rate', 'transporter_loaded_freight',
                'offloaded_weight', 'offloaded_quantity', 'offloaded_litreage', 'offloaded_litreage_at_20',
                'offloaded_rate', 'offloaded_freight', 'transporter_offloaded_rate', 'transporter_offloaded_freight',
                'distance', 'offloaded_distance',
                ...self::READING_FIELDS,
            ];

            if (in_array($field, $numericDnFields) && isset($this->deliveryNotes[$ttoId][$field]) && $this->deliveryNotes[$ttoId][$field] === '') {
                $this->deliveryNotes[$ttoId][$field] = null;
            }

            if (in_array($field, $this->freightTriggerFields())) {
                $this->recalculateDeliveryNoteFreight($ttoId);
            }
            return;
        }

        if (! $this->useTtoPath && in_array($propertyName, $this->freightTriggerFields())) {
            $this->recalculateLegacyFreight();
        }
    }

    private function freightTriggerFields(): array
    {
        return [
            'loaded_rate', 'loaded_weight', 'loaded_litreage',
            'loaded_litreage_at_20', 'distance',
            'offloaded_rate', 'offloaded_weight', 'offloaded_litreage',
            'offloaded_litreage_at_20', 'offloaded_distance',
            'transporter_loaded_rate', 'transporter_offloaded_rate',
        ];
    }

    private function recalculateLegacyFreight(): void
    {
        $this->loaded_freight = $this->calculateFreight(
            $this->loaded_rate, $this->cargo_type, $this->freight_calculation,
            $this->calculation_measurement, $this->loaded_weight,
            $this->loaded_litreage_at_20, $this->loaded_litreage, $this->distance
        );
        $this->offloaded_freight = $this->calculateFreight(
            $this->offloaded_rate, $this->cargo_type, $this->freight_calculation,
            $this->calculation_measurement, $this->offloaded_weight,
            $this->offloaded_litreage_at_20, $this->offloaded_litreage, $this->offloaded_distance
        );
        $this->transporter_loaded_freight = $this->calculateFreight(
            $this->transporter_loaded_rate, $this->cargo_type, $this->freight_calculation,
            $this->calculation_measurement, $this->loaded_weight,
            $this->loaded_litreage_at_20, $this->loaded_litreage, $this->distance
        );
        $this->transporter_offloaded_freight = $this->calculateFreight(
            $this->transporter_offloaded_rate, $this->cargo_type, $this->freight_calculation,
            $this->calculation_measurement, $this->offloaded_weight,
            $this->offloaded_litreage_at_20, $this->offloaded_litreage, $this->offloaded_distance
        );
    }

    private function recalculateDeliveryNoteFreight(int $ttoId): void
    {
        if (! isset($this->deliveryNotes[$ttoId])) return;

        $tto       = TripTransportOrder::with('transport_order.cargo')->find($ttoId);
        $cargoType = $tto?->transport_order?->cargo?->type;
        $dn        = &$this->deliveryNotes[$ttoId];

        $dn['loaded_freight'] = $this->calculateFreight(
            $dn['loaded_rate'], $cargoType, $this->freight_calculation,
            $this->calculation_measurement, $dn['loaded_weight'],
            $dn['loaded_litreage_at_20'], $dn['loaded_litreage'], $dn['distance']
        );
        $dn['offloaded_freight'] = $this->calculateFreight(
            $dn['offloaded_rate'], $cargoType, $this->freight_calculation,
            $this->calculation_measurement, $dn['offloaded_weight'],
            $dn['offloaded_litreage_at_20'], $dn['offloaded_litreage'], $dn['offloaded_distance']
        );
        $dn['transporter_loaded_freight'] = $this->calculateFreight(
            $dn['transporter_loaded_rate'], $cargoType, $this->freight_calculation,
            $this->calculation_measurement, $dn['loaded_weight'],
            $dn['loaded_litreage_at_20'], $dn['loaded_litreage'], $dn['distance']
        );
        $dn['transporter_offloaded_freight'] = $this->calculateFreight(
            $dn['transporter_offloaded_rate'], $cargoType, $this->freight_calculation,
            $this->calculation_measurement, $dn['offloaded_weight'],
            $dn['offloaded_litreage_at_20'], $dn['offloaded_litreage'], $dn['offloaded_distance']
        );
    }

    private function calculateFreight(
        $rate, $cargoType, $freightCalculation,
        $measurement, $weight, $litreageAt20, $litreage, $distance
    ): ?float {
        if (! is_numeric($rate)) return null;

        switch ($freightCalculation) {
            case 'rate_weight':
                if ($cargoType === 'Solid' && is_numeric($weight))
                    return (float) $rate * (float) $weight;
                if ($cargoType === 'Liquid') {
                    if ($measurement === 'litreage_at_20' && is_numeric($litreageAt20))
                        return (float) $rate * (float) $litreageAt20;
                    if ($measurement === 'litreage_at_ambient' && is_numeric($litreage))
                        return (float) $rate * (float) $litreage;
                }
                break;
            case 'rate_distance':
                if (is_numeric($distance)) return (float) $rate * (float) $distance;
                break;
            case 'rate_weight_distance':
                if ($cargoType === 'Solid' && is_numeric($weight) && is_numeric($distance))
                    return (float) $rate * (float) $weight * (float) $distance;
                if ($cargoType === 'Liquid' && is_numeric($distance)) {
                    if ($measurement === 'litreage_at_20' && is_numeric($litreageAt20))
                        return (float) $rate * (float) $litreageAt20 * (float) $distance;
                    if ($measurement === 'litreage_at_ambient' && is_numeric($litreage))
                        return (float) $rate * (float) $litreage * (float) $distance;
                }
                break;
            case 'flat_rate':
                return (float) $rate;
        }

        return null;
    }

    // ─────────────────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ─────────────────────────────────────────────────────────────────────────

    private function resolveDeliveryNote(Trip $trip, $tto): DeliveryNote
    {
      
        $dn = DeliveryNote::resolveForTripTransportOrder($trip, $tto);

        if (! $dn) {
            $dn = new DeliveryNote();
        }

        $dn->trip_transport_order_id = $tto->id;
        $dn->transport_order_id      = $tto->transport_order_id;

        return $dn;
    }

    private function aggregateDestinationTotals(Trip $trip): array
    {
        $d = $trip->trip_destinations ?? collect();

        return [
            'weight'         => $d->whereNotNull('weight')->where('weight', '!=', '')->sum('weight')                        ?: null,
            'quantity'       => $d->whereNotNull('quantity')->where('quantity', '!=', '')->sum('quantity')                  ?: null,
            'litreage'       => $d->whereNotNull('litreage')->where('litreage', '!=', '')->sum('litreage')                  ?: null,
            'litreage_at_20' => $d->whereNotNull('litreage_at_20')->where('litreage_at_20', '!=', '')->sum('litreage_at_20') ?: null,
        ];
    }

    private function updateAssetMileage(Trip $trip): void
    {
        $asset = $trip->horse_id
            ? Horse::find($trip->horse_id)
            : ($trip->vehicle_id ? Vehicle::find($trip->vehicle_id) : null);

        if ($asset && $this->ending_mileage > $asset->mileage) {
            $asset->mileage = $this->ending_mileage;
            $asset->save();
        }
    }

    /**
     * Live truck mileage at the moment of the status update, pulled from
     * whichever tracking integration (Cartrack, then FanTracker) is mapped
     * to the trip's truck; falls back to the asset's stored mileage.
     */
    private function fetchTruckMileage(Trip $trip): array
    {
        $asset = $trip->horse_id
            ? Horse::find($trip->horse_id)
            : ($trip->vehicle_id ? Vehicle::find($trip->vehicle_id) : null);

        if (! $asset) {
            return ['mileage' => null, 'source' => null];
        }

        $cartrackSnapshot = app(CartrackSyncService::class)->currentSnapshot($asset);
        if (! empty($cartrackSnapshot['mileage'])) {
            return ['mileage' => $cartrackSnapshot['mileage'], 'source' => 'cartrack'];
        }

        $fanTrackerSnapshot = app(FanTrackerSyncService::class)->currentSnapshot($asset);
        if (! empty($fanTrackerSnapshot['mileage'])) {
            return ['mileage' => $fanTrackerSnapshot['mileage'], 'source' => 'fantracker'];
        }

        $ezyTrackSnapshot = app(EzyTrackSyncService::class)->currentSnapshot($asset);
        if (! empty($ezyTrackSnapshot['mileage'])) {
            return ['mileage' => $ezyTrackSnapshot['mileage'], 'source' => 'ezytrack'];
        }

        return ['mileage' => $asset->mileage, 'source' => null];
    }

    private function releaseAssets(Trip $trip): void
    {
        $isOffloaded = $this->selectedStatus === 'Offloaded';
        $noBreakdown = $trip->breakdown_assignments->isEmpty();

        foreach ([
            Horse::withTrashed()->find($trip->horse_id),
            Vehicle::withTrashed()->find($trip->vehicle_id),
        ] as $asset) {
            if (! $asset) continue;
            $asset->status = 1;
            if ($isOffloaded && $noBreakdown) {
                if ((is_numeric($asset->mileage) && $asset->mileage > 0) && (is_numeric($trip->distance) && $trip->distance > 0))
                    $asset->mileage += $trip->distance;
                if ((is_numeric($asset->fuel_balance) && $asset->fuel_balance > 0) && (is_numeric($trip->trip_fuel) && $trip->trip_fuel > 0))
                    $asset->fuel_balance -= $trip->trip_fuel;
            }
            $asset->save();
        }

        if ($trip->driver_id)
            Driver::withTrashed()->find($trip->driver_id)?->update(['status' => 1]);

        foreach ($trip->trailers as $trailer)
            Trailer::withTrashed()->find($trailer->id)?->update(['status' => 1]);

        foreach ($trip->breakdown_assignments as $ba) {
            Horse::withTrashed()->find($ba->horse_id)?->update(['status' => 1]);
            Driver::withTrashed()->find($ba->driver_id)?->update(['status' => 1]);
            foreach ($ba->trailers as $trailer)
                Trailer::withTrashed()->find($trailer->id)?->update(['status' => 1]);
        }
    }

    private function sendCustomerNotification(Trip $trip): void
    {
        if (! $this->customer_updates) return;
        $company = Auth::user()->company ?? Auth::user()->employee?->company;
        $email   = Trip::find($this->trip_id)?->customer?->email;
        if ($email && $company)
            Mail::to($email)->send(new TripUpdatesMail(Trip::find($this->trip_id), $company));
    }

    public function updatedSelectedStatus($value){
        if(is_null($value)){
            return;
        }

        $this->trip_status_date = Null;

    }

    public function updatedIsCustomUpdate($value): void
    {
        if ($value) {
            // Custom updates don't change the trip's actual status.
            $this->selectedStatus = $this->trip_status;
        }
        $this->trip_status_date        = null;
        $this->trip_status_description = null;
    }

    public function resetInputFields(): void
    {
        $this->trip_id                       = null;
        $this->trip_number                   = null;
        $this->trip_status                   = null;
        $this->selectedStatus                = null;
        $this->trip_status_date              = null;
        $this->trip_status_description       = null;
        $this->customer_updates              = false;
        $this->starting_mileage              = null;
        $this->ending_mileage                = null;
        $this->starting_hours                = null;
        $this->ending_hours                  = null;
        $this->currency_id                   = null;
        $this->freight_calculation           = '';
        $this->calculation_measurement       = '';
        $this->trip_transporter_agreement    = false;
        $this->trip_cargo_type               = null;
        $this->useTtoPath                    = false;
        $this->tto_ids                       = [];
        $this->deliveryNotes                 = [];
        $this->cargo_type                    = null;
        $this->units_of_measure_id           = null;
        $this->loaded_date                   = null;
        $this->distance                      = null;
        $this->loaded_quantity               = null;
        $this->loaded_litreage               = null;
        $this->loaded_litreage_at_20         = null;
        $this->loaded_weight                 = null;
        $this->loaded_rate                   = null;
        $this->loaded_freight                = null;
        $this->transporter_loaded_rate       = null;
        $this->transporter_loaded_freight    = null;
        $this->offloaded_date                = null;
        $this->offloaded_quantity            = null;
        $this->offloaded_litreage            = null;
        $this->offloaded_litreage_at_20      = null;
        $this->offloaded_weight              = null;
        $this->offloaded_distance            = null;
        $this->offloaded_rate                = null;
        $this->offloaded_freight             = null;
        $this->transporter_offloaded_rate    = null;
        $this->transporter_offloaded_freight = null;
        $this->comments                      = null;
        $this->legacy_delivery_note_id       = null;
        foreach (self::READING_FIELDS as $field) {
            $this->$field = null;
        }
    }
}