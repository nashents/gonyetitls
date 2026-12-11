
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
                                <a href="{{route('salaries.create')}}"  class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Salary') }}</a>
                                @can('create', App\Models\Salary::class)
                                <a href="" data-toggle="modal" data-target="#salariesImportModal" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-upload"></i>{{ __('Import') }}</a>
                                @endcan
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                            <p style="color: green">{{ __('Only retrieves salaries for active employees.') }}</p>
                            <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>

                                    <th class="th-sm">{{ __('Salary#') }}
                                    </th>
                                    <th class="th-sm">{{ __('Employee') }}
                                    </th>
                                    <th class="th-sm">{{ __('Currency') }}
                                    </th>
                                    <th class="th-sm">{{ __('Basic') }}
                                    </th>
                                    <th class="th-sm">{{ __('Gross') }}
                                    </th>
                                    <th class="th-sm">{{ __('Net') }}
                                    </th>
                                    <th class="th-sm">{{ __('Allowances') }}
                                    </th>
                                    <th class="th-sm">{{ __('Deductions (incl. Loans, PAYE, AIDS Levy)') }}
                                    </th>
                                    <th class="th-sm">{{ __('Status') }}
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if (isset($salaries))
                                <tbody>
                                    @forelse ($salaries as $salary)
                                  <tr>
                                    <td>{{$salary->salary_number}}</td>
                                    <td>{{$salary->employee ? $salary->employee->name : ""}} {{$salary->employee ? $salary->employee->surname : ""}}</td>
                                    <td>{{$salary->currency ? $salary->currency->name : ""}}</td>
                                    <td>
                                        @if ($salary->basic)
                                          {{$salary->currency ? $salary->currency->symbol : ""}}{{number_format($salary->basic,2)}}        
                                        @endif
                                    </td>
                                    <td>
                                        @if ($salary->gross)
                                          {{$salary->currency ? $salary->currency->symbol : ""}}{{number_format($salary->gross,2)}}
                                        @endif
                                    </td>
                                    <td>
                                        @if ($salary->net)
                                          {{$salary->currency ? $salary->currency->symbol : ""}}{{number_format($salary->net,2)}}
                                        @endif
                                    </td>

                                    @php
                                        $allowanceBadges = [];
                                        $deductionBadges = [];

                                        foreach ($salary->salary_items as $item) {
                                            $label = null;

                                            if ($item->earning_line) {
                                                $label = $item->earning_line->name;
                                            } elseif ($item->deduction) {
                                                $label = $item->deduction->name;
                                            } elseif ($item->loan) {
                                                $label = 'Loan: ' . ($item->loan->loan_type->name ?? $item->loan->loan_number);
                                            } elseif ($item->recovery) {
                                                $label = $item->recovery->deduction->name ?? ('Recovery: ' . $item->recovery->recovery_number);
                                            }

                                            if (!$label) {
                                                continue;
                                            }

                                            $amount = ($salary->currency ? $salary->currency->symbol : "") . number_format($item->amount ?? 0, 2);
                                            $isEarning = $item->earning_line || ($item->recovery && $item->recovery->type == 'Gain');

                                            if ($isEarning) {
                                                $allowanceBadges[] = $label . ': ' . $amount;
                                            } else {
                                                $deductionBadges[] = $label . ': ' . $amount;
                                            }
                                        }
                                    @endphp
                                    <td style="min-width:200px;">
                                        <div class="d-flex flex-wrap" style="gap:4px;">
                                            @forelse ($allowanceBadges as $badge)
                                                <span class="badge bg-success">{{ $badge }}</span>
                                            @empty
                                                <span class="text-muted">&mdash;</span>
                                            @endforelse
                                        </div>
                                    </td>
                                    <td style="min-width:220px;">
                                        <div class="d-flex flex-wrap" style="gap:4px;">
                                            @if ($salary->paye)
                                                <span class="badge bg-warning" title="{{ __('PAYE deducted') }}">{{ __('PAYE') }}</span>
                                            @endif
                                            @if ($salary->aids_levy)
                                                <span class="badge bg-warning" title="{{ __('AIDS Levy deducted') }}">{{ __('AIDS Levy') }}</span>
                                            @endif
                                            @foreach ($deductionBadges as $badge)
                                                <span class="badge bg-danger">{{ $badge }}</span>
                                            @endforeach
                                            @if (!$salary->paye && !$salary->aids_levy && empty($deductionBadges))
                                                <span class="text-muted">&mdash;</span>
                                            @endif
                                        </div>
                                    </td>

                                    <td><span class="badge bg-{{$salary->status == 1 ? "success" : "danger"}}">{{$salary->status == 1 ? "Active" : "Inactive"}}</span></td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="{{route('salaries.show',$salary->id)}}"  ><i class="fa fa-eye color-default"></i>{{ __('View') }}</a></li>
                                                <li><a href="{{route('salaries.edit',$salary->id)}}"  ><i class="fa fa-edit color-success"></i>{{ __('Edit') }}</a></li>
                                                <li><a href="#" data-toggle="modal" data-target="#salaryDeleteModal{{ $salary->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                            </ul>
                                        </div>
                                        @include('salaries.delete')
                                </td>
                                  </tr>
                                  @empty
                                  <tr>
                                    <td colspan="10">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Salaries Found ....') }}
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
                                    @if (isset($salaries))
                                        {{ $salaries->links() }} 
                                    @endif 
                                </ul>
                            </nav>    

                            <!-- /.col-md-12 -->
                        </div>
                    </div>
                </div>

            </div>
            <!-- /.row -->

        </div>
        <!-- /.container-fluid -->
    </section>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="salariesImportModal" tabindex="-1" role="dialog" aria-labelledby="salariesImportLabel" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="salariesImportLabel"><i class="fa fa-upload"></i>{{ __('Import Salaries') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form action="{{ route('salaries.import') }}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                <div class="modal-body">
                    <div class="form-group">
                        <label for="file">{{ __('Upload Salaries Excel File') }}</label>
                        @include('includes.import-template-link', ['template' => 'Salaries Import File.xlsx', 'url' => route('salaries.import_template')])
                        <div class="text-muted" style="font-size:13px; margin-bottom:10px;">
                            The template lists every employee without a salary and has a column for each allowance and deduction. See its "Instructions" sheet. Employees who already have a salary are updated, not duplicated.
                        </div>
                        <input type="file" class="form-control" name="file" accept=".xlsx,.xls" required>
                        @error('file') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn btn-success btn-wide btn-rounded"><i class="fa fa-upload"></i>{{ __('Import') }}</button>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>


</div>

