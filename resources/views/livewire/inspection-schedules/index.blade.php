@php
    $isMaintenance = !(isset($type) && $type == 'inspection');
    $label = $isMaintenance ? 'Maintenance Schedule' : 'Inspection Schedule';
    $statusClass = ['overdue' => 'label-danger', 'due_soon' => 'label-warning', 'ok' => 'label-success', 'no_reading' => 'label-default', 'inactive' => 'label-default'];
    $statusLabel = \App\Models\InspectionSchedule::STATUS_LABELS + ['inactive' => 'Inactive'];
    $suffix = \App\Models\MaintenanceItem::UNIT_SUFFIX;
    $fmt = fn ($v) => $v === null || $v === '' ? '' : number_format((float) $v, floor((float) $v) == (float) $v ? 0 : 1);
@endphp
<div>
    <section class="section">
        <x-loading/>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-heading">
                            <div>
                                @include('includes.messages')
                            </div>
                            <div class="panel-title">
                                <a href="#" wire:click.prevent="create" class="btn btn-default"><i class="fa fa-plus-square-o"></i> {{ $label }}</a>
                                @if ($isMaintenance)
                                    <a href="#" wire:click.prevent="openBulk" class="btn btn-default"><i class="fa fa-th-list"></i> {{ __('Bulk Scheduler') }}</a>
                                    <a href="#" wire:click.prevent="openReading" class="btn btn-default"><i class="fa fa-tachometer"></i> {{ __('Update Hours / Km') }}</a>
                                    <a href="#" wire:click.prevent="exportPlanner" class="btn btn-default" style="float:right"><i class="fa fa-file-excel-o"></i> {{ __('Download Maintenance Planner') }}</a>
                                @endif
                            </div>
                        </div>
                        <div class="panel-body p-20" style="overflow-x:auto; width:100%; height:100%;">
                            @if ($isMaintenance)
                                <div class="row" style="margin-bottom:10px">
                                    @foreach (['overdue' => 'Overdue', 'due_soon' => 'Due Soon', 'ok' => 'OK', 'no_reading' => 'No Reading'] as $key => $text)
                                        <div class="col-md-3 col-sm-6">
                                            <a href="#" wire:click.prevent="$set('filterStatus', '{{ $filterStatus === $key ? '' : $key }}')" style="text-decoration:none">
                                                <div style="border:1px solid #ddd; border-left:4px solid {{ ['overdue' => '#d9534f', 'due_soon' => '#f0ad4e', 'ok' => '#5cb85c', 'no_reading' => '#999'][$key] }}; padding:8px 12px; {{ $filterStatus === $key ? 'background:#f5f5f5' : '' }}">
                                                    <small class="text-muted">{{ $text }}</small>
                                                    <div style="font-size:20px; font-weight:600; color:#333">{{ $summary[$key] ?? 0 }}</div>
                                                </div>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                                <small style="color: green">Remaining = next due minus the unit's current hour meter / mileage, or days to the next due date. <strong>{{ __('No Reading') }}</strong> {{ __('means the unit has no current hours/km captured, or the schedule has no last-done reading.') }}</small>
                                <div class="row" style="margin-top:8px">
                                    <div class="col-md-2">
                                        <select wire:model="filterEquipment" class="form-control">
                                            <option value="">{{ __('All Equipment') }}</option>
                                            <option value="Horse">{{ __('Horses') }}</option>
                                            <option value="Vehicle">{{ __('Vehicles') }}</option>
                                            <option value="Trailer">{{ __('Trailers') }}</option>
                                            <option value="Asset">{{ __('Assets') }}</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <select wire:model="filterItem" class="form-control">
                                            <option value="">All Jobs &amp; Components</option>
                                            @foreach (['job' => 'Jobs', 'item' => 'Components'] as $k => $groupLabel)
                                                @php $group = $items->filter(fn ($i) => ($i->kind ?: 'item') === $k); @endphp
                                                @if ($group->isNotEmpty())
                                                    <optgroup label="{{ $groupLabel }}">
                                                        @foreach ($group as $item)
                                                            <option value="{{ $item->id }}">{{ $item->label }}</option>
                                                        @endforeach
                                                    </optgroup>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <select wire:model="filterStatus" class="form-control">
                                            <option value="">{{ __('All Statuses') }}</option>
                                            @foreach ($statusLabel as $key => $text)
                                                <option value="{{ $key }}">{{ $text }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-5">
                                        <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search schedule#, item, fleet# or reg...') }}">
                                    </div>
                                </div>
                                <small class="text-muted">{{ __('The Maintenance Planner download uses these filters.') }}</small>
                            @else
                                <div class="col-md-5" style="float: right; padding-right:2px">
                                    <div class="form-group">
                                        <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search schedules...') }}">
                                    </div>
                                </div>
                            @endif
                            @include('partials.dashboard-drilldown')
                            <table class="table table-striped table-bordered table-sm" cellspacing="0" width="100%" style="margin-top:10px">
                                <thead>
                                    <tr>
                                        <th class="th-sm">{{ __('Schedule#') }}</th>
                                        <th class="th-sm">{{ __('Equipment') }}</th>
                                        <th class="th-sm">{{ $isMaintenance ? 'Tracks' : 'Inspection' }}</th>
                                        <th class="th-sm">{{ __('Interval') }}</th>
                                        <th class="th-sm">{{ __('Last Done') }}</th>
                                        <th class="th-sm">{{ __('Next Due') }}</th>
                                        @if ($isMaintenance)
                                            <th class="th-sm">{{ __('Current') }}</th>
                                            <th class="th-sm">{{ __('Remaining') }}</th>
                                        @endif
                                        <th class="th-sm">{{ __('Status') }}</th>
                                        <th class="th-sm">{{ __('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($inspection_schedules as $schedule)
                                        @php
                                            $rows = $schedule->remaining();
                                            $inactive = strtolower((string) $schedule->status) === 'inactive';
                                            $due = $inactive ? 'inactive' : \App\Models\InspectionSchedule::worstStatus(array_column($rows, 'status'));
                                        @endphp
                                        <tr wire:key="schedule-{{ $schedule->id }}">
                                            <td>
                                                {{ $schedule->inspection_schedule_number }}<br>
                                                <small class="text-muted">
                                                    {{ $schedule->creator ? trim($schedule->creator->name . ' ' . $schedule->creator->surname) : '' }}
                                                    {{ optional($schedule->created_at)->format('d/m/Y') }}
                                                </small>
                                            </td>
                                            <td>
                                                <small class="text-muted">{{ $schedule->equipmentType() }}</small><br>
                                                {{ $schedule->equipmentLabel() }}
                                            </td>
                                            <td>
                                                @if ($schedule->maintenance_item && $schedule->maintenance_item->isJob())
                                                    <span class="label label-primary" title="{{ __('From the Job Tracker') }}">{{ __('Job') }}</span>
                                                @endif
                                                {{ $schedule->scheduleFor() }}
                                                @if ($schedule->maintenance_item && $schedule->service_type)
                                                    <br><small class="text-muted">{{ $schedule->service_type->name }}</small>
                                                @endif
                                                @if ($schedule->notes)
                                                    <br><small class="text-muted">{{ \Illuminate\Support\Str::limit($schedule->notes, 60) }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                @foreach ($rows as $unit => $row)
                                                    <div>{{ $fmt($row['interval']) }} {{ $suffix[$unit] }}</div>
                                                @endforeach
                                            </td>
                                            <td>
                                                {{ optional($schedule->last_inspection_date)->format('d/m/Y') }}
                                                @if (is_numeric($schedule->last_inspection_hours)) <div>{{ $fmt($schedule->last_inspection_hours) }} HRS</div> @endif
                                                @if (is_numeric($schedule->last_inspection_km)) <div>{{ $fmt($schedule->last_inspection_km) }} KM</div> @endif
                                            </td>
                                            <td>
                                                @foreach ($rows as $unit => $row)
                                                    <div>{{ $unit === 'days' ? optional($schedule->next_due_date)->format('d/m/Y') : ($row['next_due'] !== null ? $fmt($row['next_due']) . ' ' . $suffix[$unit] : '') }}</div>
                                                @endforeach
                                            </td>
                                            @if ($isMaintenance)
                                                <td>
                                                    @foreach ($rows as $unit => $row)
                                                        <div>{{ $unit === 'days' ? now()->format('d/m/Y') : ($row['current'] !== null ? $fmt($row['current']) . ' ' . $suffix[$unit] : '-') }}</div>
                                                    @endforeach
                                                </td>
                                                <td>
                                                    @foreach ($rows as $unit => $row)
                                                        <div class="{{ ['overdue' => 'text-danger', 'due_soon' => 'text-warning'][$row['status']] ?? '' }}" style="font-weight:600">
                                                            {{ $row['remaining'] === null ? '-' : $fmt($row['remaining']) . ' ' . $suffix[$unit] }}
                                                        </div>
                                                    @endforeach
                                                </td>
                                            @endif
                                            <td><span class="label {{ $statusClass[$due] ?? 'label-default' }}">{{ $statusLabel[$due] ?? $due }}</span></td>
                                            <td class="w-10 line-height-35 table-dropdown">
                                                <div class="dropdown">
                                                    <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="fa fa-bars"></i>
                                                        <span class="caret"></span>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a href="#" wire:click.prevent="openDone({{ $schedule->id }})"><i class="fa fa-check color-success"></i> {{ __('Mark Done') }}</a></li>
                                                        <li><a href="#" wire:click.prevent="edit({{ $schedule->id }})"><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                        <li><a href="#" wire:click.prevent="confirmDelete({{ $schedule->id }})"><i class="fa fa-trash color-danger"></i> {{ __('Delete') }}</a></li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ $isMaintenance ? 10 : 8 }}">
                                                <div style="text-align:center; color:grey; padding:5px; font-size:17px">
                                                    {{ __('No') }} {{ $isMaintenance ? 'Maintenance' : 'Inspection' }} Schedules Found ....
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <nav class="text-center" style="float: right">
                                @if ($inspection_schedules->count() > 0)
                                    {{ $inspection_schedules->links() }}
                                @endif
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Create / Edit --}}
    @foreach (['saveModal' => ['store', 'Add'], 'updateModal' => ['update', 'Edit']] as $modalId => [$action, $verb])
        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="{{ $modalId }}" tabindex="-1" role="dialog">
            <div class="modal-dialog mw-100 w-90" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title"><i class="fas fa-{{ $action === 'store' ? 'plus' : 'edit' }}"></i> {{ $verb }} {{ $label }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                    </div>
                    <form wire:submit.prevent="{{ $action }}()">
                        <div class="modal-body">
                            <div class="mb-10">
                                @foreach (['Asset', 'Horse', 'Trailer', 'Vehicle'] as $eq)
                                    <input type="radio" id="{{ $modalId }}-{{ $eq }}" wire:model="equipment" value="{{ $eq }}" class="line-style" required/>
                                    <label for="{{ $modalId }}-{{ $eq }}" class="radio-label">{{ $eq }}</label>
                                @endforeach
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    @php
                                        $searchProp = 'search' . $equipment;
                                        $selectProp = 'selected' . $equipment;
                                    @endphp
                                    <div class="form-group">
                                        <label>{{ $equipment }}<span class="required" style="color: red">*</span></label>
                                        <input type="text" wire:model.debounce.300ms="{{ $searchProp }}" placeholder="Search {{ strtolower($equipment) }}..." class="form-control">
                                        <select wire:model="{{ $selectProp }}" class="form-control" size="4">
                                            <option value="">{{ __('Select') }} {{ $equipment }}</option>
                                            @foreach ($equipmentList as $unit)
                                                <option value="{{ $unit->id }}">
                                                    @if ($equipment === 'Asset')
                                                        {{ $unit->product->name ?? '' }} {{ $unit->serial_number ? 'SN:' . $unit->serial_number : '' }}
                                                    @elseif ($equipment === 'Horse')
                                                        {{ \App\Support\FleetIdentifier::regFleetLabel($unit) }} {{ $unit->horse_make->name ?? '' }} {{ $unit->horse_model->name ?? '' }}
                                                    @elseif ($equipment === 'Vehicle')
                                                        {{ \App\Support\FleetIdentifier::regFleetLabel($unit) }} {{ $unit->vehicle_make->name ?? '' }} {{ $unit->vehicle_model->name ?? '' }}
                                                    @else
                                                        {{ \App\Support\FleetIdentifier::regFleetLabel($unit) }} {{ $unit->make }} {{ $unit->model }}
                                                    @endif
                                                </option>
                                            @endforeach
                                        </select>
                                        @error($selectProp) <span class="text-danger error">{{ $message }}</span>@enderror
                                        @if ($selectedReading)
                                            <div class="alert alert-info" style="margin:6px 0 0; padding:6px 10px">
                                                @if ($editingCurrentReading)
                                                    <div><i class="fas fa-tachometer-alt"></i> {{ __('Update current readings') }} <small class="text-muted">{{ __('(saved to the') }} {{ strtolower($equipment) }}'s record)</small></div>
                                                    <div class="row" style="margin-top:6px">
                                                        <div class="col-xs-5">
                                                            <input type="number" step="any" min="0" class="form-control input-sm" wire:model.defer="current_hours" wire:keydown.enter.prevent="saveCurrentReading" placeholder="{{ __('Hours') }}">
                                                            @error('current_hours') <span class="text-danger error">{{ $message }}</span>@enderror
                                                        </div>
                                                        <div class="col-xs-5">
                                                            <input type="number" step="any" min="0" class="form-control input-sm" wire:model.defer="current_km" wire:keydown.enter.prevent="saveCurrentReading" placeholder="{{ __('Km') }}">
                                                            @error('current_km') <span class="text-danger error">{{ $message }}</span>@enderror
                                                        </div>
                                                    </div>
                                                    <div style="margin-top:6px">
                                                        <button type="button" class="btn btn-success btn-xs" wire:click="saveCurrentReading" wire:loading.attr="disabled" wire:target="saveCurrentReading"><i class="fas fa-save"></i> {{ __('Save') }}</button>
                                                        <button type="button" class="btn btn-default btn-xs" wire:click="cancelCurrentReading">{{ __('Cancel') }}</button>
                                                        <small class="text-muted">{{ __('Leave a box blank to keep its current figure.') }}</small>
                                                    </div>
                                                @else
                                                    <i class="fas fa-tachometer-alt"></i> {{ __('Current readings:') }}
                                                    <strong>{{ $selectedReading['hours'] !== null ? number_format($selectedReading['hours'], 1) . ' hrs' : 'no hours recorded' }}</strong>
                                                    &middot;
                                                    <strong>{{ $selectedReading['km'] !== null ? number_format($selectedReading['km']) . ' km' : 'no mileage recorded' }}</strong>
                                                    <a href="#" wire:click.prevent="editCurrentReading" style="margin-left:6px">
                                                        <i class="fas fa-{{ $selectedReading['hours'] === null && $selectedReading['km'] === null ? 'plus' : 'edit' }}"></i>
                                                        {{ $selectedReading['hours'] === null && $selectedReading['km'] === null ? 'Click to add' : 'Update' }}
                                                    </a>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    @if ($isMaintenance)
                                        <div class="form-group">
                                            <label>{{ __('Job / Component') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model="maintenance_item_id" class="form-control">
                                                <option value="">{{ __('Select a job or component') }}</option>
                                                @foreach (['job' => 'Jobs', 'item' => 'Components'] as $k => $groupLabel)
                                                    @php $group = $formItems->filter(fn ($i) => ($i->kind ?: 'item') === $k); @endphp
                                                    @if ($group->isNotEmpty())
                                                        <optgroup label="{{ $groupLabel }}">
                                                            @foreach ($group as $item)
                                                                <option value="{{ $item->id }}">{{ $item->label }}</option>
                                                            @endforeach
                                                        </optgroup>
                                                    @endif
                                                @endforeach
                                            </select>
                                            @error('maintenance_item_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                            <small class="text-muted">Picking a job or component fills the trigger and interval (a job also fills its details); change the interval here to override it for this unit. Set up new ones in the Job Tracker or Component Tracker above.</small>
                                            {{-- Job types come from the tracker, not this form (read-only here). --}}
                                            @php $pickedItem = $maintenance_item_id ? $formItems->firstWhere('id', (int) $maintenance_item_id) : null; @endphp
                                            @if ($pickedItem && $pickedItem->service_types->isNotEmpty())
                                                <div style="margin-top:6px;">
                                                    <small><i class="fa fa-wrench"></i>
                                                        @if ($pickedItem->isJob() && $pickedItem->service_type)
                                                            Job type: <strong>{{ $pickedItem->service_type->name }}</strong>.
                                                        @endif
                                                        Closing a <strong>{{ $pickedItem->service_types->pluck('name')->implode(' / ') }}</strong> {{ __('job card on this unit marks it done.') }}
                                                    </small>
                                                </div>
                                            @endif
                                        </div>
                                    @else
                                        <div class="form-group">
                                            <label>{{ __('Categories') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.defer="problem_category_id" class="form-control" required>
                                                <option value="">{{ __('Select Inspection') }}</option>
                                                @foreach ($problem_categories as $problem_category)
                                                    <option value="{{ $problem_category->id }}">{{ $problem_category->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('problem_category_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                            <small><a href="{{ route('problem_categories.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Category') }}</a></small>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            @php $dims = \App\Models\MaintenanceItem::parseUnits((array) $trigger_units); @endphp
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>{{ __('Count By') }}<span class="required" style="color: red">*</span></label>
                                        @foreach (\App\Models\MaintenanceItem::UNITS as $unit => $unitLabel)
                                            @if ($unit === 'days' || $equipment !== 'Asset')
                                                <div class="checkbox" style="margin:0 0 2px">
                                                    <label><input type="checkbox" wire:model="trigger_units" value="{{ $unit }}"> {{ $unitLabel }}</label>
                                                </div>
                                            @endif
                                        @endforeach
                                        <small class="text-muted">{{ __('More than one: due when the first runs out.') }}</small>
                                        @error('trigger_units') <br><span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                @if (in_array('hours', $dims))
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Interval Hours') }}<span class="required" style="color: red">*</span></label>
                                            <input type="number" step="any" class="form-control" wire:model.defer="interval_hours" placeholder="e.g. 15000">
                                            @error('interval_hours') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                @endif
                                @if (in_array('km', $dims))
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Interval Km') }}<span class="required" style="color: red">*</span></label>
                                            <input type="number" step="any" class="form-control" wire:model.defer="interval_km" {{ $equipment == 'Asset' ? 'disabled' : '' }} placeholder="e.g. 10000">
                                            @error('interval_km') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                @endif
                                @if (in_array('days', $dims))
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Interval Days') }}<span class="required" style="color: red">*</span></label>
                                            <input type="number" step="any" class="form-control" wire:model.defer="interval_days" placeholder="e.g. 90">
                                            @error('interval_days') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>{{ __('Last Done Date') }}</label>
                                        <input type="date" class="form-control" wire:model.defer="last_inspection_date">
                                        @error('last_inspection_date') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                @if (in_array('hours', $dims))
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Last Done Hours') }}</label>
                                            <input type="number" step="any" class="form-control" wire:model.defer="last_inspection_hours" placeholder="{{ __('Hour meter when done') }}">
                                            @error('last_inspection_hours') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                @endif
                                @if (in_array('km', $dims))
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Last Done Km') }}</label>
                                            <input type="number" step="any" class="form-control" wire:model.defer="last_inspection_km" {{ $equipment == 'Asset' ? 'disabled' : '' }} placeholder="{{ __('Odometer when done') }}">
                                            @error('last_inspection_km') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="row">
                                @if (in_array('days', $dims))
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Next Due Date') }}</label>
                                            <input type="date" class="form-control" wire:model.defer="next_due_date">
                                            @error('next_due_date') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                @endif
                                @if (in_array('hours', $dims))
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Next Due Hours') }}</label>
                                            <input type="number" step="any" class="form-control" wire:model.defer="next_due_hours">
                                            @error('next_due_hours') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                @endif
                                @if (in_array('km', $dims))
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Next Due Km') }}</label>
                                            <input type="number" step="any" class="form-control" wire:model.defer="next_due_km" {{ $equipment == 'Asset' ? 'disabled' : '' }}>
                                            @error('next_due_km') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                @endif
                                <div class="col-md-3">
                                    <small class="text-muted">{{ __('Leave Next Due blank to calculate it as last done + interval.') }}</small>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{ __('Status') }}<span class="required" style="color: red">*</span></label>
                                        <select class="form-control" wire:model.defer="status" required>
                                            <option value="active">{{ __('Active') }}</option>
                                            <option value="inactive">{{ __('Inactive') }}</option>
                                        </select>
                                        @error('status') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label>{{ __('Notes') }}</label>
                                        <textarea class="form-control" wire:model.defer="notes" cols="30" rows="2"></textarea>
                                        @error('notes') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i> {{ __('Close') }}</button>
                                <button type="submit" class="btn btn-primary btn-wide btn-rounded"><i class="fa fa-save"></i> {{ __('Save') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    @if ($isMaintenance)
        {{-- Bulk Scheduler: one or more preset jobs/components on all or picked horses, vehicles, trailers --}}
        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="bulkTrackModal" tabindex="-1" role="dialog">
            <div class="modal-dialog mw-100 w-90" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title"><i class="fa fa-th-list"></i> {{ __('Bulk Maintenance Scheduler') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                    </div>
                    <form wire:submit.prevent="storeBulk()">
                        <div class="modal-body">
                            <small class="text-muted">Pick one or more preset jobs and/or components, then the equipment. Each schedule uses the job's or component's preset intervals, last done = the date below and each unit's current hour meter / odometer. Edit a single schedule afterwards to change it.</small>

                            <div class="row" style="margin-top:10px;">
                                @foreach (['job' => 'Jobs', 'item' => 'Components'] as $k => $groupLabel)
                                    @php $group = $bulkItems->filter(fn ($i) => ($i->kind ?: 'item') === $k); @endphp
                                    <div class="col-md-6">
                                        <label>{{ $groupLabel }}</label>
                                        <div style="max-height:200px; overflow-y:auto; border:1px solid #ddd; padding:6px 10px">
                                            @forelse ($group as $item)
                                                <div wire:key="bulk-item-{{ $item->id }}">
                                                    <label style="font-weight:normal; margin:0">
                                                        <input type="checkbox" wire:model="bulk_item_ids" value="{{ $item->id }}">
                                                        {{ $item->label }}
                                                        <small class="text-muted">({{ $item->applies_to_label }})</small>
                                                    </label>
                                                </div>
                                            @empty
                                                <small class="text-muted">{{ __('None set up yet') }}{{ $k === 'job' ? ' - add jobs in the Job Tracker above' : '' }}.</small>
                                            @endforelse
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @error('bulk_item_ids') <span class="text-danger error">{{ $message }}</span>@enderror

                            <div class="row" style="margin-top:10px;">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>{{ __('Last Done Date') }}</label>
                                        <input type="date" class="form-control" wire:model.defer="bulk_last_date">
                                        @error('bulk_last_date') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>

                            <label>{{ __('Equipment') }}<span class="required" style="color: red">*</span></label>
                            @error('bulk_types') <br><span class="text-danger error">{{ $message }}</span>@enderror
                            @foreach (\App\Http\Livewire\InspectionSchedules\Index::BULK_TYPES as $type => $column)
                                <div style="border:1px solid #eee; padding:6px 10px; margin-bottom:6px;" wire:key="bulk-type-{{ $type }}">
                                    <label style="margin:0 15px 0 0;"><input type="checkbox" wire:model="bulk_types.{{ $type }}"> {{ $type }}s</label>
                                    @if (!empty($bulk_types[$type]))
                                        <label style="font-weight:normal; margin-right:10px;"><input type="radio" wire:model="bulk_scope.{{ $type }}" value="all"> {{ __('All') }} {{ strtolower($type) }}s</label>
                                        <label style="font-weight:normal;"><input type="radio" wire:model="bulk_scope.{{ $type }}" value="selected"> {{ __('Selected') }} {{ strtolower($type) }}s</label>
                                        @if (($bulk_scope[$type] ?? 'all') === 'selected')
                                            <span style="margin-left:10px;">
                                                <a href="#" wire:click.prevent="selectAllBulk('{{ $type }}')">{{ __('Select all') }}</a>
                                                <a href="#" wire:click.prevent="clearBulk('{{ $type }}')" style="margin-left:8px">{{ __('Clear') }}</a>
                                                <span class="text-muted" style="margin-left:8px">{{ count($bulk_unit_ids[$type] ?? []) }} selected</span>
                                            </span>
                                            <div style="max-height:180px; overflow-y:auto; border-top:1px solid #eee; margin-top:6px; padding-top:6px">
                                                <div class="row">
                                                    @forelse ($bulkUnits[$type] ?? [] as $unit)
                                                        <div class="col-md-3 col-sm-4" wire:key="bulk-unit-{{ $type }}-{{ $unit->id }}">
                                                            <label style="font-weight:normal">
                                                                <input type="checkbox" wire:model="bulk_unit_ids.{{ $type }}" value="{{ $unit->id }}">
                                                                {{ \App\Models\InspectionSchedule::labelFor($unit) }}
                                                            </label>
                                                        </div>
                                                    @empty
                                                        <div class="col-md-12 text-muted">{{ __('No') }} {{ strtolower($type) }}s found.</div>
                                                    @endforelse
                                                </div>
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            @endforeach

                            @if ($bulkPreview)
                                <div class="alert alert-info" style="margin:10px 0 0;">
                                    <i class="fa fa-info-circle"></i>
                                    {{ __('This will create') }} <strong>{{ $bulkPreview['create'] }}</strong> {{ __('schedule(s).') }}
                                    @if ($bulkPreview['tracked']) {{ $bulkPreview['tracked'] }} already tracked will be skipped. @endif
                                    @if ($bulkPreview['not_applicable']) {{ $bulkPreview['not_applicable'] }} skipped because the job/component does not apply to that equipment type. @endif
                                </div>
                            @endif
                        </div>
                        <div class="modal-footer">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i> {{ __('Close') }}</button>
                                <button type="submit" class="btn btn-primary btn-wide btn-rounded" wire:loading.attr="disabled" wire:target="storeBulk"><i class="fa fa-save"></i> {{ __('Create Schedules') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Update a unit's hour meter / odometer --}}
        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="readingModal" tabindex="-1" role="dialog">
            <div class="modal-dialog {{ $reading_mode === 'fleet' ? 'mw-100 w-80' : 'modal-lg' }}" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title"><i class="fa fa-tachometer"></i> {{ __('Update Hours / Km') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                    </div>
                    <form wire:submit.prevent="{{ $reading_mode === 'fleet' ? 'saveFleetReadings' : 'saveReading' }}">
                        <div class="modal-body">
                            <div class="btn-group mb-10" role="group" style="margin-bottom:12px">
                                <button type="button" wire:click="$set('reading_mode', 'single')" class="btn btn-sm {{ $reading_mode === 'single' ? 'btn-primary' : 'btn-default' }}"><i class="fa fa-truck"></i> {{ __('Single Unit') }}</button>
                                <button type="button" wire:click="$set('reading_mode', 'fleet')" class="btn btn-sm {{ $reading_mode === 'fleet' ? 'btn-primary' : 'btn-default' }}"><i class="fa fa-list"></i> {{ __('Entire Fleet') }}</button>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{ __('Equipment') }}</label>
                                        <select wire:model="reading_equipment" class="form-control">
                                            <option value="Horse">{{ __('Horse') }}</option>
                                            <option value="Vehicle">{{ __('Vehicle') }}</option>
                                            <option value="Trailer">{{ __('Trailer') }}</option>
                                        </select>
                                    </div>
                                </div>
                                @if ($reading_mode === 'fleet')
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label>{{ __('Search') }}</label>
                                        <input type="text" wire:model.debounce.400ms="reading_search" class="form-control" placeholder="{{ __('Reg or fleet number...') }}">
                                    </div>
                                </div>
                            </div>
                            @error('fleet_readings') <div class="alert alert-danger py-2">{{ $message }}</div> @enderror
                            <div style="max-height:55vh; overflow-y:auto">
                                <table class="table table-sm table-bordered table-striped" style="margin-bottom:0">
                                    <thead style="position:sticky; top:0; background:#fff; z-index:1">
                                        <tr>
                                            <th>{{ __('Unit') }}</th>
                                            <th class="text-right">{{ __('Current Hrs') }}</th>
                                            <th style="width:150px">{{ __('New Hrs') }}</th>
                                            <th class="text-right">{{ __('Current Km') }}</th>
                                            <th style="width:150px">{{ __('New Km') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($readingUnits as $unit)
                                            @php
                                                $curHrs = \App\Models\InspectionSchedule::currentReading($unit, 'hours');
                                                $curKm = \App\Models\InspectionSchedule::currentReading($unit, 'km');
                                            @endphp
                                            <tr wire:key="fleet-reading-{{ $reading_equipment }}-{{ $unit->id }}">
                                                <td>{{ \App\Models\InspectionSchedule::labelFor($unit) }}</td>
                                                <td class="text-right">{{ $curHrs !== null ? \App\Models\MaintenanceItem::formatNumber($curHrs) : '-' }}</td>
                                                <td>
                                                    <input type="number" step="any" min="0" class="form-control input-sm" wire:model.defer="fleet_readings.{{ $unit->id }}.hours" placeholder="{{ __('unchanged') }}">
                                                    @error("fleet_readings.{$unit->id}.hours") <small class="text-danger">{{ $message }}</small> @enderror
                                                </td>
                                                <td class="text-right">{{ $curKm !== null ? \App\Models\MaintenanceItem::formatNumber($curKm) : '-' }}</td>
                                                <td>
                                                    <input type="number" step="any" min="0" class="form-control input-sm" wire:model.defer="fleet_readings.{{ $unit->id }}.km" placeholder="{{ __('unchanged') }}">
                                                    @error("fleet_readings.{$unit->id}.km") <small class="text-danger">{{ $message }}</small> @enderror
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5" class="text-center text-muted">{{ __('No units found.') }}</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <small class="text-muted">Leave a cell blank to keep the current reading. Readings can only go up here - fix a lower reading under Single Unit. Saves to the same fields job cards and the tracker sync update.</small>
                                @else
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label>{{ __('Unit') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model="reading_unit_id" class="form-control">
                                            <option value="">{{ __('Select Unit') }}</option>
                                            @foreach ($readingUnits as $unit)
                                                <option value="{{ $unit->id }}">{{ \App\Models\InspectionSchedule::labelFor($unit) }}</option>
                                            @endforeach
                                        </select>
                                        @error('reading_unit_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('Current Hour Meter') }}</label>
                                        <input type="number" step="any" class="form-control" wire:model.defer="reading_hours">
                                        @error('reading_hours') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('Current Mileage (Km)') }}</label>
                                        <input type="number" step="any" class="form-control" wire:model.defer="reading_km">
                                        @error('reading_km') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>
                            <small class="text-muted">Saves to the unit's hours / mileage, the same fields job cards and the tracker sync update.</small>
                            @endif
                        </div>
                        <div class="modal-footer">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i> {{ __('Close') }}</button>
                                <button type="submit" class="btn btn-primary btn-wide btn-rounded"><i class="fa fa-save"></i> {{ __('Save') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- Mark done --}}
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="doneModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><i class="fa fa-check"></i> {{ __('Mark Done') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="markDone()">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Done On') }}<span class="required" style="color: red">*</span></label>
                                    <input type="date" class="form-control" wire:model.defer="done_date" required>
                                    @error('done_date') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Hour Meter') }}</label>
                                    <input type="number" step="any" class="form-control" wire:model.defer="done_reading_hours">
                                    @error('done_reading_hours') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Mileage (Km)') }}</label>
                                    <input type="number" step="any" class="form-control" wire:model.defer="done_reading_km">
                                    @error('done_reading_km') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>{{ __('Notes') }}</label>
                            <textarea class="form-control" wire:model.defer="done_notes" rows="2" placeholder="e.g. Job card number, parts fitted"></textarea>
                        </div>
                        <small class="text-muted">Restarts the countdown: next due = these readings / date + the interval. A reading above the unit's current meter also updates the unit.</small>
                    </div>
                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i> {{ __('Close') }}</button>
                            <button type="submit" class="btn btn-primary btn-wide btn-rounded"><i class="fa fa-check"></i> {{ __('Mark Done') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <center><strong>{{ __('Are you sure you want to delete this Schedule?') }}</strong></center>
                </div>
                <form wire:submit.prevent="destroy()">
                    <div class="modal-footer no-border">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i> {{ __('Close') }}</button>
                            <button type="submit" class="btn btn-danger btn-wide btn-rounded"><i class="fa fa-trash"></i> {{ __('Delete') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
