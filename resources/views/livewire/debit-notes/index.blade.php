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
                                <a href="{{route('debit_notes.create')}}"  class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Debit Note') }}</a>
                                @if ($this->unpostedDebitNotesCount > 0)
                                    <a href="#" wire:click.prevent="bulkPostToLedger()" wire:loading.attr="disabled" onclick="return confirm('Post {{ $this->unpostedDebitNotesCount }} approved debit note(s) to the general ledger?')" class="btn btn-default border-danger btn-rounded btn-wide" title="{{ __('Post every approved, unposted debit note to the ledger') }}"><i class="fa fa-book"></i> {{ __('Bulk Post to Ledger (') }}{{ $this->unpostedDebitNotesCount }})</a>
                                @endif
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">

                            @include('partials.auth-status-filter', ['class' => 'col-md-3', 'style' => 'float: right; margin-bottom: 15px'])
                            <table id="debit_notesTable" class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>

                                    <th class="th-sm">{{ __('Debit Note#') }}
                                    </th>
                                    <th class="th-sm">{{ __('Bill#') }}
                                    </th>
                                    <th class="th-sm">{{ __('Vendor') }}
                                    </th>
                                    <th class="th-sm">{{ __('Date') }}
                                    </th>
                                    <th class="th-sm">{{ __('Currency') }}
                                    </th>
                                    <th class="th-sm">{{ __('Total') }}
                                    </th>
                                    <th class="th-sm">{{ __('Authorization') }}
                                    </th>
                                    <th class="th-sm">{{ __('Ledger') }}
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if ($debit_notes->count()>0)
                                <tbody>
                                    @foreach ($debit_notes as $debit_note)
                                  <tr wire:key="{{ 'de0ce8-48-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($debit_note->id ?? '') }}">
                                    <td>{{$debit_note->debit_note_number}}</td>
                                    <td>
                                        @if ($debit_note->bill)
                                        <a href="{{ route('bills.show',$debit_note->bill->id) }}" target="_blank" rel="noopener noreferrer" style="color: blue">{{$debit_note->bill ? $debit_note->bill->bill_number : ""}} </a>
                                        @endif
                                    </td>
                                    <td>{{$debit_note->vendor ? $debit_note->vendor->name : "undefined"}}</td>
                                    <td>{{$debit_note->date}}</td>
                                    <td>{{$debit_note->currency ? $debit_note->currency->name : "undefined"}}</td>
                                    <td>
                                        @if ($debit_note->total)
                                             {{$debit_note->currency ? $debit_note->currency->symbol : ""}}{{number_format($debit_note->total,2)}}
                                        @endif
                                    </td>
                                    <td><span class="badge bg-{{($debit_note->authorization == 'approved') ? 'success' : (($debit_note->authorization == 'rejected') ? 'danger' : 'warning') }}">{{($debit_note->authorization == 'approved') ? 'approved' : (($debit_note->authorization == 'rejected') ? 'rejected' : 'pending') }}</span></td>
                                    <td>
                                        @if ($debit_note->journal_entry)
                                            <span class="badge bg-success" title="Journal {{ $debit_note->journal_entry->journal_number }}">{{ __('Posted') }}</span>
                                        @elseif ($debit_note->authorization == 'approved')
                                            <span class="badge bg-danger">{{ __('Not Posted') }}</span>
                                            <br>
                                            <a href="#" wire:click.prevent="postToLedger({{ $debit_note->id }})" wire:loading.attr="disabled" style="color:#d9534f" title="{{ __('Post to General Ledger') }}"><i class="fa fa-book"></i> {{ __('Post to Ledger') }}</a>
                                        @else
                                            <span class="badge bg-secondary">N/A</span>
                                        @endif
                                    </td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="{{route('debit_notes.show',$debit_note->id)}}"  ><i class="fas fa-eye color-default"></i> {{ __('View') }}</a></li>
                                                @if ($debit_note->authorization == "approved")
                                                <li><a href="{{route('debit_notes.preview',$debit_note->id)}}"  ><i class="fas fa-file-invoice color-primary"></i> {{ __('Preview') }}</a></li>
                                                @endif
                                                <li><a href="{{route('debit_notes.edit',$debit_note->id)}}"  ><i class="fas fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                <li><a href="#" data-toggle="modal" data-target="#debit_noteDeleteModal{{ $debit_note->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                            </ul>
                                        </div>
                                        @include('debit_notes.delete')
                                </td>
                                  </tr>
                                  @endforeach
                                </tbody>
                                @else
                                    <img style="padding-left: 35%; padding-top:7%; width:100% height:100%" src="{{asset('images/nodata.png')}}" alt="">
                                 @endif
                              </table>

                            <!-- /.col-md-12 -->
                        </div>
                    </div>
                </div>

            </div>
            <!-- /.row -->

        </div>
        <!-- /.container-fluid -->
    </section>
</div>
