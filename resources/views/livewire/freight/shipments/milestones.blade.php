<div>
    <div class="mb-10">
        <a href="#" class="btn btn-xs btn-info" data-toggle="modal" data-target="#addMilestoneModal{{ $job->id }}">
            <i class="fa fa-plus"></i> {{ __('Record Milestone') }}
        </a>
    </div>

    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>{{ __('Shipment') }}</th>
                <th>{{ __('Container') }}</th>
                <th>{{ __('Milestone') }}</th>
                <th>{{ __('Status') }}</th>
                <th>{{ __('Planned') }}</th>
                <th>{{ __('Actual') }}</th>
                <th>{{ __('Customer Visible') }}</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($milestones as $milestone)
                <tr wire:key="{{ '8f3648-22-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($milestone->id ?? '') }}">
                    <td>{{ $milestone->shipment?->shipment_number }}</td>
                    <td>{{ $milestone->shipping_container?->container_number }}</td>
                    <td>{{ $milestone->milestone_name }}</td>
                    <td>
                        @if ($milestone->status == 'completed')
                            <span class="label label-success label-wide">{{ __('Completed') }}</span>
                        @else
                            <span class="label label-warning label-wide">{{ ucfirst($milestone->status) }}</span>
                        @endif
                    </td>
                    <td>{{ $milestone->planned_at?->format('d M Y H:i') }}</td>
                    <td>{{ $milestone->actual_at?->format('d M Y H:i') }}</td>
                    <td>
                        <a href="#" wire:click.prevent="toggleVisibility({{ $milestone->id }})" title="{{ $milestone->is_customer_visible ? 'Visible to customer - click to hide' : 'Hidden from customer - click to show' }}">
                            <i class="fa {{ $milestone->is_customer_visible ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                        </a>
                    </td>
                    <td>
                        @if ($milestone->status != 'completed')
                            <a href="#" wire:click.prevent="complete({{ $milestone->id }})" class="btn btn-xs btn-success"><i class="fa fa-check"></i> {{ __('Complete') }}</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">{{ __('No milestones recorded for this job yet.') }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    @include('livewire.freight.partials.pagination', ['paginator' => $milestones])

    <!-- Record Milestone Modal -->
    <div wire:ignore.self class="modal fade" id="addMilestoneModal{{ $job->id }}" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form wire:submit.prevent="store">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                        <h4 class="modal-title">{{ __('Record Milestone') }}</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>{{ __('Shipment') }} <span class="required text-danger">*</span></label>
                            <select class="form-control" wire:model="shipment_id">
                                <option value="">{{ __('Select Shipment') }}</option>
                                @foreach ($job->shipments as $shipment)
                                    <option value="{{ $shipment->id }}">{{ $shipment->shipment_number }}</option>
                                @endforeach
                            </select>
                            @error('shipment_id') <span class="text-danger error">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label>{{ __('Milestone Code') }} <span class="required text-danger">*</span></label>
                            <input type="text" class="form-control" wire:model="milestone_code" placeholder="{{ __('e.g. customs_entry_submitted') }}">
                            @error('milestone_code') <span class="text-danger error">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label>{{ __('Milestone Name') }} <span class="required text-danger">*</span></label>
                            <input type="text" class="form-control" wire:model="milestone_name" placeholder="{{ __('e.g. Customs Entry Submitted') }}">
                            @error('milestone_name') <span class="text-danger error">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label>{{ __('Planned Date') }}</label>
                            <input type="datetime-local" class="form-control" wire:model="planned_at">
                        </div>
                        <div class="checkbox">
                            <label><input type="checkbox" wire:model="is_customer_visible"> {{ __('Visible to customer in the customer portal') }}</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn bg-gray" data-dismiss="modal">{{ __('Cancel') }}</button>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {{ __('Save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        window.addEventListener('hide-addMilestoneModal-{{ $job->id }}', event => {
            $('#addMilestoneModal{{ $job->id }}').modal('hide');
        })
    </script>
</div>
