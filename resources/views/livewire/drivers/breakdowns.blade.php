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
                            <button type="button" wire:click="openAdd" class="btn btn-default"><i class="fa fa-plus-square-o"></i> Report Incident/Defect</button>
                        </div>
                    </div>
                    <div class="panel-body p-20" style="overflow-x:auto; width:100%; height:100%;">
                        <div class="col-md-3" style="float: right; padding-right:0px">
                            <div class="form-group">
                                <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="Search reports...">
                            </div>
                        </div>
                        <table class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                            <caption>Incident/Defect Reports</caption>
                            <thead>
                                <tr>
                                    <th class="th-sm">Report#</th>
                                    <th class="th-sm">Date</th>
                                    <th class="th-sm">Category</th>
                                    <th class="th-sm">Unit</th>
                                    <th class="th-sm">Trip</th>
                                    <th class="th-sm">Location</th>
                                    <th class="th-sm">Details</th>
                                    <th class="th-sm">Status</th>
                                    <th class="th-sm">Booking</th>
                                    <th class="th-sm">Photos</th>
                                    <th class="th-sm">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($breakdowns as $breakdown)
                                    <tr wire:key="driver-report-{{ $breakdown->id }}">
                                        <td>{{ $breakdown->breakdown_number }}</td>
                                        <td>{{ $breakdown->date ? \Carbon\Carbon::parse($breakdown->date)->format('d M Y H:i') : '' }}</td>
                                        <td>{{ $breakdown->category }}</td>
                                        <td><small class="text-muted">{{ $breakdown->unit_type }}</small> {{ $breakdown->equipment_label }}</td>
                                        <td>{{ $breakdown->trip?->trip_number }}</td>
                                        <td>{{ $breakdown->location }}</td>
                                        <td style="white-space: pre-line;">{{ $breakdown->description }}</td>
                                        <td>
                                            <span class="badge bg-{{ $breakdown->status_badge }}">{{ $breakdown->status_label }}</span>
                                            @if (in_array($breakdown->report_status, [\App\Models\Breakdown::RESOLVED, \App\Models\Breakdown::CANCELLED]) && $breakdown->closed_comment)
                                                <br><small class="text-muted">{{ $breakdown->closed_comment }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $breakdown->booking?->booking_number }}</td>
                                        <td>
                                            <a href="#" wire:click.prevent="$emit('openReportAttachments', {{ $breakdown->id }})" style="color: blue; text-decoration: underline; white-space: nowrap;"><i class="fa fa-camera"></i> {{ $breakdown->attachments_count ?: 'Add' }}</a>
                                        </td>
                                        <td class="w-10 line-height-35 table-dropdown">
                                            @if ($this->canChange($breakdown))
                                                <div class="dropdown">
                                                    <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="fa fa-bars"></i>
                                                        <span class="caret"></span>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a href="#" wire:click.prevent="edit({{ $breakdown->id }})"><i class="fa fa-edit color-success"></i> Edit</a></li>
                                                        <li><a href="#" wire:click.prevent="confirmCancel({{ $breakdown->id }})"><i class="fa fa-ban color-danger"></i> Cancel</a></li>
                                                    </ul>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11">
                                            <div style="text-align:center; color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                                No Incident/Defect Reports Recorded ....
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <nav class="text-center" style="float: right">
                            {{ $breakdowns->links() }}
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="breakdownModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
    <div class="modal-dialog mw-100 w-50" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ $report_id ? 'Edit Incident/Defect Report' : 'Report Incident/Defect' }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
            </div>
            <form wire:submit.prevent="save">
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Category<span class="required" style="color: red">*</span></label>
                            <select class="form-control" wire:model="category" required>
                                @foreach (\App\Models\Breakdown::CATEGORIES as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                            @error('category') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label>Unit<span class="required" style="color: red">*</span></label>
                        <div class="mb-10">
                            <input type="radio" wire:model="unit_type" value="Horse" class="line-style"/>
                            <label class="radio-label">Horse</label>
                            <input type="radio" wire:model="unit_type" value="Trailer" class="line-style"/>
                            <label class="radio-label">Trailer</label>
                            <input type="radio" wire:model="unit_type" value="Vehicle" class="line-style"/>
                            <label class="radio-label">Vehicle</label>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    @php $unitField = ['Horse' => 'selectedHorse', 'Trailer' => 'selectedTrailer', 'Vehicle' => 'selectedVehicle'][$unit_type] ?? 'selectedHorse'; @endphp
                    <label>{{ $unit_type }}<span class="required" style="color: red">*</span></label>
                    <select class="form-control" wire:model="{{ $unitField }}" required>
                        <option value="">Select {{ $unit_type }}</option>
                        @foreach ($units as $unit)
                            <option value="{{ $unit->id }}">{{ $unit->identifier_label }}</option>
                        @endforeach
                    </select>
                    @error($unitField) <span class="error" style="color:red">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Trip <small class="text-muted">(optional)</small></label>
                    <select class="form-control" wire:model.defer="trip_id" size="5">
                        <option value="">No trip</option>
                        @foreach ($trips as $trip)
                            <option value="{{ $trip->id }}">{{ $trip->trip_number }}{{ $trip->trip_ref ? '/' . $trip->trip_ref : '' }} {{ $trip->start_date }} {{ $trip->customer?->name }} | {{ $trip->loading_point?->name }} to {{ $trip->offloading_point?->name }}</option>
                        @endforeach
                    </select>
                    @error('trip_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Date & Time<span class="required" style="color: red">*</span></label>
                            <input type="datetime-local" class="form-control" wire:model.defer="date" required>
                            @error('date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Location<span class="required" style="color: red">*</span></label>
                            <input type="text" class="form-control" wire:model.defer="location" placeholder="Where did it happen?" required>
                            @error('location') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Problem Category</label>
                            <select class="form-control" wire:model.defer="problem_category_id">
                                <option value="">Select Problem Category</option>
                                @foreach ($problem_categories as $pc)
                                    <option value="{{ $pc->id }}">{{ $pc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Mileage</label>
                            <input type="number" step="any" min="0" class="form-control" wire:model.defer="mileage" placeholder="Current mileage">
                            @error('mileage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Details<span class="required" style="color: red">*</span></label>
                    <textarea wire:model.defer="description" cols="30" rows="5" class="form-control" placeholder="What happened or what is wrong..." required></textarea>
                    @error('description') <span class="error" style="color:red">{{ $message }}</span> @enderror
                </div>
                @include('livewire.breakdowns.partials.attachment-input', ['inputId' => 'driver-report-attachments', 'label' => $report_id ? 'Add Photos / Files' : 'Photos / Attachments'])
            </div>
            <div class="modal-footer">
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>Close</button>
                    <button type="submit" class="btn bg-success btn-wide btn-rounded" wire:loading.attr="disabled" wire:target="attachments,save"><i class="fa fa-save"></i>Save</button>
                </div>
            </div>
            </form>
        </div>
    </div>
</div>

<div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="breakdownCancelModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><i class="fa fa-ban"></i> Cancel Report <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
            </div>
            <form wire:submit.prevent="cancel">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Reason<span class="required" style="color: red">*</span></label>
                        <textarea wire:model.defer="cancel_comment" class="form-control" rows="3" placeholder="e.g. Reported in error, already fixed..." required></textarea>
                        @error('cancel_comment') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>Back</button>
                        <button type="submit" class="btn btn-danger btn-wide btn-rounded"><i class="fa fa-ban"></i>Cancel Report</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>


@livewire('breakdowns.attachments', key('report-attachments-popup'))
</div>
