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
                        </div>
                        <div class="panel-body p-20">
                            <div class="row mb-10">
                                <div class="col-md-7">
                                    <h5 style="margin-top: 0;">
                                        <i class="fa fa-exclamation-triangle"></i> {{ __('Incident/Defect Reports') }}
                                        <span class="badge bg-{{ $openCount ? 'danger' : 'success' }}">{{ $openCount }} open</span>
                                    </h5>
                                    <small class="text-muted">Breakdowns, defects, accidents and other incidents reported by drivers, on trips and by fleet managers. The workshop books them in and they resolve when the booking is closed.</small>
                                </div>
                                <div class="col-md-5 text-right">
                                    <button type="button" class="btn btn-default border-primary" wire:click="exportExcel" title="{{ __('Exports the reports matching the current filters') }}"><i class="fa fa-file-excel-o"></i> Excel</button>
                                    <button type="button" class="btn btn-primary" wire:click="openAdd"><i class="fa fa-plus"></i> {{ __('Report Incident/Defect') }}</button>
                                </div>
                            </div>

                            <div class="row mb-10">
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <span class="input-group-addon">{{ __('Status') }}</span>
                                        <select wire:model="statusFilter" class="form-control">
                                            <option value="active">{{ __('Open + Booked In') }}</option>
                                            @foreach (\App\Models\Breakdown::STATUSES as $value => $label)
                                                <option value="{{ $value }}">{{ $label }}</option>
                                            @endforeach
                                            <option value="all">{{ __('All') }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <span class="input-group-addon">{{ __('Category') }}</span>
                                        <select wire:model="categoryFilter" class="form-control">
                                            <option value="">{{ __('All') }}</option>
                                            @foreach (\App\Models\Breakdown::CATEGORIES as $cat)
                                                <option value="{{ $cat }}">{{ $cat }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <span class="input-group-addon">{{ __('Unit') }}</span>
                                        <select wire:model="unitFilter" class="form-control">
                                            <option value="">{{ __('All') }}</option>
                                            <option value="Horse">{{ __('Horses') }}</option>
                                            <option value="Trailer">{{ __('Trailers') }}</option>
                                            <option value="Vehicle">{{ __('Vehicles') }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search report #, reg / fleet #, driver, description, location...') }}">
                                </div>
                            </div>

                            <div style="overflow-x:auto;">
                            @include('partials.dashboard-drilldown')
                                <table class="table table-striped table-bordered table-sm" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th>{{ __('Report #') }}</th>
                                            <th>{{ __('Date') }}</th>
                                            <th>{{ __('Category') }}</th>
                                            <th>{{ __('Unit') }}</th>
                                            <th>{{ __('Driver') }}</th>
                                            <th>{{ __('Trip') }}</th>
                                            <th>{{ __('Problem') }}</th>
                                            <th>{{ __('Description') }}</th>
                                            <th>{{ __('Location') }}</th>
                                            <th>{{ __('Reported By') }}</th>
                                            <th>{{ __('Status') }}</th>
                                            <th>{{ __('Booking') }}</th>
                                            <th>{{ __('Files') }}</th>
                                            <th class="th-sm">{{ __('Actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($reports as $report)
                                            <tr wire:key="incident-report-{{ $report->id }}">
                                                <td>{{ $report->breakdown_number }}</td>
                                                <td>{{ $report->date ? \Carbon\Carbon::parse($report->date)->format('d M Y H:i') : '' }}</td>
                                                <td>{{ $report->category }}</td>
                                                <td><small class="text-muted">{{ $report->unit_type }}</small><br>{{ $report->equipment_label }}</td>
                                                <td>{{ $report->driver?->employee?->name }} {{ $report->driver?->employee?->surname }}</td>
                                                <td>
                                                    @if ($report->trip)
                                                        <a href="{{ route('trips.show', $report->trip->id) }}" target="_blank" style="color: blue; text-decoration: underline;">{{ $report->trip->trip_number }}</a>
                                                    @endif
                                                </td>
                                                <td>{{ $report->problem_category?->name }}</td>
                                                <td style="white-space: pre-line; min-width: 220px;">{{ $report->description }}</td>
                                                <td>{{ $report->location }}</td>
                                                <td>{{ $report->reporter_label }}</td>
                                                <td>
                                                    <span class="badge bg-{{ $report->status_badge }}">{{ $report->status_label }}</span>
                                                    @if (in_array($report->report_status, [\App\Models\Breakdown::RESOLVED, \App\Models\Breakdown::CANCELLED]) && $report->closed_comment)
                                                        <br><small class="text-muted">{{ $report->closed_comment }}</small>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($report->booking)
                                                        <a href="{{ route('bookings.show', $report->booking->id) }}" target="_blank" style="color: blue; text-decoration: underline;">{{ $report->booking->booking_number }}</a>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="#" wire:click.prevent="$emit('openReportAttachments', {{ $report->id }})" style="color: blue; text-decoration: underline; white-space: nowrap;"><i class="fa fa-camera"></i> {{ $report->attachments_count ?: 'Add' }}</a>
                                                </td>
                                                <td class="w-10 line-height-35 table-dropdown">
                                                    <div class="dropdown">
                                                        <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="fa fa-bars"></i>
                                                            <span class="caret"></span>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            @if ($report->report_status === \App\Models\Breakdown::OPEN)
                                                                <li><a href="#" wire:click.prevent="bookIn({{ $report->id }})"><i class="fa fa-wrench color-primary"></i> {{ __('Book In') }}</a></li>
                                                            @endif
                                                            @if ($this->canChange($report))
                                                                <li><a href="#" wire:click.prevent="edit({{ $report->id }})"><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                                <li><a href="#" wire:click.prevent="confirmClose({{ $report->id }}, 'resolved')"><i class="fa fa-check color-success"></i> {{ __('Close (no booking needed)') }}</a></li>
                                                                <li><a href="#" wire:click.prevent="confirmClose({{ $report->id }}, 'cancelled')"><i class="fa fa-ban color-danger"></i> {{ __('Cancel') }}</a></li>
                                                            @endif
                                                            <li><a href="#" wire:click.prevent="$emit('openReportAttachments', {{ $report->id }})"><i class="fa fa-camera color-primary"></i> {{ __('Photos / Attachments (') }}{{ $report->attachments_count }})</a></li>
                                                            @if ($report->booking)
                                                                <li><a href="{{ route('bookings.show', $report->booking->id) }}" target="_blank"><i class="fa fa-eye color-default"></i> {{ __('View Booking') }}</a></li>
                                                            @endif
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="14" class="text-center text-muted py-3">{{ __('No reports found.') }}</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <nav class="text-center" style="float: right">
                                {{ $reports->links() }}
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal fade" id="reportModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><i class="fa fa-exclamation-triangle"></i> {{ $report_id ? 'Edit Incident/Defect Report' : 'Report Incident/Defect' }}
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </h4>
                </div>
                <form wire:submit.prevent="save">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('Category') }}<span class="required" style="color: red">*</span></label>
                                    <select wire:model="category" class="form-control" required>
                                        @foreach (\App\Models\Breakdown::CATEGORIES as $cat)
                                            <option value="{{ $cat }}">{{ $cat }}</option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Breakdown = unit stopped; Defect = fault found, unit may still run; Accident / Other Incident = not a mechanical fault.</small>
                                    @error('category') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('Unit Type') }}<span class="required" style="color: red">*</span></label>
                                    <div class="mb-10">
                                        <input type="radio" wire:model="unit_type" value="Horse" class="line-style"/>
                                        <label class="radio-label">{{ __('Horse') }}</label>
                                        <input type="radio" wire:model="unit_type" value="Trailer" class="line-style"/>
                                        <label class="radio-label">{{ __('Trailer') }}</label>
                                        <input type="radio" wire:model="unit_type" value="Vehicle" class="line-style"/>
                                        <label class="radio-label">{{ __('Vehicle') }}</label>
                                    </div>
                                    @error('unit_type') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ $unit_type }}<span class="required" style="color: red">*</span></label>
                                    <input type="text" wire:model.debounce.300ms="searchUnit" placeholder="Search {{ strtolower($unit_type) }}s..." class="form-control">
                                    @php $unitField = ['Horse' => 'horse_id', 'Trailer' => 'trailer_id', 'Vehicle' => 'vehicle_id'][$unit_type] ?? 'horse_id'; @endphp
                                    <select wire:model="{{ $unitField }}" class="form-control" size="5" required>
                                        <option value="">{{ __('Select') }} {{ $unit_type }}</option>
                                        @foreach ($units as $unit)
                                            <option value="{{ $unit->id }}">{{ $unit->identifier_label }}</option>
                                        @endforeach
                                    </select>
                                    @error($unitField) <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('Driver') }} <small class="text-muted">{{ __('(optional)') }}</small></label>
                                    <input type="text" wire:model.debounce.300ms="searchDriver" placeholder="{{ __('Search drivers...') }}" class="form-control">
                                    <select wire:model.defer="driver_id" class="form-control" size="5">
                                        <option value="">{{ __('No driver') }}</option>
                                        @foreach ($drivers as $driver)
                                            <option value="{{ $driver->id }}">{{ $driver->employee?->name }} {{ $driver->employee?->surname }}</option>
                                        @endforeach
                                    </select>
                                    @error('driver_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Problem Category') }}</label>
                                    <select wire:model.defer="problem_category_id" class="form-control">
                                        <option value="">{{ __('Select Problem Category') }}</option>
                                        @foreach ($problem_categories as $pc)
                                            <option value="{{ $pc->id }}">{{ $pc->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('problem_category_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Date / Time') }}<span class="required" style="color: red">*</span></label>
                                    <input type="datetime-local" wire:model.defer="date" class="form-control" required>
                                    @error('date') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Mileage') }}</label>
                                    <input type="number" step="any" min="0" wire:model.defer="mileage" class="form-control" placeholder="{{ __('Current mileage') }}">
                                    @error('mileage') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>{{ __('Location') }}</label>
                            <input type="text" wire:model.defer="location" class="form-control" placeholder="{{ __('Where did it happen / where is the unit now?') }}">
                            @error('location') <span class="text-danger error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label>{{ __('Description') }}<span class="required" style="color: red">*</span></label>
                            <textarea wire:model.defer="description" class="form-control" rows="4" placeholder="What happened or what is wrong, and anything the workshop should know..." required></textarea>
                            @error('description') <span class="text-danger error">{{ $message }}</span>@enderror
                        </div>
                        @include('livewire.breakdowns.partials.attachment-input', ['inputId' => 'report-attachments-form', 'label' => $report_id ? 'Add Photos / Files' : 'Photos / Attachments'])
                    </div>
                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-default btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i> {{ __('Close') }}</button>
                            <button type="submit" class="btn btn-primary btn-rounded" wire:loading.attr="disabled" wire:target="attachments,save"><i class="fa fa-save"></i> {{ $report_id ? 'Update' : 'Save Report' }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal fade" id="closeReportModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">
                        @if ($close_status === \App\Models\Breakdown::CANCELLED)
                            <i class="fa fa-ban"></i> {{ __('Cancel Report') }}
                        @else
                            <i class="fa fa-check"></i> {{ __('Close Report (no booking needed)') }}
                        @endif
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </h4>
                </div>
                <form wire:submit.prevent="close">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>{{ __('Comment') }}<span class="required" style="color: red">*</span></label>
                            <textarea wire:model.defer="close_comment" class="form-control" rows="3" placeholder="{{ $close_status === \App\Models\Breakdown::CANCELLED ? 'e.g. Reported in error, duplicate...' : 'e.g. Fixed on the road, handled by insurance...' }}" required></textarea>
                            @error('close_comment') <span class="text-danger error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-default btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i> {{ __('Back') }}</button>
                            <button type="submit" class="btn btn-{{ $close_status === \App\Models\Breakdown::CANCELLED ? 'danger' : 'success' }} btn-rounded">
                                {{ $close_status === \App\Models\Breakdown::CANCELLED ? 'Cancel Report' : 'Close Report' }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @livewire('breakdowns.attachments', key('report-attachments-popup'))
</div>
