<div>
    <style>
        .modal-lg { max-width: 80%; }
    </style>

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

                        <div class="panel-body p-20" style="overflow-x:auto; width:100%; height:100%;">

                            {{-- Date Range --}}
                            <div class="panel-title">
                               
                                <div class="row">
                                    <div class="col-lg-3" >
                                        <div class="input-group">
                                            <span class="input-group-addon">{{ __('From') }}</span>
                                            <input type="date" wire:model.debounce.300ms="from" wire:change="dateRange()" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-lg-3" >
                                        <div class="input-group">
                                            <span class="input-group-addon">{{ __('To') }}</span>
                                            <input type="date" wire:model.debounce.300ms="to" wire:change="dateRange()" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Search --}}
                            <div class="col-md-5" style="float: right; padding-right: 2px; margin-bottom: 10px">
                                <div class="form-group">
                                    <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search incidents...') }}">
                                </div>
                            </div>

                            {{-- Table --}}
                        <table class="table table-striped table-bordered table-sm table-hover" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th class="th-sm" style="width: 10%">{{ __('Incident#') }}</th>
                                    <th class="th-sm" style="width: 15%">{{ __('Type & Category') }}</th>
                                    <th class="th-sm" style="width: 18%">{{ __('MOT & Asset') }}</th>
                                    <th class="th-sm" style="width: 15%">{{ __('Person Involved') }}</th>
                                    <th class="th-sm" style="width: 18%">{{ __('Location & Dates') }}</th>
                                    <th class="th-sm" style="width: 12%">{{ __('Risk Snapshot') }}</th>
                                    <th class="th-sm" style="width: 4%">Auth</th>
                                    <th class="th-sm" style="width: 6%">{{ __('Status') }}</th>
                                    <th class="th-sm" style="width: 8%">{{ __('Actions') }}</th>
                                </tr>
                            </thead>

                            @if (isset($incidents) && $incidents->count())
                                <tbody>
                                @forelse ($incidents as $incident)
                                    <tr wire:key="{{ '59b238-64-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($incident->id ?? '') }}">
                                        {{-- Incident meta --}}
                                        <td>
                                            <strong>{{ $incident->incident_number }}</strong>
                                            <br>
                                            <small>
                                                <strong>{{ __('By:') }}</strong>
                                                {{ ucfirst($incident->user->name ?? '') }}
                                                {{ ucfirst($incident->user->surname ?? '') }}
                                                <br>
                                                <strong>{{ __('On:') }}</strong> {{ $incident->created_at->format('d M Y H:i') }}
                                            </small>
                                        </td>

                                        {{-- Type & Category (from form: incident_type + category) --}}
                                        <td>
                                             <span class="badge bg-default">{{ $incident->incident_type }}</span>
                                            <br>
                                            <small>
                                                <strong>{{ __('Category:') }}</strong> {{ $incident->category ?? 'Other Incident' }} <br>
                                                 @if(!empty($incident->occupation))
                                                    <strong>{{ __('Occupation:') }}</strong> {{ $incident->occupation }}
                                                @endif
                                            </small>
                                        </td>

                                        {{-- MOT & Asset (Horse / Vehicle / Trailer) --}}
                                         <td>
                                            @if($incident->horse)
                                                <i class="fa fa-truck"></i>
                                                Horse | {{ $incident->horse->identifier_label }}
                                            @elseif($incident->vehicle)
                                                <i class="fa fa-car"></i>
                                                Vehicle | {{ $incident->vehicle->identifier_label }}
                                            @elseif($incident->trailer)
                                                <i class="fa fa-truck"></i>
                                                Trailer | {{ $incident->trailer->identifier_label }}
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        {{-- Person Involved (Driver / Employee) --}}
                                        <td>
                                            @if ($incident->driver && $incident->driver->employee)
                                                <strong>{{ __('Driver') }}</strong><br>
                                                {{ ucfirst($incident->driver->employee->name) }}
                                                {{ ucfirst($incident->driver->employee->surname) }}
                                            @elseif ($incident->employee)
                                                <strong>{{ __('Employee') }}</strong><br>
                                                {{ ucfirst($incident->employee->name) }}
                                                {{ ucfirst($incident->employee->surname) }}
                                            @else
                                                <span class="text-muted">{{ __('Not captured') }}</span>
                                            @endif
                                            @if (!empty($incident->experience))
                                                <br><small class="text-muted">
                                                    <strong>{{ __('Experience:') }}</strong> {{ $incident->experience }} yrs
                                                </small>
                                            @endif
                                        </td>

                                        {{-- Location & Dates (date, report_date, location) --}}
                                        <td>
                                            <small class="text-muted">
                                                <strong>{{ __('Location:') }}</strong> {{ $incident->location }}<br>
                                              
                                                <strong>{{ __('Incident:') }}</strong> {{ $incident->date ? \Carbon\Carbon::parse($incident->date)->format('d M Y H:i') : 'N/A' }}
                                                <br>
                                                <strong>{{ __('Reported:') }}</strong> {{ $incident->report_date ? \Carbon\Carbon::parse($incident->report_date)->format('d M Y H:i') : 'N/A' }}
                                           
                                            </small>
                                        </td>

                                        {{-- Risk Snapshot (loss_potential, occurance, media_coverage) --}}
                                        <td>
                                            <small class="text-muted">
                                                @if (!empty($incident->loss_potential))
                                                    <strong>{{ __('Loss:') }}</strong> {{ $incident->loss_potential }}<br>
                                                @endif
                                                @if (!empty($incident->occurance))
                                                    <strong>{{ __('Prob:') }}</strong> {{ $incident->occurance }}<br>
                                                @endif
                                                @if (!empty($incident->media_coverage))
                                                    <strong>{{ __('Media:') }}</strong> {{ $incident->media_coverage }}
                                                @endif
                                            </small>
                                        </td>

                                        {{-- Authorization --}}
                                        <td>
                                            @php
                                                $auth = $incident->authorization;
                                                $authClass = $auth === 'approved'
                                                    ? 'success'
                                                    : ($auth === 'rejected' ? 'danger' : 'warning');
                                            @endphp
                                            <span class="badge bg-{{ $authClass }}">
                                                {{ ucfirst($auth ?? 'pending') }}
                                            </span>
                                        </td>

                                        {{-- Open / Closed --}}
                                        <td>
                                            <span class="badge bg-{{ $incident->status == 1 ? 'warning' : 'success' }}">
                                                {{ $incident->status == 1 ? 'Open' : 'Closed' }}
                                            </span>
                                        </td>

                                        {{-- Actions --}}
                                        <td class="w-10 line-height-35 table-dropdown">
                                            <div class="dropdown">
                                                <button class="btn btn-default dropdown-toggle" type="button"
                                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-bars"></i>
                                                    <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a href="{{ route('incidents.show', $incident->id) }}">
                                                            <i class="fa fa-eye color-default"></i> {{ __('View') }}
                                                        </a>
                                                    </li>
                                                     <li><a href="#" wire:click="authorize({{$incident->id}})"><i class="fas fa-gavel color-success"></i> {{ __('Authorization') }}</a></li>
                                                </ul>
                                            </div>

                                            @include('incidents.delete')
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9">
                                            <div style="text-align:center; color:grey; padding:5px; font-size:17px">
                                                {{ __('No incidents found...') }}
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                                </tbody>
                            @else
                                <tbody>
                                    <tr>
                                        <td colspan="9" class="text-center">
                                            <img style="padding-top:7%; max-width:250px;" src="{{ asset('images/nodata.png') }}" alt="No data">
                                        </td>
                                    </tr>
                                </tbody>
                            @endif
                        </table>

                            {{-- Pagination --}}
                            <nav class="text-center" style="float: right">
                                <ul class="pagination rounded-corners">
                                    @if(isset($incidents))
                                        {{ $incidents->links() }}
                                    @endif
                                </ul>
                            </nav>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

      <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="authorizationModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-gavel"></i> {{ __('Authorize Incident') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">{{ __('Authorize') }}</label>
                    <select class="form-control" wire:model.debounce.300ms="authorize">
                        <option value="">{{ __('Select Decision') }}</option>
                        <option value="approved">{{ __('Approve') }}</option>
                        <option value="rejected">{{ __('Reject') }}</option>
                    </select>
                        @error('authorize') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="comment">{{ __('Comment') }}</label>
                  <textarea class="form-control" wire:model.debounce.300ms="comments" cols="30" rows="3"></textarea>
                        @error('comments') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <input type="checkbox" wire:model.debounce.300ms="stay_on_page" class="line-style" id="stay_on_page" />
                        <label for="stay_on_page" class="radio-label">Stay on this page after authorizing (don't redirect to Approved/Rejected)</label>
                    </div>

                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-refresh"></i>{{ __('Update') }}</button>
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>
</div>