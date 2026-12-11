<div>
    <section class="section">
        <x-loading/>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-heading">
                            <div class="panel-title">
                                <h5>{{ __('Container Stages') }}</h5>
                                <small style="color: green">The lifecycle a container moves through on a Freight Job (Containers &gt; Next Stage / Record milestone), in order.
                                    Charge Types that track free time start and stop their clocks on these stages, on the date the stage is recorded with.</small>
                            </div>
                        </div>
                        <div class="panel-body">
                            <form wire:submit.prevent="save" class="mb-20">
                                <h6 class="underline mb-10"><strong>{{ $stage_id ? 'Edit Stage' : 'Add Custom Stage' }}</strong></h6>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Name') }} <span class="required" style="color: red">*</span></label>
                                            <input type="text" class="form-control" wire:model.defer="name" placeholder="{{ __('e.g. Fumigated') }}">
                                            @error('name') <span class="text-danger error">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>{{ __('Comes After') }} @unless ($editing_system)<span class="required" style="color: red">*</span>@endunless</label>
                                            @if ($editing_system)
                                                <input type="text" class="form-control" value="Fixed (system stage)" disabled>
                                            @else
                                                <select class="form-control" wire:model.defer="after_code">
                                                    <option value="">{{ __('Select Stage') }}</option>
                                                    @foreach ($stages as $s)
                                                        @if ($s->id !== $stage_id)
                                                            <option value="{{ $s->code }}">{{ $loop->iteration }}. {{ $s->name }}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            @endif
                                            @error('after_code') <span class="text-danger error">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label title="{{ __('The freight job moves to this status when its containers reach this stage') }}">{{ __('Sets Job Status') }}</label>
                                            <select class="form-control" wire:model.defer="job_status">
                                                <option value="">{{ __('No change') }}</option>
                                                @foreach ($jobStatuses as $status)
                                                    <option value="{{ $status }}">{{ ucwords(str_replace('_', ' ', $status)) }}</option>
                                                @endforeach
                                            </select>
                                            @error('job_status') <span class="text-danger error">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Explanation') }}</label>
                                            <textarea class="form-control" rows="1" wire:model.defer="description" placeholder="What has happened to the container at this stage"></textarea>
                                            @error('description') <span class="text-danger error">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-1">
                                        <label>&nbsp;</label>
                                        <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-save"></i></button>
                                    </div>
                                    @if ($stage_id)
                                        <div class="col-md-1">
                                            <label>&nbsp;</label>
                                            <a href="#" wire:click.prevent="resetForm" class="btn btn-default btn-block">{{ __('Cancel') }}</a>
                                        </div>
                                    @endif
                                </div>
                                @if ($editing_system)
                                    <div style="font-size:12px; line-height:1.4; color:#c77a00;"><i class="fa fa-cube"></i> System stage: you can rename it, change its explanation and the job status it sets; its position is fixed because the built-in Port Storage / Demurrage / Detention clocks depend on it.</div>
                                @endif
                                <div style="font-size:12px; line-height:1.4; color:#31708f; margin-top:4px;"><i class="fa fa-info-circle"></i> When a container reaches a stage, its freight job moves to that stage's job status. A job with several containers follows the least advanced one. Invoiced, Closed and Cancelled jobs are never changed.</div>
                            </form>

                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr><th>#</th><th>{{ __('Stage') }}</th><th>{{ __('What it means') }}</th><th>{{ __('Sets Job Status') }}</th><th>{{ __('Clock effect') }}</th><th>{{ __('Type') }}</th><th>{{ __('Active') }}</th><th></th></tr>
                                </thead>
                                <tbody>
                                    @foreach ($stageRows as $stage)
                                        @php $effect = $effects[$stage->code] ?? []; @endphp
                                        <tr wire:key="container-stage-{{ $stage->id }}" class="{{ $stage->is_active ? '' : 'text-muted' }}">
                                            <td>{{ $stageRows->firstItem() + $loop->index }}</td>
                                            <td><strong>{{ $stage->name }}</strong><br><small class="text-muted">{{ $stage->code }}</small></td>
                                            <td>{{ $stage->description }}</td>
                                            <td>
                                                @if ($stage->job_status)
                                                    <span class="label label-primary">{{ ucwords(str_replace('_', ' ', $stage->job_status)) }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @foreach ($effect['starts'] ?? [] as $charge)
                                                    <span class="label label-success" title="{{ __('Clock starts') }}">&#9654; Starts {{ $charge }}</span><br>
                                                @endforeach
                                                @foreach ($effect['stops'] ?? [] as $charge)
                                                    <span class="label label-danger" title="{{ __('Clock stops') }}">&#9632; Stops {{ $charge }}</span><br>
                                                @endforeach
                                                @if (empty($effect))
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($stage->is_system)
                                                    <span class="label label-default">{{ __('System') }}</span>
                                                @else
                                                    <span class="label label-info">{{ __('Custom') }}</span>
                                                @endif
                                            </td>
                                            <td>{{ $stage->is_active ? 'Yes' : 'No' }}</td>
                                            <td style="white-space:nowrap">
                                                @if ($stage->id)
                                                    <a href="#" wire:click.prevent="edit({{ $stage->id }})" class="btn btn-xs btn-default" title="{{ __('Edit') }}"><i class="fa fa-edit"></i></a>
                                                    @unless ($stage->is_system)
                                                        <a href="#" wire:click.prevent="toggleActive({{ $stage->id }})" class="btn btn-xs btn-warning" title="{{ $stage->is_active ? 'Deactivate' : 'Activate' }}"><i class="fa fa-{{ $stage->is_active ? 'eye-slash' : 'eye' }}"></i></a>
                                                        <a href="#" wire:click.prevent="delete({{ $stage->id }})" wire:confirm="Remove this stage?" class="btn btn-xs btn-danger" title="{{ __('Delete') }}"><i class="fa fa-trash"></i></a>
                                                    @endunless
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @include('livewire.freight.partials.pagination', ['paginator' => $stageRows])
                            <small class="text-muted">
                                {{ __('Deactivated stages are skipped by') }} <em>{{ __('Next Stage') }}</em> and hidden from the dropdowns, but stay on containers that already reached them.
                                Demurrage and Detention are independent estimates for different carrier billing structures &mdash; do not sum them.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
