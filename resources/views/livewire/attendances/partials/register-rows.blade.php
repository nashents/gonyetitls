{{-- Marking rows for $employees; $prefix keeps wire:keys unique per modal. --}}
@php $i = 1; @endphp
@forelse ($employees as $employee)
    <tr wire:key="{{ $prefix }}-row-{{ $employee->id }}">
        <td>
            {{$i++}}) {{$employee->name}} {{$employee->surname}}  <small><strong>{{$employee->post ? "(".$employee->post.")" : ""}}</strong></small>
            @if ($employee->driver)
                <span class="label label-info">{{ __('Driver') }}</span>
            @endif
            @if (!empty($otherKindRecords[$employee->id]))
                <span class="label label-warning" title="{{ __('This person seems to have two records: one as an employee and one as a driver. Fix the records in HR.') }}">{{ $otherKindRecords[$employee->id] }}</span>
            @endif
        </td>
        <td>
            <select class="form-control" wire:model.debounce.300ms="status.{{$employee->id}}" wire:key="{{ $prefix }}-status-{{ $employee->id }}" >
                <option value="">{{ __('Select Option') }}</option>
                <option value="absent">{{ __('Absent') }}</option>
                <option value="annual_leave">{{ __('Annual Leave') }}</option>
                <option value="compassionate_leave">{{ __('Compassionate Leave') }}</option>
                <option value="off">{{ __('Off') }}</option>
                <option value="present">{{ __('Present') }}</option>
                <option value="public_holiday">{{ __('Public Holiday') }}</option>
                <option value="sick_leave">{{ __('Sick Leave') }}</option>
                <option value="suspension">{{ __('Suspension') }}</option>
                <option value="training">{{ __('Training') }}</option>
                <option value="unpaid_leave">{{ __('Unpaid Leave') }}</option>
            </select>
        </td>
        <td>
            <select class="form-control" wire:model.debounce.300ms="shift.{{$employee->id}}" wire:key="{{ $prefix }}-shift-{{ $employee->id }}">
                <option value="">{{ __('Select Option') }}</option>
                <option value="day">{{ __('Day') }}</option>
                <option value="night">{{ __('Night') }}</option>
            </select>
        </td>
        <td>
            <input type="time" class="form-control" wire:model.debounce.300ms="checkin.{{$employee->id}}" wire:key="{{ $prefix }}-checkin-{{ $employee->id }}">
        </td>
        <td>
            <input type="time" class="form-control" wire:model.debounce.300ms="checkout.{{$employee->id}}" wire:key="{{ $prefix }}-checkout-{{ $employee->id }}">
        </td>
        <td>
            <select class="form-control" wire:model.debounce.300ms="notes.{{$employee->id}}" wire:key="{{ $prefix }}-notes-{{ $employee->id }}">
                <option value="">{{ __('Select Option') }}</option>
                <option value="early_arrival">{{ __('Early Arrival') }}</option>
                <option value="on_time">{{ __('On time') }}</option>
                <option value="slightly_late">{{ __('Slightly Late') }}</option>
                <option value="late_arrival">{{ __('Late Arrival') }}</option>
            </select>
        </td>
    </tr>
@empty
    @if (!empty($emptyMessage))
        <tr wire:key="{{ $prefix }}-empty">
            <td colspan="6" class="text-center text-muted" style="padding:15px">{{ $emptyMessage }}</td>
        </tr>
    @endif
@endforelse
