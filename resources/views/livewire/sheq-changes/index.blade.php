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
                                <a href="" data-toggle="modal" data-target="#sheq_changeModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Change Request') }}</a>
                            </div>
                        </div>
                        <div class="panel-body p-20" style="overflow-x:auto; width:100%; height:100%;">
                            <div class="row" style="margin-bottom:10px">
                                <div class="col-md-4">
                                    <input type="text" class="form-control" placeholder="{{ __('Search...') }}" wire:model.debounce.500ms="search">
                                </div>
                                <div class="col-md-4">
                                    <select class="form-control" wire:model="authorization_filter">
                                        <option value="">{{ __('All Authorizations') }}</option>
                                        <option value="pending">{{ __('Pending') }}</option>
                                        <option value="approved">{{ __('Approved') }}</option>
                                        <option value="rejected">{{ __('Rejected') }}</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-control" wire:model="department_filter">
                                        <option value="">{{ __('All Departments') }}</option>
                                        @foreach ($departments as $department)
                                            <option value="{{$department->id}}">{{$department->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <table class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Number') }}</th>
                                    <th class="th-sm">{{ __('Department') }}</th>
                                    <th class="th-sm">{{ __('Requested By') }}</th>
                                    <th class="th-sm">{{ __('Date') }}</th>
                                    <th class="th-sm">{{ __('Type') }}</th>
                                    <th class="th-sm">{{ __('Description') }}</th>
                                    <th class="th-sm">{{ __('Risk Assessment') }}</th>
                                    <th class="th-sm">{{ __('Authorization') }}</th>
                                    <th class="th-sm">{{ __('Status') }}</th>
                                    <th class="th-sm">{{ __('Action') }}</th>
                                  </tr>
                                </thead>
                                @if (isset($sheq_changes))
                                <tbody>
                                    @forelse ($sheq_changes as $change)
                                  <tr wire:key="{{ '54491a-56-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($change->id ?? '') }}">
                                    <td>{{$change->change_number}}</td>
                                    <td>{{$change->department->name ?? '-'}}</td>
                                    <td>{{$change->requested_by ? $change->requested_by->name.' '.$change->requested_by->surname : '-'}}</td>
                                    <td>{{$change->request_date ? \Carbon\Carbon::parse($change->request_date)->format('d M Y') : '-'}}</td>
                                    <td>{{ucwords($change->type)}}</td>
                                    <td>{{ \Illuminate\Support\Str::limit($change->description, 60) }}</td>
                                    <td>
                                        @if ($change->risk_assessment)
                                            {{$change->risk_assessment->assessment_number}}
                                        @else
                                            <span class="label label-danger">{{ __('Not Linked') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($change->authorization == 'approved')
                                            <span class="label label-success">{{ __('Approved') }}</span>
                                        @elseif ($change->authorization == 'rejected')
                                            <span class="label label-danger">{{ __('Rejected') }}</span>
                                        @else
                                            <span class="label label-default">{{ __('Pending') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($change->status == 'closed')
                                            <span class="label label-success">{{ __('Closed') }}</span>
                                        @elseif ($change->status == 'implementing')
                                            <span class="label label-info">{{ __('Implementing') }}</span>
                                        @else
                                            <span class="label label-default">{{ __('Open') }}</span>
                                        @endif
                                    </td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                @if ($change->authorization == 'pending')
                                                    <li><a href="#" wire:click.prevent="approve({{$change->id}})"><i class="fa fa-check color-success"></i> {{ __('Approve') }}</a></li>
                                                    <li><a href="#" wire:click.prevent="reject({{$change->id}})"><i class="fa fa-ban color-danger"></i> {{ __('Reject') }}</a></li>
                                                @endif
                                                <li><a href="#" wire:click="edit({{$change->id}})"><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                <li><a href="#" wire:click.prevent="delete({{$change->id}})"><i class="fa fa-trash color-danger"></i> {{ __('Delete') }}</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                  </tr>
                                  @empty
                                  <tr>
                                    <td colspan="10">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Change Requests Found ....') }}
                                        </div>
                                    </td>
                                  </tr>
                                @endforelse
                                </tbody>
                                @else
                                    <img style="padding-left: 35%; padding-top:7%; width:100% height:100%" src="{{asset('images/nodata.png')}}" alt="">
                                @endif
                              </table>
                                 <nav class="text-center" style="float: right">
                                <ul class="pagination rounded-corners">
                                    @if (isset($sheq_changes))
                                        {{ $sheq_changes->links() }}
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal fade" id="sheq_changeDeleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-danger">
                <div class="modal-body">
                <center> <strong>{{ __('Are you sure you want to delete this Change Request?') }}</strong> </center>
                </div>
                <form wire:submit.prevent="destroy()" >
                <div class="modal-footer no-border">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn bg-white btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-black btn-wide btn-rounded" ><i class="fa fa-trash"></i>{{ __('Delete') }}</button>
                    </div>
                </div>
            </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal fade" id="sheq_changeRejectModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><i class="fas fa-ban"></i> {{ __('Reject Change Request') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="saveReject()" >
                <div class="modal-body">
                    <div class="form-group">
                        <label>{{ __('Reason for Rejection') }}</label>
                        <textarea class="form-control" wire:model.debounce.300ms="reason_rejected" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-danger btn-wide btn-rounded"><i class="fa fa-ban"></i>{{ __('Reject') }}</button>
                    </div>
                </div>
            </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="sheq_changeModal" tabindex="-1" role="dialog" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><i class="fas fa-plus"></i> {{ __('Add Change Request') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    @include('livewire.sheq-changes.form')
                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-save"></i>{{ __('Save') }}</button>
                    </div>
                </div>
            </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="sheq_changeEditModal" tabindex="-1" role="dialog" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><i class="fas fa-edit"></i> {{ __('Edit Change Request') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >
                <input type="hidden" wire:model="sheq_change_id">
                <div class="modal-body">
                    @include('livewire.sheq-changes.form')
                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-refresh"></i>{{ __('Update') }}</button>
                    </div>
                </div>
            </form>
            </div>
        </div>
    </div>

</div>
