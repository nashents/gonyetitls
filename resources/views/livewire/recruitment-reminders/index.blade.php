<div>
    <section class="section">
        <x-loading/>
        <div class="container-fluid">
            <div class="row" style="margin-bottom:10px;">
                @foreach ([
                    ['overdue', 'Overdue', '#c0392b', 'fa-exclamation-circle'],
                    ['today', 'Due Today', '#d35400', 'fa-clock-o'],
                    ['week', 'Next 7 Days', '#2980b9', 'fa-calendar'],
                    ['open', 'All Open', '#27ae60', 'fa-bell'],
                ] as [$key, $label, $color, $icon])
                    <div class="col-md-3 col-sm-6">
                        <a href="#" wire:click.prevent="setStatus('{{ $key }}')" style="text-decoration:none;">
                            <div class="panel" style="border-left:4px solid {{ $color }}; margin-bottom:10px; {{ $status === $key ? 'box-shadow:0 0 0 2px ' . $color . ';' : '' }}">
                                <div class="panel-body" style="padding:12px 15px;">
                                    <span style="font-size:24px; font-weight:600; color:{{ $color }};">{{ $tiles[$key] }}</span>
                                    <span class="pull-right" style="color:{{ $color }}; font-size:20px;"><i class="fa {{ $icon }}"></i></span>
                                    <div style="color:#555;">{{ $label }}</div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            <div class="panel">
                <div class="panel-body p-20" style="overflow-x:auto;">
                    <div class="row" style="margin-bottom:12px;">
                        <div class="col-md-3">
                            <select class="form-control" wire:model="status">
                                <option value="open">{{ __('Open') }}</option>
                                <option value="overdue">{{ __('Overdue') }}</option>
                                <option value="today">{{ __('Due today') }}</option>
                                <option value="week">{{ __('Next 7 days') }}</option>
                                <option value="done">{{ __('Done') }}</option>
                                <option value="all">{{ __('All') }}</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-control" wire:model="type">
                                <option value="">{{ __('All types') }}</option>
                                @foreach ($types as $t)
                                    <option value="{{ $t }}">{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" wire:model.debounce.400ms="search" placeholder="{{ __('Search reminder, candidate or application #') }}">
                        </div>
                        <div class="col-md-2" style="padding-top:7px;">
                            <label style="font-weight:normal;"><input type="checkbox" wire:model="mine"> {{ __('Only mine') }}</label>
                        </div>
                    </div>

                    <table class="table table-striped table-bordered table-sm">
                        <thead>
                            <tr>
                                <th>{{ __('Due') }}</th>
                                <th>{{ __('Type') }}</th>
                                <th>{{ __('Reminder') }}</th>
                                <th>{{ __('Candidate') }}</th>
                                <th>{{ __('Application') }}</th>
                                <th>{{ __('Emails') }}</th>
                                <th>{{ __('Set by') }}</th>
                                <th class="text-center" style="width:110px;">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($reminders as $reminder)
                                @php $daysLeft = $reminder->daysLeft(); $application = $reminder->candidate?->application; @endphp
                                <tr wire:key="rr-{{ $reminder->id }}" style="{{ $reminder->isDone() ? 'opacity:.6;' : '' }}">
                                    <td style="white-space:nowrap;">
                                        {{ $reminder->due_at->format('d M Y') }}<br>
                                        @if ($reminder->isDone())
                                            <span class="badge bg-success">{{ __('Done') }}</span>
                                        @elseif ($daysLeft < 0)
                                            <span class="badge bg-danger">{{ __('Overdue') }} {{ abs($daysLeft) }}d</span>
                                        @elseif ($daysLeft === 0)
                                            <span class="badge bg-warning">{{ __('Due today') }}</span>
                                        @else
                                            <small class="text-muted">{{ __('in') }} {{ $daysLeft }}d</small>
                                        @endif
                                    </td>
                                    <td>{{ $reminder->type }}</td>
                                    <td>
                                        {{ $reminder->title }}
                                        @if ($reminder->notes)<br><small class="text-muted">{{ \Illuminate\Support\Str::limit($reminder->notes, 80) }}</small>@endif
                                    </td>
                                    <td>{{ $reminder->candidateName() }}<br><small class="text-muted">{{ $reminder->candidate?->status }}</small></td>
                                    <td>
                                        @if ($application)
                                            <a href="{{ route('applications.show', $application->id) }}">{{ $application->application_number }}</a><br>
                                            <small class="text-muted">{{ $application->job_posting?->job_title?->title }}</small>
                                        @endif
                                    </td>
                                    <td><small>{{ $reminder->remindLabel() }}</small></td>
                                    <td><small>{{ trim(($reminder->user->name ?? '') . ' ' . ($reminder->user->surname ?? '')) }}</small></td>
                                    <td class="text-center" style="white-space:nowrap;">
                                        <a href="#" wire:click.prevent="toggleDone({{ $reminder->id }})" title="{{ $reminder->isDone() ? 'Reopen' : 'Mark done' }}"><i class="fa {{ $reminder->isDone() ? 'fa-undo' : 'fa-check color-success' }}"></i></a>
                                        &nbsp;
                                        <a href="#" wire:click.prevent="$emit('openCandidateReminders', {{ $reminder->candidate_id }})" title="{{ __('Open / edit') }}"><i class="fa fa-edit"></i></a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="text-center text-muted" style="padding:15px;">{{ __('No reminders found.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $reminders->links() }}
                </div>
            </div>
        </div>
    </section>

    @livewire('applications.candidate-extras', key('reminders-candidate-extras'))
</div>
