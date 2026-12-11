<div>
    <div class="row mt-30">
    
        <!-- /.col-md-3 -->

        <div class="col-md-10 col-md-offset-1" >

            <ul class="nav nav-tabs nav-justified" role="tablist">
                <li role="presentation" class="active" wire:ignore.self><a href="#basic" aria-controls="basic" role="tab" data-toggle="tab">{{ __('Application Details') }}</a></li>
                <li role="presentation" wire:ignore.self><a href="#qualifications" aria-controls="qualifications" role="tab" data-toggle="tab">{{ __('Qualifications') }}</a></li>
                <li role="presentation" wire:ignore.self><a href="#checks" aria-controls="checks" role="tab" data-toggle="tab">{{ __('Checks') }}</a></li>
                <li role="presentation" wire:ignore.self><a href="#scores" aria-controls="scores" role="tab" data-toggle="tab">{{ __('Interview Scores') }}</a></li>
                <li role="presentation" wire:ignore.self><a href="#documents" aria-controls="documents" role="tab" data-toggle="tab"><i class="fa fa-paperclip"></i> Attachments &amp; Documents ({{ $documentsCount }})</a></li>
                <li role="presentation" wire:ignore.self><a href="#reminders" aria-controls="reminders" role="tab" data-toggle="tab"><i class="fa fa-bell"></i> {{ __('Reminders (') }}{{ $reminders->where('status', 'open')->count() }})</a></li>
            </ul>
            <div class="tab-content bg-white p-15">
                <div role="tabpanel" class="tab-pane active" id="basic" wire:ignore.self>
                    <table class="table table-striped">

                        <tbody class="text-center line-height-35 ">
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Application#') }}</th>
                                <td class="w-20 line-height-35">{{$application->application_number}}</td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Applied On') }}</th>
                                <td class="w-20 line-height-35">{{$application->date}}</td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('CreatedBy') }}</th>
                                <td class="w-20 line-height-35">{{$application->user ? $application->user->name : ""}} {{$application->user ? $application->user->surname : ""}} </td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('CreatedOn') }}</th>
                                <td class="w-20 line-height-35">{{$application->created_at}}</td>
                            </tr>
                            
                          
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Fullname') }}</th>
                                    <td class="w-20 line-height-35">{{$candidate->first_name}} {{$candidate->last_name}}</td>
                                </tr>
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Gender') }}</th>
                                    <td class="w-20 line-height-35">{{$candidate->gender}}</td>
                                </tr>
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('DOB') }}</th>
                                    <td class="w-20 line-height-35">{{$candidate->dob}}</td>
                                </tr>
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Age') }}</th>
                                    <td class="w-20 line-height-35">{{$candidate->age ? $candidate->age."Year(s)" : ""}}</td>
                                </tr>
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Phonenumber') }}</th>
                                    <td class="w-20 line-height-35">{{$candidate->phone}}</td>
                                </tr>
                                <tr>
                                    <th class="w-10 text-center line-height-35">Email</th>
                                    <td class="w-20 line-height-35">{{$candidate->email}}</td>
                                </tr>
                              
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('ID#') }}</th>
                                    <td class="w-20 line-height-35">{{$candidate->national_id}}</td>
                                </tr>
                             
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('License#') }}</th>
                                    <td class="w-20 line-height-35">{{$candidate->drivers_license_number}}</td>
                                </tr>
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Experience') }}</th>
                                    <td class="w-20 line-height-35">{{$candidate->years_experience ? $candidate->years_experience."Year(s)" : ""}}</td>
                                </tr>
                             
                        </tbody>
                    </table>
                </div>
                <div role="tabpanel" class="tab-pane" id="qualifications" wire:ignore.self>
                    <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                            <th class="th-sm">{{ __('Name') }}
                            </th>
                            <th class="th-sm">{{ __('Level') }}
                            </th>
                            <th class="th-sm">{{ __('Date Awarded') }}
                            </th>
                            <th class="th-sm">{{ __('Expiry') }}
                            </th>
                            <th class="th-sm">{{ __('Attachment') }}
                            </th>
                            <th class="th-sm">{{ __('Status') }}
                            </th>
                            </tr>
                        </thead>
                        @if (isset($recruitment_qualifications))
                            <tbody>
                                @forelse ($recruitment_qualifications as $recruitment_qualification)
                                <tr>
                                <td>{{$recruitment_qualification->qualification ? $recruitment_qualification->qualification->name : ""}}</td>
                                <td>{{$recruitment_qualification->level}}</td>
                                <td>{{$recruitment_qualification->date_awarded}}</td>
                                <td>{{$recruitment_qualification->expires_at}}</td>
                                <td><a href="{{asset('myfiles/documents/'.$recruitment_qualification->certificate_path)}}" style="color: blue" target="_blank">{{$recruitment_qualification->certificate_path}}</a></td>
                                <td>{{$recruitment_qualification->status}}</td>
                            </tr>
                                @empty
                                    <tr>
                                    <td colspan="11">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Qualifications Found ....') }}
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
                            @if (isset($qualifications))
                                @if ($qualifications->count()>0)
                                    {{ $qualifications->links() }} 
                                @endif
                            @endif 
                        </ul>
                    </nav> 
                </div> 
                <div role="tabpanel" class="tab-pane" id="checks" wire:ignore.self>
                    <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                            <th class="th-sm">{{ __('Stage') }}
                            </th>
                            <th class="th-sm">{{ __('Result') }}
                            </th>
                            <th class="th-sm">{{ __('Attachment') }}
                            </th>
                            <th class="th-sm">{{ __('Comments') }}
                            </th>
                            </tr>
                        </thead>
                        @if (isset($checks))
                            <tbody>
                                @forelse ($checks as $check)
                                <tr>
                                    <td>{{$check->type}}</td>
                                    <td>{{$check->result}}</td>
                                    <td><a href="{{asset('myfiles/documents/'.$check->attachment_path)}}" style="color: blue" target="_blank">{{$check->attachment_path}}</a></td>
                                    <td>{{$check->comment}}</td>
                                </tr>
                                @empty
                                    <tr>
                                    <td colspan="11">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Checks Found ....') }}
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
                            @if (isset($checks))
                                @if ($checks->count()>0)
                                    {{ $checks->links() }} 
                                @endif
                            @endif 
                        </ul>
                    </nav> 
                </div> 
                <div role="tabpanel" class="tab-pane" id="scores" wire:ignore.self>
                      <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                            <th class="th-sm">{{ __('Stage') }}
                            </th>
                            <th class="th-sm">{{ __('Criterion') }}
                            </th>
                            <th class="th-sm">{{ __('Weight') }}
                            </th>
                            <th class="th-sm">{{ __('Score') }}
                            </th>
                            <th class="th-sm">{{ __('Comments') }}
                            </th>
                            </tr>
                        </thead>
                        @if (isset($scores))
                            <tbody>
                                @forelse ($scores as $score)
                                <tr>
                                    <td>{{$score->stage}}</td>
                                    <td>{{$score->criterion}}</td>
                                    <td>{{$score->weight}}</td>
                                    <td>{{$score->score_percent ? $score->score_percent."%" : ""}}</td>
                                    <td>{{$score->comment}}</td>
                                </tr>
                                @empty
                                    <tr>
                                    <td colspan="11">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Scores Found ....') }}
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
                            @if (isset($scores))
                                @if ($scores->count()>0)
                                    {{ $scores->links() }} 
                                @endif
                            @endif 
                        </ul>
                    </nav> 
                </div> 
                
                <div role="tabpanel" class="tab-pane" id="documents" wire:ignore.self>
                  @livewire('documents.index', ['id' => $application->id,'category' => 'application'], key('application-documents-'.$application->id))
                </div> 
                <div role="tabpanel" class="tab-pane" id="reminders" wire:ignore.self>
                    <div class="text-right" style="margin-bottom:10px;">
                        <a href="#" class="btn btn-success btn-rounded btn-sm" wire:click.prevent="$emit('openCandidateReminders', {{ $candidate_id }})"><i class="fa fa-bell"></i> {{ __('Add / Manage Reminders') }}</a>
                    </div>
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>{{ __('Due') }}</th>
                                <th>{{ __('Type') }}</th>
                                <th>{{ __('Reminder') }}</th>
                                <th>{{ __('Emails') }}</th>
                                <th>{{ __('Set by') }}</th>
                                <th>{{ __('Status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($reminders as $reminder)
                                @php $daysLeft = $reminder->daysLeft(); @endphp
                                <tr wire:key="show-rem-{{ $reminder->id }}" style="{{ $reminder->isDone() ? 'opacity:.6;' : '' }}">
                                    <td style="white-space:nowrap;">{{ $reminder->due_at->format('d M Y') }}</td>
                                    <td>{{ $reminder->type }}</td>
                                    <td>
                                        {{ $reminder->title }}
                                        @if ($reminder->notes)<br><small class="text-muted">{{ $reminder->notes }}</small>@endif
                                    </td>
                                    <td><small>{{ $reminder->remindLabel() }}</small></td>
                                    <td>{{ trim(($reminder->user->name ?? '') . ' ' . ($reminder->user->surname ?? '')) }}</td>
                                    <td>
                                        @if ($reminder->isDone())
                                            <span class="badge bg-success">{{ __('Done') }}</span>
                                        @elseif ($daysLeft < 0)
                                            <span class="badge bg-danger">{{ __('Overdue') }} {{ abs($daysLeft) }}d</span>
                                        @elseif ($daysLeft === 0)
                                            <span class="badge bg-warning">{{ __('Due today') }}</span>
                                        @else
                                            <span class="badge bg-info">{{ __('Due in') }} {{ $daysLeft }}d</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted" style="padding:15px;">{{ __('No reminders yet. Use Add / Manage Reminders to set a contract, follow-up or checks reminder.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="btn-group pull-right mt-10" >
                           <a onclick="goBack()" class="btn bg-gray btn-wide btn-rounded"><i class="fa fa-arrow-left"></i>{{ __('Back') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.col-md-9 -->
    </div>
   

    @livewire('applications.candidate-extras', key('show-candidate-extras'))
</div>
