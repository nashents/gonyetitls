{{-- One truck stop row inside a route group. --}}
<tr wire:key="stop-{{ $truck_stop->id }}">
    <td style="padding-left:25px">{{ ucfirst($truck_stop->name) }}</td>
    <td style="min-width:200px">
        @foreach ($truck_stop->contacts as $contact)
            <div wire:key="stop-contact-{{ $contact->id }}" style="margin-bottom:3px">
                <strong>{{ trim($contact->name.' '.$contact->surname) }}</strong>
                @if ($contact->department) <small class="text-muted">({{ $contact->department }})</small> @endif
                <a href="#" wire:click.prevent="removeContact({{ $contact->id }})" wire:confirm="Remove {{ trim($contact->name.' '.$contact->surname) }} from {{ $truck_stop->name }}?" class="text-danger" title="{{ __('Remove contact') }}"><i class="fa fa-times"></i></a>
                <br>
                @if ($contact->phonenumber) <small><i class="fa fa-phone"></i> <a href="tel:{{ $contact->phonenumber }}">{{ $contact->phonenumber }}</a></small> @endif
                @if ($contact->email) <small><i class="fa fa-envelope"></i> <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></small> @endif
            </div>
        @endforeach
        @if ($truck_stop->contacts->isEmpty()) <small class="text-muted">{{ __('No contacts') }}</small> @endif
        <a href="#" wire:click.prevent="addContactFor({{ $truck_stop->id }})" class="btn btn-xs btn-success" title="{{ __('Add contact') }}"><i class="fa fa-plus"></i></a>
    </td>
    <td>{{ $truck_stop->rating }}</td>
    <td>
        @if (!$truck_stop->expiry_date)
            <span class="badge bg-secondary">{{ __('Not set') }}</span>
        @elseif ($truck_stop->expiry_date >= now()->toDateTimeString())
            <span class="badge bg-success">{{ $truck_stop->expiry_date }}</span>
        @else
            <span class="badge bg-danger">{{ $truck_stop->expiry_date }}</span>
        @endif
    </td>
    <td><span class="badge bg-{{ $truck_stop->status == 1 ? "success" : "danger" }}">{{ $truck_stop->status == 1 ? "Active" : "Inactive" }}</span></td>
    <td class="w-10 line-height-35 table-dropdown">
        <div class="dropdown">
            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fa fa-bars"></i>
                <span class="caret"></span>
            </button>
            <ul class="dropdown-menu">
                <li><a href="{{ route('truck_stops.show',$truck_stop->id) }}"><i class="fa fa-eye color-default"></i> {{ __('View') }}</a></li>
                <li><a href="#" wire:click="edit({{ $truck_stop->id }})"><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                <li><a href="#" data-toggle="modal" data-target="#truck_stopDeleteModal{{ $truck_stop->id }}"><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
            </ul>
        </div>
        @include('truck_stops.delete')
    </td>
</tr>
