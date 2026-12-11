<div>
    {{-- ======================= Reminders ======================= --}}
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="candidateRemindersModal" tabindex="-1" role="dialog" aria-labelledby="candidateRemindersLabel">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="candidateRemindersLabel"><i class="fa fa-bell"></i> {{ __('Reminders:') }} {{ $candidate_name }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <div class="modal-body">
                    @if ($showReminderForm)
                        <form wire:submit.prevent="saveReminder()" style="background:#f7f7f9; border:1px solid #e5e5e5; border-radius:4px; padding:12px 14px; margin-bottom:14px;">
                            <h5 style="margin-top:0;">{{ $reminder_id ? 'Edit Reminder' : 'New Reminder' }}</h5>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>{{ __('Type') }}<span class="required" style="color: red">*</span></label>
                                        <select class="form-control" wire:model="reminder_type" required>
                                            @foreach ($types as $type)
                                                <option value="{{ $type }}">{{ $type }}</option>
                                            @endforeach
                                        </select>
                                        @error('reminder_type') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('Reminder') }}<span class="required" style="color: red">*</span></label>
                                        <input type="text" class="form-control" wire:model.defer="reminder_title" placeholder="{{ __('e.g. Send contract for signing') }}" required>
                                        @error('reminder_title') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>{{ __('Due Date') }}<span class="required" style="color: red">*</span></label>
                                        <input type="date" class="form-control" wire:model.defer="reminder_due_at" required>
                                        @error('reminder_due_at') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('Email me') }}</label>
                                        <div>
                                            @foreach ($remindOptions as $days => $label)
                                                <label style="font-weight:normal; margin-right:12px; white-space:nowrap;">
                                                    <input type="checkbox" value="{{ $days }}" wire:model.defer="reminder_days"> {{ $label }}
                                                </label>
                                            @endforeach
                                        </div>
                                        <label style="font-weight:normal; margin-top:4px;">
                                            <input type="checkbox" wire:model.defer="reminder_daily_when_overdue"> {{ __('Keep emailing daily once overdue') }}
                                        </label>
                                        @error('reminder_days') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('Also notify') }} <small class="text-muted">{{ __('(you are always included)') }}</small></label>
                                        <div style="max-height:130px; overflow-y:auto; border:1px solid #ddd; border-radius:3px; padding:6px 8px; background:#fff;">
                                            @forelse ($staffOptions as $staff)
                                                @continue((int) $staff->id === (int) auth()->id())
                                                <label style="display:block; font-weight:normal; margin:0 0 2px 0;">
                                                    <input type="checkbox" value="{{ $staff->id }}" wire:model.defer="reminder_staff_ids">
                                                    {{ trim($staff->name . ' ' . $staff->surname) }}
                                                    @unless (filter_var($staff->email, FILTER_VALIDATE_EMAIL))
                                                        <small class="text-muted">{{ __('(bell only)') }}</small>
                                                    @endunless
                                                </label>
                                            @empty
                                                <small class="text-muted">{{ __('No other staff found.') }}</small>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>{{ __('Notes') }}</label>
                                <textarea class="form-control" rows="2" wire:model.defer="reminder_notes" placeholder="Optional, e.g. call the candidate about the police clearance"></textarea>
                            </div>
                            <div class="text-right">
                                <button type="button" class="btn btn-gray btn-rounded" wire:click="cancelReminder"><i class="fa fa-times"></i> {{ __('Cancel') }}</button>
                                <button type="submit" class="btn bg-success btn-rounded"><i class="fa fa-save"></i> {{ $reminder_id ? 'Update' : 'Save' }}</button>
                            </div>
                        </form>
                    @else
                        <div class="text-right" style="margin-bottom:10px;">
                            <button type="button" class="btn btn-success btn-rounded btn-sm" wire:click="newReminder"><i class="fa fa-plus"></i> {{ __('New Reminder') }}</button>
                        </div>
                    @endif

                    <table class="table table-striped table-bordered table-sm" style="margin-bottom:0;">
                        <thead>
                            <tr>
                                <th>{{ __('Type') }}</th>
                                <th>{{ __('Reminder') }}</th>
                                <th>{{ __('Due') }}</th>
                                <th>{{ __('Emails') }}</th>
                                <th>{{ __('Notify') }}</th>
                                <th style="width:110px;" class="text-center">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($reminders as $reminder)
                                @php $daysLeft = $reminder->daysLeft(); @endphp
                                <tr wire:key="cand-rem-{{ $reminder->id }}" style="{{ $reminder->isDone() ? 'opacity:.6;' : '' }}">
                                    <td>{{ $reminder->type }}</td>
                                    <td>
                                        {{ $reminder->title }}
                                        @if ($reminder->notes)<br><small class="text-muted">{{ $reminder->notes }}</small>@endif
                                    </td>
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
                                    <td><small>{{ $reminder->remindLabel() }}</small></td>
                                    <td><small>
                                        {{ trim(($reminder->user->name ?? '') . ' ' . ($reminder->user->surname ?? '')) }}
                                        @foreach ((array) $reminder->staff_user_ids as $sid)
                                            @if (isset($staffById[$sid])), {{ trim($staffById[$sid]->name . ' ' . $staffById[$sid]->surname) }}@endif
                                        @endforeach
                                    </small></td>
                                    <td class="text-center" style="white-space:nowrap;">
                                        <a href="#" wire:click.prevent="toggleReminderDone({{ $reminder->id }})" title="{{ $reminder->isDone() ? 'Reopen' : 'Mark done' }}"><i class="fa {{ $reminder->isDone() ? 'fa-undo' : 'fa-check color-success' }}"></i></a>
                                        &nbsp;
                                        <a href="#" wire:click.prevent="editReminder({{ $reminder->id }})" title="{{ __('Edit') }}"><i class="fa fa-edit"></i></a>
                                        &nbsp;
                                        <a href="#" wire:click.prevent="deleteReminder({{ $reminder->id }})" wire:confirm="Delete this reminder?" title="{{ __('Delete') }}"><i class="fa fa-trash color-danger"></i></a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted" style="padding:12px;">{{ __('No reminders yet. Use New Reminder to set a contract, follow-up or checks reminder.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i> {{ __('Close') }}</button>
                </div>
            </div>
        </div>
    </div>
</div>
