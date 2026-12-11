<div>
   
  @if (Auth::user()->employee)
  <style>
      .bg-black-300 {
      background-color: {{Auth::user()->employee->company->color}};
      }
  </style>
@elseif(Auth::user()->company)
  <style>
      .bg-black-300 {
      background-color: {{Auth::user()->company->color}};
      }
  </style>
@elseif(Auth::user()->transporter)
  <style>
      .bg-black-300 {
      background-color: {{Auth::user()->transporter->company->color}};
      }
  </style>
@elseif(Auth::user()->customer)
  <style>
      .bg-black-300 {
      background-color: {{Auth::user()->customer->company->color}};
      }
  </style>
@elseif(Auth::user()->agent)
  <style>
      .bg-black-300 {
      background-color: {{Auth::user()->agent->company->color}};
      }
  </style>
@endif

<div class="left-sidebar fixed-sidebar bg-black-300 box-shadow tour-three">
  <div class="sidebar-content">
      <div class="user-info closed">
          @if (Auth::user())
          <img src="{{asset('images/uploads/'.Auth::user()->profile)}}" alt="{{Auth::user()->name}} {{Auth::user()->surname}}" class="img-circle profile-img" style="width: 90px; height:90px">
          @endif
          <h6 class="title">{{Auth::user() ? Auth::user()->name  : ""}} {{Auth::user() ? Auth::user()->surname : ""}}</h6>
          <small class="info">{{Auth::user()->employee ? Auth::user()->employee->post : ""}}</small>
      </div>
      <!-- /.user-info -->

      <div class="sidebar-nav">
          <ul class="side-nav color-gray">
              <li class="nav-header">
                  <span class="">{{ __('Main Category') }}</span>
              </li>
              <li class="{{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
                  <a  href="{{route('dashboard.index')}}"><i class="fas fa-tachometer-alt"></i> <span>{{ __('Dashboard') }}</span> </a>
              </li>
         
              @php
              $departments = Auth::user()->employee->departments;
              foreach($departments as $department){
                  $department_names[] = $department->name;
              }
              $roles = Auth::user()->roles;
              foreach($roles as $role){
                  $role_names[] = $role->name;
              }
              @endphp
              @if (in_array('Admin', $role_names) || in_array('Super Admin', $role_names))
                  @if (Auth::user()->is_admin())
                  <li class="has-children {{ request()->routeIs('companies.index') ? 'active' : '' }}">
                      <a href="#"><i class="fas fa-building"></i> <span>{{ __('Companies') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                      <ul class="child-nav {{ request()->routeIs('companies.index') ? 'show' : '' }}">
                          <li><a href="{{route('companies.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Companies') }}</span></a></li>
                      </ul>
                  </li>
                  @endif
      
              @endif

              <li class="{{ request()->routeIs('reminders.index') ? 'active' : '' }}"><a href="{{route('reminders.index')}}" ><i class="fa fa-bell"></i><span>{{ __('Reminders') }}</span></a></li>

              @php
                  $departments = Auth::user()->employee->departments;
                  foreach($departments as $department){
                      $department_names[] = $department->name;
                  }
                  $roles = Auth::user()->roles;
                  foreach($roles as $role){
                      $role_names[] = $role->name;
                  }
                  $ranks = Auth::user()->employee->ranks;
                      foreach($ranks as $rank){
                          $rank_names[] = $rank->name;
                      }
              @endphp
              {{-- @if (in_array('Human Resources', $department_names) || in_array('Transport & Logistics', $department_names) || in_array('Super Admin', $role_names)) --}}
              <li class="nav-header">
                  <span class="">{{ __('Human Resource') }}</span>
              </li>
              {{-- @endif --}}
              @if (in_array('Human Resources', $department_names) || in_array('Super Admin', $role_names))
              @if ((in_array('Admin', $role_names) && in_array('Human Resources', $department_names)) || in_array('Super Admin', $role_names))
              <li class="has-children">
                  <a href="#"><i class="fas fa-cog"></i> <span>{{ __('Master') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav"> 
                      <li class="{{ request()->routeIs('branches.index') ? 'active' : '' }}">
                          <a href="{{route('branches.index')}}"><i class="fas fa-list"></i> <span>{{ __('Branches') }}</span> </a>
                      </li>
                      <li class="{{ request()->routeIs('departments.index') ? 'active' : '' }}">
                          <a href="{{route('departments.index')}}"><i class="fas fa-list"></i> <span>{{ __('Departments') }}</span> </a>
                      </li>
                      <li>
                      <li class="{{ request()->routeIs('job_titles.index') ? 'active' : '' }}">
                          <a href="{{route('job_titles.index')}}"><i class="fas fa-list"></i> <span>{{ __('Job Titles') }}</span> </a>
                      </li>
                      <li class="{{ request()->routeIs('leave_types.index') ? 'active' : '' }}">
                          <a href="{{route('leave_types.index')}}"><i class="fas fa-list"></i> <span>{{ __('Leave Types') }}</span> </a>
                      </li>
                     
                  </ul>
              </li>
              @endif
              <li class="has-children {{ request()->routeIs('employees.*') ? 'active' : '' }}">
                  <a href="#"><i class="fas fa-users"></i> <span>{{ __('Employees') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('employees.create')}}" ><i class="fas fa-plus "></i> <span>{{ __('Create Employee') }}</span></a></li>
                      <li><a href="{{route('employees.index')}}"><i class="fas fa-list "></i> <span>{{ __('Manage Employees') }}</span></a></li>
                      <li><a href="{{route('employees.archived')}}" ><i class="fas fa-archive "></i> <span>{{ __('Archived Employees') }}</span></a></li>
                      <li><a href="{{route('employees.deleted')}}" ><i class="fas fa-trash "></i> <span>{{ __('Deleted Employees') }}</span></a></li>
                   
                  </ul>
              </li>
              <li class="{{ request()->routeIs('department_heads.index') ? 'active' : '' }}">
                  <a href="{{route('department_heads.index')}}"><i class="fas fa-user-plus"></i> <span>{{ __('Department Heads') }}</span> </a>
              </li>
              @if ((in_array('Transport & Logistics', $department_names) && in_array('Admin', $role_names)) || in_array('Human Resources', $department_names) || in_array('Super Admin', $role_names))
              <li class="has-children {{ request()->routeIs('drivers.*') ? 'active' : '' }}">
                  <a href="#"><i class="fas fa-users"></i> <span>{{ __('Drivers') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('drivers.create')}}" ><i class="fas fa-plus "></i> <span>{{ __('Create Driver') }}</span></a></li>
                      <li><a href="{{route('drivers.index')}}"><i class="fas fa-list "></i> <span>{{ __('Manage Drivers') }}</span></a></li>
                      <li><a href="{{route('drivers.archived')}}" ><i class="fas fa-archive "></i> <span>{{ __('Archived Employees') }}</span></a></li>
                      {{-- <li><a href="{{route('drivers.deleted')}}" ><i class="fas fa-trash "></i> <span>Deleted Drivers</span></a></li> --}}
                  </ul>
              </li>
              @endif
              @endif
              @php
              $leavesPendingCount = App\Models\Leave::where('status','pending')
              ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
              ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
              // ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
              $leavesApprovedCount = App\Models\Leave::where('status','approved')
              ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
              ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
              $leavesRejectedCount = App\Models\Leave::where('status','rejected')
              ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
              ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
              $leavesDeletedCount = App\Models\Leave::onlyTrashed()
              ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
              $department = App\Models\Department::where('name','Human Resources')->first();
                      if (isset($department)) {
                          $department_head = App\Models\DepartmentHead::where('department_id',$department->id)->where('employee_id',Auth::user()->employee->id)->first();
                      }
              @endphp
              <li class="has-children {{ request()->routeIs('leaves.*') ? 'active' : '' }}">
                  <a href="#"><i class="fas fa-calendar"></i> <span>{{ __('Leave Management') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('leaves.index')}}"><i class="fas fa-arrow-right "></i> <span>{{ __('My Applications') }}</span></a></li>

                      @if (isset($department_head) || (in_array('Management', $rank_names) && in_array('Human Resources', $department_names)) || in_array('Super Admin', $role_names))
                      <li><a href="{{route('leaves.pending')}}"><i class="fas fa-clock-o "></i> <span>{{ __('Pending Applications') }}</span>
                          @if ($leavesPendingCount>0)
                          <span class="label label-success ml-5">{{$leavesPendingCount}}</span>
                          @endif
                      </a></li>
                      <li><a href="{{route('leaves.approved')}}"><i class="fas fa-check "></i> <span>{{ __('Approved Applications') }}</span>
                          @if ($leavesApprovedCount>0)
                          <span class="label label-success ml-5">{{$leavesApprovedCount}}</span>
                          @endif
                      </a></li>
                      <li><a href="{{route('leaves.rejected')}}"><i class="fas fa-ban "></i> <span>{{ __('Rejected Applications') }}</span>
                          @if ($leavesRejectedCount>0)
                          <span class="label label-success ml-5">{{$leavesRejectedCount}}</span>
                          @endif
                      </a></li>
                      @endif
                  </ul>
              </li>

              <li class="{{ request()->routeIs('notices.index') ? 'active' : '' }}">
                  <a href="{{route('notices.index')}}"><i class="fas fa-bullhorn"></i> <span>{{ __('Notice') }}</span> </a>
              </li>
              <li class="{{ request()->routeIs('emails.index') ? 'active' : '' }}">
                  <a href="{{route('emails.index')}}"><i class="fas fa-envelope"></i> <span>{{ __('E-Mail') }}</span> </a>
              </li> 
     
             
              <li class="nav-header">
                  <span class="">{{ __('Salaries & Payroll') }}</span>
              </li>

               @if ((in_array('Admin', $role_names) && in_array('Human Resources', $department_names)) || in_array('Super Admin', $role_names))
            
              <li class="has-children">
                  <a href="#"><i class="fas fa-cog"></i> <span>{{ __('Master') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li class="{{ request()->routeIs('loan_types.index') ? 'active' : '' }}"><a href="{{route('loan_types.index')}}"><i class="fas fa-list"></i> <span>{{ __('Loan Type') }}</span></a></li>
                      <li class="{{ request()->routeIs('salary_items.index') ? 'active' : '' }}"><a href="{{route('salary_items.index')}}"><i class="fas fa-list"></i> <span>{{ __('Salary Items') }}</span></a></li>
                  </ul>
              </li>
             @endif
              @php
              $loansPendingCount = App\Models\Loan::where('authorization','pending')
              ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
              ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
              $loansApprovedCount = App\Models\Loan::where('authorization','approved')
              ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
              ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
              $loansRejectedCount = App\Models\Loan::where('authorization','rejected')
              ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
              ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
              $loansDeletedCount = App\Models\Loan::onlyTrashed()
              ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();

              $department = App\Models\Department::where('name','Finance')->first();
                      if (isset($department)) {
                          $department_head = App\Models\DepartmentHead::where('department_id',$department->id)->where('employee_id',Auth::user()->employee->id)->first();
                      }
              @endphp
              <li class="has-children {{ request()->routeIs('loans.*') ? 'active' : '' }}" >
                  <a href="#"><i class="fas fa-credit-card"></i> <span>{{ __('Loans') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('loans.myloans')}}"><i class="fas fa-list "></i> <span>{{ __('My Applications') }}</span></a></li>
                      @if (isset($department_head) || (in_array('Management', $rank_names) && in_array('Human Resources', $department_names)) || (in_array('Management', $rank_names) && in_array('Finance', $department_names)) || in_array('Super Admin', $role_names))
                      <li><a href="{{route('loans.index')}}"><i class="fas fa-list "></i> <span>{{ __('All Loans') }}</span></a></li>
                      <li><a href="{{route('loans.pending')}}"><i class="fas fa-clock-o "></i> <span>{{ __('Pending Applications') }}</span>
                          @if ($loansPendingCount>0)
                          <span class="label label-success ml-5">{{$loansPendingCount}}</span>
                          @endif
                      </a></li>
                      <li><a href="{{route('loans.approved')}}"><i class="fas fa-check "></i> <span>{{ __('Approved Applications') }}</span>
                          @if ($loansApprovedCount>0)
                          <span class="label label-success ml-5">{{$loansApprovedCount}}</span>
                          @endif
                      </a></li>
                      <li><a href="{{route('loans.rejected')}}"><i class="fas fa-ban "></i> <span>{{ __('Rejected Applications') }}</span>
                          @if ($loansRejectedCount>0)
                          <span class="label label-success ml-5">{{$loansRejectedCount}}</span>
                          @endif
                      </a></li>
                      @endif
                  </ul>
              </li>
               @if ((in_array('Admin', $role_names) && in_array('Human Resources', $department_names)) || in_array('Super Admin', $role_names))
              <li class="has-children {{ request()->routeIs('salaries.*') ? 'active' : '' }}" >
                  <a href="#"><i class="fas fa-money"></i> <span>{{ __('Salaries') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('salaries.create')}}" ><i class="fas fa-plus "></i> <span>{{ __('Create Salary') }}</span></a></li>
                      <li><a href="{{route('salaries.index')}}"><i class="fas fa-list "></i> <span>{{ __('Manage Salaries') }}</span></a></li>
                  </ul>
              </li>
              <li class="has-children {{ request()->routeIs('payrolls.*') ? 'active' : '' }}" >
                  <a href="#"><i class="fas fa-donate"></i> <span>{{ __('Payroll') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('payrolls.index')}}"><i class="fas fa-list "></i> <span>{{ __('Manage Payrolls') }}</span></a></li>
                  </ul>
              </li>
            
              @endif
      

              @php
              $departments = Auth::user()->employee->departments;
              foreach($departments as $department){
                  $department_names[] = $department->name;
              }
              $roles = Auth::user()->roles;
              foreach($roles as $role){
                  $role_names[] = $role->name;
              }
              $ranks = Auth::user()->employee->ranks;
              foreach($ranks as $rank){
                  $rank_names[] = $rank->name;
              }
              @endphp

                @if (in_array('Finance', $department_names) || in_array('Super Admin', $role_names))
              <li class="nav-header">
                  <span class="">{{ __('Sales & Payments') }}</span>
              </li>
              @if ((in_array('Admin', $role_names) && in_array('Finance', $department_names)) && (in_array('Admin', $role_names) && in_array('Human Resources', $department_names)) || in_array('Super Admin', $role_names))
              <li class="has-children">
                  <a href="#"><i class="fas fa-cog"></i> <span>{{ __('Master') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav"> 
                      <li class="{{ request()->routeIs('currencies.index') ? 'active' : '' }}"><a href="{{route('currencies.index')}}"><i class="far fa-money-bill-alt"></i> <span>{{ __('Currencies') }}</span> </a></li> 
                     
                  </ul>
              </li>
              @endif

              <li class="has-children {{ request()->routeIs('quotations.*') ? 'active' : '' }}" >
                  <a href="#"><i class="fas fa-file-invoice"></i> <span>{{ __('Quotations') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('quotations.create')}}" ><i class="fas fa-plus "></i> <span>{{ __('Create Quotation') }}</span></a></li>
                      <li><a href="{{route('quotations.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Quotations') }}</span></a></li>
                  </ul>
              </li>
              @php
              $invoicesPendingCount = App\Models\Invoice::where('authorization','pending')
              ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
              ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
              // ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
              $invoicesApprovedCount = App\Models\Invoice::where('authorization','approved')
              ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
              ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
              $invoicesRejectedCount = App\Models\Invoice::where('authorization','rejected')
              ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
              ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
              $invoicesDeletedCount = App\Models\Invoice::onlyTrashed()
              ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
              $credit_notesPendingCount = App\Models\CreditNote::where('authorization','pending')
              ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
              ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
              // ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
              $credit_notesApprovedCount = App\Models\CreditNote::where('authorization','approved')
              ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
              ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
              $credit_notesRejectedCount = App\Models\CreditNote::where('authorization','rejected')
              ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
              ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
              $credit_notesDeletedCount = App\Models\CreditNote::onlyTrashed()
              ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
              $department = App\Models\Department::where('name','Finance')->first();
                      if (isset($department)) {
                          $department_head = App\Models\DepartmentHead::where('department_id',$department->id)->where('employee_id',Auth::user()->employee->id)->first();
                      }
              @endphp
              <li class="has-children {{ request()->routeIs('invoices.*') ? 'active' : '' }}" >
                  <a href="#"><i class="fas fa-file-invoice-dollar"></i> <span>{{ __('Invoices') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('invoices.create')}}" ><i class="fas fa-plus "></i> <span>{{ __('Create Invoice') }}</span></a></li>
                      <li><a href="{{route('invoices.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Invoices') }}</span></a></li>
                      @if (isset($department_head)  || (in_array('Management', $rank_names) && in_array('Finance', $department_names)) || in_array('Super Admin', $role_names))
                      <li><a href="{{route('invoices.pending')}}" ><i class="fas fa-clock-o "></i> <span>{{ __('Pending Invoices') }}</span>
                          @if ($invoicesPendingCount>0)
                          <span class="label label-success ml-5">{{$invoicesPendingCount}}</span>
                          @endif
                      </a></li>
                      <li><a href="{{route('invoices.approved')}}" ><i class="fas fa-check "></i> <span>{{ __('Approved Invoices') }}</span>
                          @if ($invoicesApprovedCount>0)
                          <span class="label label-success ml-5">{{$invoicesApprovedCount}}</span>
                          @endif
                      </a></li>
                      <li><a href="{{route('invoices.rejected')}}" ><i class="fas fa-ban "></i> <span>{{ __('Rejected Invoices') }}</span>
                          @if ($invoicesRejectedCount>0)
                          <span class="label label-success ml-5">{{$invoicesRejectedCount}}</span>
                          @endif
                      </a></li>
                      <li><a href="{{route('invoices.deleted')}}" ><i class="fas fa-trash "></i> <span>{{ __('Deleted Invoices') }}</span>
                          @if ($invoicesDeletedCount>0)
                          <span class="label label-success ml-5">{{$invoicesDeletedCount}}</span>
                          @endif
                      </a></li>
                      @endif
                  </ul>
              </li>

              {{-- <li class="has-children">
                  <a href="#"><i class="fas fa-hand-holding-usd"></i> <span>Sales</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('sales.create')}}" ><i class="fas fa-plus "></i> <span>Create Sale</span></a></li>
                      <li><a href="{{route('sales.index')}}" ><i class="fas fa-list "></i> <span>Manage Sales</span></a></li>
                  </ul>
              </li> --}}
              {{-- <li class="has-children">
                  <a href="#"><i class="fas fa-file-invoice-dollar"></i> <span>Recurring Invoices</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="#" ><i class="fas fa-list "></i> <span>Manage Invoices</span></a></li>
                  </ul>
              </li> --}}
              <li class="has-children {{ request()->routeIs('customer_statements.index') ? 'active' : '' }}" >
                  <a href="#"><i class="fas fa-file-invoice-dollar"></i> <span>{{ __('Customer Statements') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{ route('customer_statements.index') }}" ><i class="fas fa-list "></i> <span>{{ __('Manage Statements') }}</span></a></li>
                  </ul>
              </li>
              <li class="has-children {{ request()->routeIs('credit_notes.*') ? 'active' : '' }}" >
                  <a href="#"><i class="fas fa-file-invoice-dollar"></i> <span>{{ __('Credit Notes') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('credit_notes.create')}}" ><i class="fas fa-plus "></i> <span>{{ __('Create') }}</span></a></li>
                      <li><a href="{{route('credit_notes.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage C Notes') }}</span></a></li>
                      @if (isset($department_head)  || (in_array('Management', $rank_names) && in_array('Finance', $department_names)) || in_array('Super Admin', $role_names))
                      <li><a href="{{route('credit_notes.pending')}}" ><i class="fas fa-clock-o "></i> <span>{{ __('Pending C Notes') }}</span>
                          @if ($credit_notesPendingCount>0)
                          <span class="label label-success ml-5">{{$credit_notesPendingCount}}</span>
                          @endif 
                      </a></li>
                      <li><a href="{{route('credit_notes.approved')}}" ><i class="fas fa-check "></i> <span>{{ __('Approved C Notes') }}</span>
                          @if ($credit_notesApprovedCount>0)
                          <span class="label label-success ml-5">{{$credit_notesApprovedCount}}</span>
                          @endif
                      </a></li>
                      <li><a href="{{route('credit_notes.rejected')}}" ><i class="fas fa-ban "></i> <span>{{ __('Rejected C Notes') }}</span>
                          @if ($credit_notesRejectedCount>0)
                          <span class="label label-success ml-5">{{$credit_notesRejectedCount}}</span>
                          @endif
                      </a></li>
                      <li><a href="{{route('credit_notes.rejected')}}" ><i class="fas fa-trash "></i> <span>{{ __('Deleted C Notes') }}</span>
                          @if ($credit_notesDeletedCount>0)
                          <span class="label label-success ml-5">{{$credit_notesDeletedCount}}</span>
                          @endif
                      </a></li>
                      @endif
                  </ul>
              </li>
              <li class="has-children {{ request()->routeIs('payments.index') ? 'active' : '' }}" >
                  <a href="#"><i class="fas fa-credit-card"></i> <span>{{ __('Payments') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('payments.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Payments') }}</span></a></li>
                      <li class="{{ request()->routeIs('receipts.index') ? 'active' : '' }}"><a href="{{route('receipts.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Receipts') }}</span></a></li>
                  </ul>
              </li>
              <li class="has-children {{ request()->routeIs('product_services.all',['category' => 'invoices']) ? 'active' : '' }}" >
                  <a href="#"><i class="fas fa-boxes"></i> <span>{{ __('Products & Services') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('product_services.all',['category' => 'invoices'])}}" ><i class="fas fa-list "></i> <span>{{ __('Manage P & S') }}</span></a></li>
                  </ul>
              </li>
              <li class="{{ request()->routeIs('customers.index') ? 'active' : '' }}"><a href="{{route('customers.index')}}" ><i class="fas fa-user-friends"></i> <span>{{ __('Customers') }}</span></a></li>
             

              <li class="nav-header">
                  <span class="">{{ __('Purchases') }}</span>
              </li>
              @php
              $billsPendingCount = App\Models\Bill::where('authorization','pending')
              ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
              ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
              // ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
              $billsApprovedCount = App\Models\Bill::where('authorization','approved')
              ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
              ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
              $billsRejectedCount = App\Models\Bill::where('authorization','rejected')
              ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
              ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
              $billsDeletedCount = App\Models\Bill::onlyTrashed()
              ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
              $department = App\Models\Department::where('name','Finance')->first();
                      if (isset($department)) {
                          $department_head = App\Models\DepartmentHead::where('department_id',$department->id)->where('employee_id',Auth::user()->employee->id)->first();
                      }
              @endphp
              <li class="has-children {{ request()->routeIs('bills.index') ? 'active' : '' }}" >
                  <a href="#"><i class="fas fa-th-list"></i> <span>{{ __('Bills') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('bills.create')}}" ><i class="fas fa-plus "></i> <span>{{ __('Create Bill') }}</span></a></li>
                      <li><a href="{{route('bills.index')}}"><i class="fas fa-list "></i> <span>{{ __('Manage Bills') }}</span></a></li>
                      @if (isset($department_head)  || (in_array('Management', $rank_names) && in_array('Finance', $department_names)) || in_array('Super Admin', $role_names))
                      <li><a href="{{route('bills.pending')}}" ><i class="fas fa-clock-o "></i> <span>{{ __('Pending Bills') }}</span>
                          @if ($billsPendingCount>0)
                          <span class="label label-success ml-5">{{$billsPendingCount}}</span>
                          @endif
                      </a></li>
                      <li><a href="{{route('bills.approved')}}" ><i class="fas fa-check "></i> <span>{{ __('Approved Bills') }}</span>
                          @if ($billsApprovedCount>0)
                          <span class="label label-success ml-5">{{$billsApprovedCount}}</span>
                          @endif
                      </a></li>
                      <li><a href="{{route('bills.rejected')}}" ><i class="fas fa-ban "></i> <span>{{ __('Rejected Bills') }}</span>
                          @if ($billsRejectedCount>0)
                          <span class="label label-success ml-5">{{$billsRejectedCount}}</span>
                          @endif
                      </a></li>
                      @endif
                  </ul>
              </li>
              @endif
           
              @php
              $requisitionsPendingCount = App\Models\Requisition::where('authorization','pending')
              ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
              ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
              // ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
              $requisitionsApprovedCount = App\Models\Requisition::where('authorization','approved')
              ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
              ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
              $requisitionsRejectedCount = App\Models\Requisition::where('authorization','rejected')
              ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
              ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
              $requisitionsDeletedCount = App\Models\Requisition::onlyTrashed()
              ->whereDate('deleted_at', \Carbon\Carbon::today())->count();
              // $department = App\Models\Department::where('name','Finance')->first();
              //         if (isset($department)) {
              //             $department_head = App\Models\DepartmentHead::where('department_id',$department->id)->where('employee_id',Auth::user()->employee->id)->first();
              //         }
              @endphp
              <li class="has-children {{ request()->routeIs('requisitions.index') ? 'active' : '' }}" >
                  <a href="#"><i class="fas fa-hand-holding-usd"></i> <span>{{ __('Requisitions') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('requisitions.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Requisitions') }}</span></a></li>
                      <li><a href="{{route('requisitions.pending')}}"><i class="fas fa-clock-o "></i> <span>{{ __('Pending Requisitions') }}</span>
                          @if ($requisitionsPendingCount>0)
                          <span class="label label-success ml-5">{{$requisitionsPendingCount}}</span>
                          @endif
                      </a></li>
                      <li><a href="{{route('requisitions.approved')}}"><i class="fas fa-check "></i> <span>{{ __('Approved Requisitions') }}</span>
                          @if ($requisitionsApprovedCount>0)
                          <span class="label label-success ml-5">{{$requisitionsApprovedCount}}</span>
                          @endif
                      </a></li>
                      <li><a href="{{route('requisitions.rejected')}}"><i class="fas fa-ban "></i> <span>{{ __('Rejected Requisitions') }}</span>
                          @if ($requisitionsRejectedCount>0)
                          <span class="label label-success ml-5">{{$requisitionsRejectedCount}}</span>
                          @endif
                      </a></li>
                      @if (in_array('Super Admin', $role_names))
                      <li><a href="{{route('requisitions.deleted')}}"><i class="fas fa-trash "></i> <span>{{ __('Deleted Requisitions') }}</span>
                          @if ($requisitionsDeletedCount>0)
                          <span class="label label-danger ml-5">{{$requisitionsDeletedCount}}</span>
                          @endif
                      </a></li>
                      @endif
                  </ul>
              </li>
              <li class="has-children {{ request()->routeIs('product_services.all',['category' => 'bills']) ? 'active' : '' }}" >
                  <a href="#"><i class="fas fa-boxes"></i> <span>{{ __('Products & Services') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('product_services.all',['category' => 'bills'])}}" ><i class="fas fa-list "></i> <span>{{ __('Manage P & S') }}</span></a></li>
                  </ul>
              </li>
              <li class="{{ request()->routeIs('vendors.index') ? 'active' : '' }}"><a href="{{route('vendors.index')}}"><i class="fas fa-user-friends"></i> <span>{{ __('Vendors') }}</span></a></li>

              @if (in_array('Finance', $department_names) || in_array('Super Admin', $role_names))
              <li class="nav-header">
                  <span class="">{{ __('Accounting') }}</span>
              </li>
              <li class="{{ request()->routeIs('cashflows.index') ? 'active' : '' }}"><a href="{{route('cashflows.index')}}"><i class="fas fa-money-check"></i> <span>{{ __('Transactions') }}</span></a></li>
              <li class="has-children {{ request()->routeIs('accounts.index') ? 'active' : '' }}" >
                  <a href="#"><i class="fas fa-balance-scale"></i> <span>{{ __('Charts of Accounts') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      {{-- <li><a href="{{route('account_types.index')}}" ><i class="fas fa-list "></i> <span>Account Types</span></a></li> --}}
                      <li><a href="{{route('accounts.index')}}"><i class="fas fa-list "></i> <span> {{ __('Manage Accounts') }}</span></a></li>
                  </ul>
              </li>
              <li  class="{{ request()->routeIs('bank_accounts.index') ? 'active' : '' }}" ><a href="{{route('bank_accounts.index')}}"><i class="fas fa-bank"></i> <span>{{ __('Bank Accounts') }}</span></a></li>
              <li  class="{{ request()->routeIs('bank-reconciliations.*') ? 'active' : '' }}" ><a href="{{route('bank-reconciliations.index')}}"><i class="fas fa-check-double"></i> <span>{{ __('Bank Reconciliation') }}</span></a></li>

              @endif



              @php
              $departments = Auth::user()->employee->departments;
              foreach($departments as $department){
                  $department_names[] = $department->name;
              }
              $roles = Auth::user()->roles;
              foreach($roles as $role){
                  $role_names[] = $role->name;
              }
              $ranks = Auth::user()->employee->ranks;
              foreach($ranks as $rank){
                  $rank_names[] = $rank->name;
              }
              $hseq_department = App\Models\Department::where('name','HSEQ')->first();
              @endphp

                @if (in_array('HSEQ', $department_names) || in_array('Super Admin', $role_names))
              
              <li class="nav-header">
                  <span class="">{{ __('HSEQ') }}</span>
              </li>
              @if ((in_array('Admin', $role_names) && in_array('HSEQ', $department_names)) || in_array('Super Admin', $role_names))
              <li class="has-children">
                  <a href="#"><i class="fas fa-cog"></i> <span>{{ __('Master') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav"> 
                      <li  class="{{ request()->routeIs('loss_categories.index') ? 'active' : '' }}">
                          <a href="{{route('loss_categories.index')}}"><i class="fas fa-list"></i> <span>{{ __('Cause Categories') }}</span> </a>
                      </li>
                      <li  class="{{ request()->routeIs('loss_groups.index') ? 'active' : '' }}">
                          <a href="{{route('loss_groups.index')}}"><i class="fas fa-list"></i> <span>{{ __('Cause Groups') }}</span> </a>
                      </li>
                      <li>
                      <li  class="{{ request()->routeIs('losses.index') ? 'active' : '' }}">
                          <a href="{{route('losses.index')}}"><i class="fas fa-list"></i> <span>{{ __('Loss Causes') }}</span> </a>
                      </li>
                      
                     
                  </ul>
              </li>
              @endif
              <li class="has-children {{ request()->routeIs('incidents.*') ? 'active' : '' }}"  >
                  <a href="#"><i class="fas fa-exclamation-triangle"></i> <span>{{ __('Incidents') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('incidents.create')}}" ><i class="fas fa-plus "></i> <span>{{ __('Create Incidents') }}</span></a></li>
                      <li><a href="{{route('incidents.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Incidents') }}</span></a></li>
                  </ul>
              </li>
              <li class="has-children {{ request()->routeIs('*.age') ? 'active' : '' }}" >
                  <a href="#"><i class="fas fa-hourglass"></i> <span>{{ __('Age Pyramid') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('customers.age')}}" ><i class="fas fa-list "></i> <span>{{ __('Customers') }}</span></a></li>
                      <li><a href="{{route('drivers.age')}}" ><i class="fas fa-list "></i> <span>{{ __('Drivers') }}</span></a></li>
                      <li><a href="{{route('employees.age')}}" ><i class="fas fa-list "></i> <span>{{ __('Employees') }}</span></a></li>
                      <li><a href="{{route('horses.age')}}" ><i class="fas fa-list "></i> <span>{{ __('Horses') }}</span></a></li>
                      <li><a href="{{route('trailers.age')}}" ><i class="fas fa-list "></i> <span>{{ __('Trailers') }}</span></a></li>
                      <li><a href="{{route('vehicles.age')}}" ><i class="fas fa-list "></i> <span>{{ __('Vehicles') }}</span></a></li>
                      <li><a href="{{route('vendors.age')}}" ><i class="fas fa-list "></i> <span>{{ __('Vendors') }}</span></a></li>
                  </ul>
              </li>
              <li class="has-children {{ request()->routeIs('compliances.index') ? 'active' : '' }}" >
                  <a href="#"><i class="fas fa-check"></i> <span>{{ __('Compliance') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('compliances.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Driver - Route Compliance') }}</span></a></li>
                  </ul>
              </li>
              <li class="has-children ">
                  <a href="#"><i class="fas fa-school"></i> <span>{{ __('Training Workshops') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li class="{{ request()->routeIs('training_items.index') ? 'active' : '' }}"><a href="{{route('training_items.index')}}" ><i class="fas fa-list "></i> <span>{{ __('What to train?') }}</span></a></li>
                      <li class="{{ request()->routeIs('training_departments.index') ? 'active' : '' }}"><a href="{{route('training_departments.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Who to train?') }}</span></a></li>
                      <li class="{{ request()->routeIs('training_requirements.index') ? 'active' : '' }}"><a href="{{route('training_requirements.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Who needs training?') }}</span></a></li>
                      <li class="{{ request()->routeIs('training_plans.index') ? 'active' : '' }}"><a href="{{route('training_plans.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Training Plan') }}</span></a></li>
                      <li class="{{ request()->routeIs('trainings.index') ? 'active' : '' }}"><a href="{{route('trainings.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Training Program') }}</span></a></li>
                  </ul>
              </li>
              @if (isset($hseq_department))
              <li class="has-children {{ request()->routeIs('documents.all',['id' => $hseq_department->id, 'category' => 'department']) ? 'active' : '' }}">
                  <a href="#"><i class="fas fa-file"></i> <span>{{ __('Documents') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                     
                          <li><a href="{{route('documents.all',['id' => $hseq_department->id, 'category' => 'department'])}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Documents') }}</span></a></li> 
                     
                  </ul>
              </li>
              @endif

              @endif

                @if (in_array('Security', $department_names) || in_array('Super Admin', $role_names))
              
              <li class="nav-header">
                  <span class="">{{ __('General Access') }}</span>
              </li>
              @php
              $gate_passesPendingCount = App\Models\GatePass::where('authorization','pending')
              ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
              ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
              // ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
              $gate_passesApprovedCount = App\Models\GatePass::where('authorization','approved')
              ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
              ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
              $gate_passesRejectedCount = App\Models\GatePass::where('authorization','rejected')
              ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
              ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
              $tl_department = App\Models\Department::where('name','Transport & Logistics')->first();
                      if (isset($tl_department)) {
                          $tl_department_head = App\Models\DepartmentHead::where('department_id',$tl_department->id)->where('employee_id',Auth::user()->employee->id)->first();
                      }
              $ws_department = App\Models\Department::where('name','Transport & Logistics')->first();
                      if (isset($ws_department)) {
                          $ws_department_head = App\Models\DepartmentHead::where('department_id',$ws_department->id)->where('employee_id',Auth::user()->employee->id)->first();
                      }
              @endphp
              <li class="has-children {{ request()->routeIs('gate_passes.*') ? 'active' : '' }}">
                  <a href="#"><i class="fas fa-door-open"></i> <span>{{ __('Gatepass') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('gate_passes.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Gatepasses') }}</span></a></li>
                   
                      <li><a href="{{route('gate_passes.pending',['department'=>'security'])}}" ><i class="fas fa-clock-o "></i> <span>{{ __('Pending Gatepasses') }}</span>
                          @if ($gate_passesPendingCount>0)
                          <span class="label label-success ml-5">{{$gate_passesPendingCount}}</span>
                          @endif
                      </a></li>
                      <li><a href="{{route('gate_passes.approved',['department'=>'security'])}}" ><i class="fas fa-check "></i> <span>{{ __('Approved Gatepasses') }}</span>
                          @if ($gate_passesApprovedCount>0)
                          <span class="label label-success ml-5">{{$gate_passesApprovedCount}}</span>
                          @endif
                      </a></li>
                      <li><a href="{{route('gate_passes.rejected',['department'=>'security'])}}" ><i class="fas fa-ban "></i> <span>{{ __('Rejected Gatepasses') }}</span>
                          @if ($gate_passesRejectedCount>0)
                          <span class="label label-success ml-5">{{$gate_passesRejectedCount}}</span>
                          @endif
                      </a></li>
                    
                  </ul>
              </li>
              <li class="has-children {{ request()->routeIs('groups.index') ? 'active' : '' }}" >
                  <a href="#"><i class="fas fa-users"></i> <span>{{ __('Groups') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('groups.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Groups') }}</span></a></li>
                  </ul>
              </li>
              <li class="has-children {{ request()->routeIs('visitors.index') ? 'active' : '' }}">
                  <a href="#"><i class="fas fa-user-friends"></i> <span>{{ __('Visitors') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('visitors.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Visitors') }}</span></a></li>
                  </ul>
              </li>

              @endif

              @if (in_array('Super Admin', $role_names)  || (in_array('Finance', $department_names)))
              <li class="nav-header">
                  <span class="">{{ __('Asset Management') }}</span>
              </li>
              <li class="has-children">
                  <a href="#"><i class="fas fa-cog"></i> <span>{{ __('Master') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('categories.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Categories') }}</span></a></li>
                      <li><a href="{{route('attributes.index')}}"><i class="fas fa-list "></i> <span>{{ __('Manage Attributes') }}</span></a></li>
                      <li><a href="{{route('brands.index')}}"><i class="fas fa-list "></i> <span>{{ __('Manage Brands') }}</span></a></li>
                  </ul>
              </li>
              <li class="has-children {{ request()->routeIs('products.*') ? 'active' : '' }}">
                  <a href="#"><i class="fas fa-boxes"></i> <span>{{ __('Products') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">

                      <li><a href="{{route('products.create')}}" ><i class="fas fa-plus "></i> <span>{{ __('Create Product') }}</span></a></li>
                      <li><a href="{{route('products.index')}}"><i class="fas fa-list "></i> <span>{{ __('Manage Products') }}</span></a></li>
                  </ul>
              </li>
              <li class="has-children {{ request()->routeIs('purchases.index') ? 'active' : '' }}" >
                  @php
                      $purchasesPendingCount = App\Models\Purchase::where('authorization','pending')
                      ->where('department','asset')
                      ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                      ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                      // ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
                      $purchasesApprovedCount = App\Models\Purchase::where('authorization','approved')
                      ->where('department','asset')
                      ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                      ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                      $purchasesRejectedCount = App\Models\Purchase::where('authorization','rejected')
                      ->where('department','asset')
                      ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                      ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                      $purchasesDeletedCount = App\Models\Purchase::onlyTrashed()
                      ->where('department','asset')
                      ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
                      $department = App\Models\Department::where('name','Finance')->first();
                  if (isset($department)) {
                      $department_head = App\Models\DepartmentHead::where('department_id',$department->id)->where('employee_id',Auth::user()->employee->id)->first();
                  }
                  @endphp
                  <a href="#"><i class="fas fa-hand-holding-usd"></i> <span>{{ __('Purchase Orders') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('purchases.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Orders') }}</span></a></li>
                      @if (isset($department_head)  || (in_array('Management', $rank_names) && in_array('Finance', $department_names)) || in_array('Super Admin', $role_names))
                      <li>
                          <a href="{{route('purchases.pending')}}" ><i class="fas fa-clock-o "></i> <span>{{ __('Pending Orders') }}</span>
                              @if ($purchasesPendingCount>0)
                              <span class="label label-success ml-5">{{$purchasesPendingCount}}</span>
                              @endif
                          </a>
                      </li>
                      <li>
                          <a href="{{route('purchases.approved')}}" ><i class="fas fa-check "></i> <span>{{ __('Approved Orders') }}</span>
                              @if ($purchasesApprovedCount>0)
                              <span class="label label-success ml-5">{{$purchasesApprovedCount}}</span>
                              @endif
                          </a>
                      </li>
                      <li>
                          <a href="{{route('purchases.rejected')}}" ><i class="fas fa-ban "></i> <span>{{ __('Rejected Orders') }}</span>
                              @if ($purchasesRejectedCount>0)
                              <span class="label label-success ml-5">{{$purchasesRejectedCount}}</span>
                              @endif
                          </a>
                      </li>
                      <li>
                          <a href="{{route('purchases.deleted')}}" ><i class="fas fa-trash "></i> <span>{{ __('Deleted Orders') }}</span>
                              @if ($purchasesDeletedCount>0)
                              <span class="label label-success ml-5">{{$purchasesDeletedCount}}</span>
                              @endif
                          </a>
                      </li>
                      @endif
                  </ul>
              </li>
              <li class="has-children {{ request()->routeIs('assets.*') ? 'active' : '' }}" >
                  <a href="#"><i class="fas fa-th-list"></i> <span>{{ __('Assets') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('assets.create')}}" ><i class="fas fa-plus "></i> <span>{{ __('Create Asset') }}</span></a></li>
                      <li><a href="{{route('assets.index')}}"><i class="fas fa-list "></i> <span>{{ __('Manage Assets') }}</span></a></li>
                      <li><a href="{{route('asset_assignments.index')}}"><i class="fa fa-exchange "></i> <span>{{ __('Asset Assignment') }}</span></a></li>
                  </ul>
              </li>
              @endif
              <li class="nav-header">
                  <span class="">{{ __('Fleet Management') }}</span>
              </li>
                  @if (in_array('Transport & Logistics', $department_names) || in_array('Workshop', $department_names) || in_array('Super Admin', $role_names))
                  @if (!Auth::user()->driver)
                  @if (in_array('Admin', $role_names) || in_array('Super Admin', $role_names))
                  <li class="has-children">
                      <a href="#"><i class="fas fa-cog"></i> <span>{{ __('Master') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                      <ul class="child-nav">
                          <li class="{{ request()->routeIs('horse_groups.index') ? 'active' : '' }}" style="padding-left:10px"><a href="{{route('horse_groups.index')}}"><i class="fas fa-list"></i> <span>{{ __('Horse Groups') }}</span></a></li>
                          <li class="{{ request()->routeIs('horse_makes.index') ? 'active' : '' }}" style="padding-left:10px"><a href="{{route('horse_makes.index')}}"><i class="fas fa-list"></i> <span>{{ __('Horse Makes') }}</span></a></li>
                          <li class="{{ request()->routeIs('horse_types.index') ? 'active' : '' }}" style="padding-left:10px"><a href="{{route('horse_types.index')}}"><i class="fas fa-list"></i> <span>{{ __('Horse Types') }}</span></a></li>
                          <li class="{{ request()->routeIs('trailer_groups.index') ? 'active' : '' }}" style="padding-left:10px"><a href="{{route('trailer_groups.index')}}"><i class="fas fa-list"></i> <span>{{ __('Trailer Groups') }}</span></a></li>
                          <li class="{{ request()->routeIs('trailer_types.index') ? 'active' : '' }}" style="padding-left:10px"><a href="{{route('trailer_types.index')}}"><i class="fas fa-list"></i> <span>{{ __('Trailer Types') }}</span></a></li>
                          <li class="{{ request()->routeIs('vehicle_groups.index') ? 'active' : '' }}" style="padding-left:10px"><a href="{{route('vehicle_groups.index')}}"><i class="fas fa-list"></i> <span>{{ __('Vehicle Groups') }}</span> </a></li>
                          <li class="{{ request()->routeIs('vehicle_makes.index') ? 'active' : '' }}" style="padding-left:10px"><a href="{{route('vehicle_makes.index')}}"><i class="fas fa-list"></i> <span>{{ __('Vehicle Makes') }}</span> </a></li>
                          <li class="{{ request()->routeIs('vehicle_types.index') ? 'active' : '' }}" style="padding-left:10px"><a href="{{route('vehicle_types.index')}}"><i class="fas fa-list"></i> <span>{{ __('Vehicle Types') }}</span> </a></li>
                          <li class="has-children " style="padding-left:10px">
                              <a href="#"><i class="fas fa-tasks"></i> <span>{{ __('Fleet Inspections') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                              <ul class="child-nav">
                                  <li class="{{ request()->routeIs('checklist_categories.index') ? 'active' : '' }}" style="padding-left: 10px"><a href="{{route('checklist_categories.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Checklists') }}</span></a></li>
                                  <li class="{{ request()->routeIs('checklist_sub_categories.index') ? 'active' : '' }}" style="padding-left: 10px"><a href="{{route('checklist_sub_categories.index')}}"><i class="fas fa-list "></i> <span>{{ __('Inspection Groups') }}</span></a></li>
                                  <li class="{{ request()->routeIs('checklist_items.index') ? 'active' : '' }}" style="padding-left: 10px"><a href="{{route('checklist_items.index')}}"><i class="fas fa-list "></i> <span>{{ __('Inspection Items') }}</span></a></li>
                              </ul>
                          </li>
                         
                        
                      </ul>
                  </li>
                  @endif
          
                  <li class="has-children {{ request()->routeIs('horses.*') ? 'active' : '' }}" >
                      <a href="#"><i class="fas fa-truck"></i> <span>{{ __('Horses') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                      <ul class="child-nav">
                          <li><a href="{{route('horses.create')}}" ><i class="fas fa-plus "></i> <span>{{ __('Create Horse') }}</span></a></li>
                          <li><a href="{{route('horses.index')}}"><i class="fas fa-list "></i> <span>{{ __('Manage Horses') }}</span></a></li>
                          <li><a href="{{route('horses.archived')}}" ><i class="fas fa-archive "></i> <span>{{ __('Archived Horses') }}</span></a></li>
                      </ul>
                  </li>
                  <li class="has-children {{ request()->routeIs('trailers.*') ? 'active' : '' }}" >
                      <a href="#"><i class="fas fa-trailer"></i> <span>{{ __('Trailers') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                      <ul class="child-nav">
                          <li><a href="{{route('trailers.index')}}" ><i class="fas fa-list "></i> <span> {{ __('Manage Trailers') }} </span></a></li>
                          <li><a href="{{route('trailer_links.index')}}"><i class="fas fa-list "></i> <span>{{ __('Trailer Links') }}</span></a></li>
                          <li><a href="{{route('trailers.archived')}}" ><i class="fas fa-archive "></i> <span>{{ __('Archived Trailers') }}</span></a></li>
                      </ul>
                  </li>
                  <li class="has-children {{ request()->routeIs('vehicles.*') ? 'active' : '' }}" >
                      <a href="#"><i class="fas fa-car"></i> <span>{{ __('Vehicles') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                      <ul class="child-nav">
                          <li><a href="{{route('vehicles.create')}}" ><i class="fas fa-plus "></i> <span> {{ __('Create Vehicle') }} </span></a></li>
                          <li><a href="{{route('vehicles.index')}}"><i class="fas fa-list "></i> <span>{{ __('Manage Vehicles') }}</span></a></li>
                          <li><a href="{{route('vehicles.archived')}}" ><i class="fas fa-archive "></i> <span>{{ __('Archived Vehicles') }}</span></a></li>
                      </ul>
                  </li>
                  <li class="has-children">
                      <a href="#"><i class="fas fa-user-plus"></i> <span>{{ __('Assignments') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                      <ul class="child-nav">
                          <li class="{{ request()->routeIs('assignments.index') ? 'active' : '' }}"><a href="{{route('assignments.index')}}" ><i class="fas fa-plus "></i> <span>{{ __('Driver - Horse') }} </span></a></li>
                          <li class="{{ request()->routeIs('trailer_assignments.index') ? 'active' : '' }}"><a href="{{route('trailer_assignments.index')}}" ><i class="fas fa-plus "></i> <span>{{ __('Horse - Trailer') }} </span></a></li>
                          <li class="{{ request()->routeIs('vehicle_assignments.index') ? 'active' : '' }}"><a href="{{route('vehicle_assignments.index')}}"><i class="fas fa-plus "></i> <span>{{ __('Employee - Vehicle') }}</span></a></li>
                      </ul>
                  </li>
                  <li class="has-children {{ request()->routeIs('checklists.index') ? 'active' : '' }}" >
                      <a href="#"><i class="fas fa-search"></i> <span>{{ __('Fleet Inpsections') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                      <ul class="child-nav">
                          <li><a href="{{route('checklists.index')}}"><i class="fas fa-tasks "></i> <span>{{ __('Manage Inspections') }}</span></a></li>
                      </ul>
                  </li>
              
                  @endif
                  @endif

                  <li class="nav-header">
                      <span class="">{{ __('Fuel Management') }}</span>
                  </li>
                  @if (in_array('Transport & Logistics', $department_names) || in_array('Super Admin', $role_names))
                  @if (!Auth::user()->driver)
                      <li class="has-children {{ request()->routeIs('containers.index') ? 'active' : '' }}" >
                          <a href="#"><span>{{ __('Fueling Stations') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                          <ul class="child-nav">
                              <li><a href="{{route('containers.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Stations') }}</span></a></li>
                              {{-- <li><a href="{{route('containers.deleted')}}" ><i class="fas fa-trash "></i> <span>Deleted Stations</span></a></li> --}}
                          </ul>
                      </li>
                  @endif
              @endif
              @php
                  $fuelsPendingCount = App\Models\Fuel::where('authorization','pending')
                  ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                  ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                  $fuelsApprovedCount = App\Models\Fuel::where('authorization','approved')
                  ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                  ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                  $fuelsRejectedCount = App\Models\Fuel::where('authorization','rejected')
                  ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                  ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                  $fuelsDelectedCount = App\Models\Fuel::onlyTrashed()
                  ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                  ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                  $department = App\Models\Department::where('name','Transport & Logistics')->first();
                  if (isset($department)) {
                      $department_head = App\Models\DepartmentHead::where('department_id',$department->id)->where('employee_id',Auth::user()->employee->id)->first();
                  }
               @endphp
              @if (in_array('Transport & Logistics', $department_names) || in_array('Super Admin', $role_names))
                  @if (!Auth::user()->driver)
                      <li class="has-children {{ request()->routeIs('fuels.*') ? 'active' : '' }}" >
                          <a href="#"><span>{{ __('Fuel Orders') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                          <ul class="child-nav">
                              <li><a href="{{route('fuels.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Fuel Orders') }}</span></a></li>
                              @if ((in_array('Management', $rank_names) && in_array('Transport & Logistics', $department_names)) || isset($department_head)  || in_array('Super Admin', $role_names))
                              <li><a href="{{route('fuels.pending')}}" ><i class="fas fa-clock-o "></i> <span>{{ __('Pending Fuel Orders') }}</span>
                              @if ($fuelsPendingCount>0)
                              <span class="label label-success ml-5">{{$fuelsPendingCount}}</span>
                              @endif
                              </a></li>
                              <li><a href="{{route('fuels.approved')}}" ><i class="fas fa-check "></i> <span>{{ __('Approved Fuel Orders') }}</span>
                              @if ($fuelsApprovedCount>0)
                              <span class="label label-success ml-5">{{$fuelsApprovedCount}}</span>
                              @endif
                              </a></li>
                              <li><a href="{{route('fuels.rejected')}}" ><i class="fas fa-ban "></i> <span>{{ __('Rejected Fuel Orders') }}</span>
                              @if ($fuelsRejectedCount>0)
                              <span class="label label-success ml-5">{{$fuelsRejectedCount}}</span>
                              @endif
                              </a></li>
                              <li><a href="{{route('fuels.deleted')}}" ><i class="fas fa-trash "></i> <span>{{ __('Deleted Fuel Orders') }}</span>
                              @if ($fuelsDelectedCount>0)
                              <span class="label label-success ml-5">{{$fuelsDelectedCount}}</span>
                              @endif
                              </a></li>
                              @endif
                          </ul>
                      </li>
                  @endif
              @endif
              <li class="has-children {{ request()->routeIs('allocations.*') ? 'active' : '' }}" >
                  <a href="#"><span>{{ __('Fuel Allocations') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      @php
                          $myAllocationCount = App\Models\Allocation::where('employee_id',Auth::user()->employee->id)
                          ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                          ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                          $departments = Auth::user()->employee->departments;
                          foreach($departments as $department){
                              $department_names[] = $department->name;
                          }
                          $roles = Auth::user()->roles;
                          foreach($roles as $role){
                              $role_names[] = $role->name;
                          }
                          $ranks = Auth::user()->employee->ranks;
                          foreach($ranks as $rank){
                              $rank_names[] = $rank->name;
                          }
                     @endphp
                      <li><a href="{{route('allocations.myallocations',Auth::user()->employee->id)}}" ><i class="fas fa-arrow-right "></i> <span>{{ __('My Allocation') }}</span>
                          @if ($myAllocationCount>0)
                          <span class="label label-success ml-5">{{$myAllocationCount}}</span>
                          @endif
                      </a></li>
                      @if ((in_array('Transport & Logistics', $department_names) && in_array('Admin', $role_names)) || (in_array('Transport & Logistcs', $role_names) && in_array('HOD', $rank_names)) || in_array('Super Admin', $role_names))
                          <li><a href="{{route('allocations.index')}}" ><i class="fas fa-plus "></i> <span>{{ __('Create Allocation') }}</span></a></li>
                          <li><a href="{{route('allocations.manage')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Allocations') }}</span></a></li>
                      @endif
                  </ul>
              </li>
              @php
              $fuelRequesitionPendingCount = App\Models\FuelRequest::where('status','pending')
              ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
              $fuelRequesitionApprovedCount = App\Models\FuelRequest::where('status','approved')
              ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
             //  ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
             //  ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
              $fuelRequesitionRejectedCount = App\Models\FuelRequest::where('status','rejected')
              ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
              $fuelRequesitionDelectedCount = App\Models\FuelRequest::onlyTrashed()
              ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
              $department = App\Models\Department::where('name','Transport & Logistics')->first();
              if (isset($department)) {
                  $department_head = App\Models\DepartmentHead::where('department_id',$department->id)->where('employee_id',Auth::user()->employee->id)->first();
              }
              @endphp
              <li class="has-children {{ request()->routeIs('fuel_requests.*') ? 'active' : '' }}" >
                  <a href="#"><span>{{ __('Fuel Requisitions') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('fuel_requests.myrequests',Auth::user()->employee->id)}}" ><i class="fas fa-arrow-right "></i> <span>{{ __('My Requests') }}</span></a></li>
                      @if ( (in_array('Transport & Logistics', $department_names) && in_array('Management', $rank_names)) || isset($department_head) || in_array('Super Admin', $role_names) || (in_array('Transport & Logistics', $department_names) && in_array('Admin', $role_names)))
                      <li><a href="{{route('fuel_requests.pending')}}" ><i class="fas fa-clock-o "></i> <span>{{ __('Pending Requests') }}</span>
                          @if ($fuelRequesitionPendingCount>0)
                          <span class="label label-success ml-5">{{$fuelRequesitionPendingCount}}</span>
                          @endif
                      </a></li>
                      <li><a href="{{route('fuel_requests.approved')}}" ><i class="fas fa-check "></i> <span>{{ __('Approved Requests') }}</span>
                          @if ($fuelRequesitionApprovedCount>0)
                          <span class="label label-success ml-5">{{$fuelRequesitionApprovedCount}}</span>
                          @endif
                      </a></li>
                      <li><a href="{{route('fuel_requests.rejected')}}" ><i class="fas fa-ban "></i> <span>{{ __('Rejected Requests') }}</span>
                          @if ($fuelRequesitionRejectedCount>0)
                          <span class="label label-success ml-5">{{$fuelRequesitionRejectedCount}}</span>
                          @endif
                      </a></li>
                      @endif
                  </ul>
              </li>

                  <li class="nav-header">
                      <span class="">{{ __('Trip Management') }}</span>
                      </li>
                
                  @if (in_array('Transport & Logistics', $department_names) || in_array('Super Admin', $role_names))
              
                  @php
                      $tripPendingCount = App\Models\Trip::where('authorization','pending')
                      ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
                      $tripApprovedCount = App\Models\Trip::where('authorization','approved')
                      ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
                     //  ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                     //  ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                      $tripCount = App\Models\Trip::where('authorization','rejected')
                      ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
                      $tripCount = App\Models\Trip::onlyTrashed()
                      ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();

                      $transportersPendingCount = App\Models\Transporter::where('authorization','pending')
                      ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                      ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                      // ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
                      $transportersApprovedCount = App\Models\Transporter::where('authorization','approved')
                      ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                      ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                      $transportersRejectedCount = App\Models\Transporter::where('authorization','rejected')
                      ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                      ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                      $transportersDeletedCount = App\Models\Transporter::onlyTrashed()
                      ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
                      $department = App\Models\Department::where('name','Transport & Logistics')->first();
                      if (isset($department)) {
                          $department_head = App\Models\DepartmentHead::where('department_id',$department->id)->where('employee_id',Auth::user()->employee->id)->first();
                      }
                      @endphp
                
                  @if ((in_array('Admin', $role_names) && in_array('Transport & Logistics', $department_names)) || in_array('Super Admin', $role_names))
                  <li class="has-children">
                      <a href="#"><i class="fas fa-cog"></i> <span>{{ __('Master') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                      <ul class="child-nav">
                          <li class="{{ request()->routeIs('agents.index') ? 'active' : '' }}"><a href="{{route('agents.index')}}"><i class="fas fa-list"></i> <span>{{ __('Agents') }}</span></a></li>
                          <li class="{{ request()->routeIs('borders.index') ? 'active' : '' }}"><a href="{{route('borders.index')}}" ><i class="fas fa-bars"></i> <span>{{ __('Borders') }}</span></a></li>
                          <li class="{{ request()->routeIs('brokers.index') ? 'active' : '' }}"><a href="{{route('brokers.index')}}"><i class="fas fa-list"></i> <span>{{ __('Brokers') }}</span></a></li>  
                          <li class="{{ request()->routeIs('cargos.index') ? 'active' : '' }}"><a href="{{route('cargos.index')}}"><i class="fas fa-truck-loading"></i> <span>{{ __('Cargos') }}</span> </a></li>
                          <li class="{{ request()->routeIs('clearing_agents.index') ? 'active' : '' }}"><a href="{{route('clearing_agents.index')}}" ><i class="fas fa-building"></i> <span>{{ __('Clearing Agents') }}</span></a></li>
                          <li class="{{ request()->routeIs('countries.index') ? 'active' : '' }}"><a href="{{route('countries.index')}}"><i class="fas fa-globe-africa"></i> <span>{{ __('Countries') }}</span> </a></li>
                          <li class="{{ request()->routeIs('consignees.index') ? 'active' : '' }}"><a href="{{route('consignees.index')}}" ><i class="fas fa-users"></i> <span>{{ __('Consignees') }}</span></a></li>
                          <li class="{{ request()->routeIs('consignors.index') ? 'active' : '' }}"><a href="{{route('consignors.index')}}" ><i class="fas fa-users"></i> <span>{{ __('Consignors') }}</span></a></li>
                          <li class="{{ request()->routeIs('deductions.index') ? 'active' : '' }}"><a href="{{route('deductions.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Deductions') }}</span></a></li>
                          <li class="{{ request()->routeIs('destinations.index') ? 'active' : '' }}"><a href="{{route('destinations.index')}}"><i class="fas fa-map-pin"></i> <span>{{ __('Destinations') }}</span> </a></li>
                          <li class="{{ request()->routeIs('expenses.index') ? 'active' : '' }}"><a href="{{ route('expenses.index') }}"><i class="fas fa-list"></i> <span>{{ __('Expenses') }}</span> </a></li>
                          <li class="{{ request()->routeIs('loading_points.index') ? 'active' : '' }}"><a href="{{route('loading_points.index')}}" ><i class="fas fa-map-marker"></i> <span>{{ __('Loading Points') }}</span></a></li>
                          <li class="{{ request()->routeIs('offloading_points.index') ? 'active' : '' }}"><a href="{{route('offloading_points.index')}}" ><i class="fas fa-map-marker "></i> <span>{{ __('Offloading Points') }}</span></a></li>
                          <li class="{{ request()->routeIs('provinces.index') ? 'active' : '' }}"><a href="{{route('provinces.index')}}"><i class="fas fa-globe-africa"></i> <span>{{ __('Provinces') }}</span> </a></li>
                          <li class="{{ request()->routeIs('corridors.index') ? 'active' : '' }}"><a href="{{route('corridors.index')}}" ><i class="fas fa-road"></i> <span>{{ __('Transport Corridors') }}</span></a></li>
                          @if (in_array('Finance', $department_names) || in_array('Super Admin', $role_names))
                          <li class="{{ request()->routeIs('rates.index') ? 'active' : '' }}"><a href="{{route('rates.index')}}"><i class="fas fa-money"></i> <span>{{ __('Trip Rates') }}</span></a></li>  
                          @endif
                          <li class="{{ request()->routeIs('trip_types.index') ? 'active' : '' }}"><a href="{{route('trip_types.index')}}"><i class="fas fa-road"></i> <span>{{ __('Trip Types') }}</span> </a></li>
                          <li class="{{ request()->routeIs('truck_stops.index') ? 'active' : '' }}"><a href="{{route('truck_stops.index')}}" ><i class="fas fa-stop"></i> <span>{{ __('Truck Stops') }}</span></a></li>
                          <li class="{{ request()->routeIs('units_of_measure.index') ? 'active' : '' }}"><a href="{{route('units_of_measure.index')}}" ><i class="fas fa-balance-scale"></i> <span>{{ __('UOMs') }}</span></a></li>

                      </ul>
                  </li>
                  @endif
                  @if (Auth::user()->employee->vehicle_assignment || in_array('Super Admin', $role_names))
                  <li><a href="{{route('logs.index')}}"><i class="fas fa-book"></i> <span>{{ __('Log Book') }}</span></a></li>
                  @endif
                
                  @if (!Auth::user()->driver)
                 
                 
                  <li class="has-children {{ request()->routeIs('transporters.*') ? 'active' : '' }}">
                      <a href="#"><i class="fas fa-truck"></i> <span>{{ __('Transporters') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                      <ul class="child-nav">
                          <li><a href="{{route('transporters.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Transporters') }}</span></a></li>
                          @if (in_array('Management', $rank_names) || isset($department_head) || in_array('Super Admin', $role_names))
                          <li><a href="{{route('transporters.pending')}}" ><i class="fas fa-clock-o "></i> <span>{{ __('Pending Transporters') }}</span>
                              @if ($transportersPendingCount>0)
                              <span class="label label-success ml-5">{{$transportersPendingCount}}</span>
                              @endif
                              </a></li>
                              <li><a href="{{route('transporters.approved')}}" ><i class="fas fa-check "></i> <span>{{ __('Approved Transporters') }}</span>
                                  @if ($transportersApprovedCount>0)
                                  <span class="label label-success ml-5">{{$transportersApprovedCount}}</span>
                                  @endif
                              </a></li>
                              <li><a href="{{route('transporters.rejected')}}" ><i class="fas fa-ban "></i> <span>{{ __('Rejected Transporters') }}</span>
                                  @if ($transportersRejectedCount>0)
                                  <span class="label label-success ml-5">{{$transportersRejectedCount}}</span>
                                  @endif
                              </a></li>
                              {{-- <li><a href="{{route('transporters.deleted')}}" ><i class="fas fa-trash "></i> <span>Deleted Transporters</span>
                              @if ($transportersDeletedCount>0)
                              <span class="label label-success ml-5">{{$transportersDeletedCount}}</span>
                              @endif
                              </a></li> --}}
                              @endif
                      </ul>
                  </li>
                 
                  @endif
                  @endif
                 
                  @if (in_array('Finance', $department_names) || in_array('Transport & Logistics', $department_names) || in_array('Super Admin', $role_names))
                  <li class="has-children {{ request()->routeIs('trips.*') ? 'active' : '' }} " >
                      <a href="#"><i class="fas fa-road"></i> <span>{{ __('Trips') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                      <ul class="child-nav">
                  @php
                      $tripsPendingCount = App\Models\Trip::where('authorization','pending')
                      ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
                      $tripsApprovedCount = App\Models\Trip::where('authorization','approved')
                      ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
                      //  ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                      //  ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                      $tripsRejectedCount = App\Models\Trip::where('authorization','rejected')
                      ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
                      $transportOrdersCount = App\Models\TransportOrder::whereDate('created_at', \Carbon\Carbon::today())->get()->count();
                      $tripsDelectedCount = App\Models\Trip::onlyTrashed()
                      ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
                      $department = App\Models\Department::where('name','Transport & Logistics')->first();
                      if (isset($department)) {
                          $department_head = App\Models\DepartmentHead::where('department_id',$department->id)->where('employee_id',Auth::user()->employee->id)->first();
                      }
                     
                  @endphp
                    @if (!Auth::user()->driver)
                  <li><a href="{{route('trips.create')}}" ><i class="fas fa-plus "></i> <span>{{ __('Create Trip') }}</span></a></li>
                  @endif
                  <li class="{{ request()->routeIs('routes.index') ? 'active' : '' }}"><a href="{{route('routes.index')}}" ><i class="fas fa-road"></i> <span>{{ __('Route Planning') }}</span></a></li>
                  <li><a href="{{route('trips.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Trips') }}</span></a></li>
                      
                  @if (in_array('Management', $rank_names) || isset($department_head) || in_array('Super Admin', $role_names))
                  
                  <li><a href="{{route('trips.pending')}}" ><i class="fas fa-clock-o "></i> <span>{{ __('Pending Trips') }}</span>
                  @if ($tripsPendingCount>0)
                  <span class="label label-success ml-5">{{$tripsPendingCount}}</span>
                  @endif
                  </a></li>
                  <li><a href="{{route('trips.approved')}}" ><i class="fas fa-check "></i> <span>{{ __('Approved Trips') }}</span>
                      @if ($tripsApprovedCount>0)
                      <span class="label label-success ml-5">{{$tripsApprovedCount}}</span>
                      @endif
                  </a></li>
                  <li><a href="{{route('trips.rejected')}}" ><i class="fas fa-ban "></i> <span>{{ __('Rejected Trips') }}</span>
                      @if ($tripsRejectedCount>0)
                      <span class="label label-success ml-5">{{$tripsRejectedCount}}</span>
                      @endif
                  </a></li>
                  <li><a href="{{route('trips.deleted')}}" ><i class="fas fa-trash "></i> <span>{{ __('Deleted Trips') }}</span>
                  @if ($tripsDelectedCount>0)
                  <span class="label label-success ml-5">{{$tripsDelectedCount}}</span>
                  @endif
                  </a></li>
                  @endif
                  @if (!Auth::user()->driver)
                  <li class="{{ request()->routeIs('transport_orders.index') ? 'active' : '' }}"><a href="{{route('transport_orders.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Transportation Orders') }}</span>
                      @if ($transportOrdersCount>0)
                      <span class="label label-success ml-5">{{$transportOrdersCount}}</span>
                      @endif
                  </a>
                  </li>
                  <li class="{{ request()->routeIs('trip_groups.index') ? 'active' : '' }}"><a href="{{route('trip_groups.index')}}" ><i class="fas fa-list"></i> <span>{{ __('Tracking Groups') }}</span></a></li>
                  @endif
                 
               
                      </ul>
                  </li>
                  @php
                  $gate_passesPendingCount = App\Models\GatePass::where('logistics_authorization','pending')
                  ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                  ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                  // ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
                  $gate_passesApprovedCount = App\Models\GatePass::where('logistics_authorization','approved')
                  ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                  ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                  $gate_passesRejectedCount = App\Models\GatePass::where('logistics_authorization','rejected')
                  ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                  ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                  @endphp
                  <li class="has-children"  >
                      <a href="#"><i class="fas fa-door-open"></i> <span>{{ __('Gatepass') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                      <ul class="child-nav">
                          <li class="{{ request()->routeIs('gate_passes.pending',['department'=>'logistics']) ? 'active' : '' }}"><a href="{{route('gate_passes.pending',['department'=>'logistics'])}}" ><i class="fas fa-clock-o "></i> <span>{{ __('Pending Gatepasses') }}</span>
                              @if ($gate_passesPendingCount>0)
                              <span class="label label-success ml-5">{{$gate_passesPendingCount}}</span>
                              @endif
                          </a></li>
                          <li class="{{ request()->routeIs('gate_passes.approved',['department'=>'logistics']) ? 'active' : '' }}"><a href="{{route('gate_passes.approved',['department'=>'logistics'])}}" ><i class="fas fa-check "></i> <span>{{ __('Approved Gatepasses') }}</span>
                              @if ($gate_passesApprovedCount>0)
                              <span class="label label-success ml-5">{{$gate_passesApprovedCount}}</span>
                              @endif
                          </a></li>
                          <li class="{{ request()->routeIs('gate_passes.rejected',['department'=>'logistics']) ? 'active' : '' }}"><a href="{{route('gate_passes.rejected',['department'=>'logistics'])}}" ><i class="fas fa-ban "></i> <span>{{ __('Rejected Gatepasses') }}</span>
                              @if ($gate_passesRejectedCount>0)
                              <span class="label label-success ml-5">{{$gate_passesRejectedCount}}</span>
                              @endif
                          </a></li>
                      </ul>
                  </li>
                  @if (!Auth::user()->driver)
                 
                  @php
                  $recoveriesPendingCount = App\Models\Recovery::where('authorization','pending')
                  ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                  ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                  // ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
                  $recoveriesApprovedCount = App\Models\Recovery::where('authorization','approved')
                  ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                  ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                  $recoveriesRejectedCount = App\Models\Recovery::where('authorization','rejected')
                  ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                  ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                  $recoveriesDeletedCount = App\Models\Recovery::onlyTrashed()
                  ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
                  $department = App\Models\Department::where('name','Transport & Logistics')->first();
                      if (isset($department)) {
                          $department_head = App\Models\DepartmentHead::where('department_id',$department->id)->where('employee_id',Auth::user()->employee->id)->first();
                      }
                  @endphp
                 
                  <li class="has-children {{ request()->routeIs('recoveries.*') ? 'active' : '' }}" >
                      <a href="#"><i class="fas fa-hand-holding-usd"></i> <span>{{ __('Recoveries') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                      <ul class="child-nav">
                          <li><a href="{{route('recoveries.create')}}" ><i class="fas fa-plus "></i> <span>{{ __('Create Recovery') }}</span></a></li>
                          <li><a href="{{route('recoveries.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Recoveries') }}</span></a></li>
                          @if (in_array('Management', $rank_names) || isset($department_head) || in_array('Super Admin', $role_names))
                          <li><a href="{{route('recoveries.pending')}}" ><i class="fas fa-clock-o "></i> <span>{{ __('Pending Recoveries') }}</span>
                              @if ($recoveriesPendingCount>0)
                              <span class="label label-success ml-5">{{$recoveriesPendingCount}}</span>
                              @endif
                              </a></li>
                              <li><a href="{{route('recoveries.approved')}}" ><i class="fas fa-check "></i> <span>{{ __('Approved Recoveries') }}</span>
                                  @if ($recoveriesApprovedCount>0)
                                  <span class="label label-success ml-5">{{$recoveriesApprovedCount}}</span>
                                  @endif
                              </a></li>
                              <li><a href="{{route('recoveries.rejected')}}" ><i class="fas fa-ban "></i> <span>{{ __('Rejected Recoveries') }}</span>
                                  @if ($recoveriesRejectedCount>0)
                                  <span class="label label-success ml-5">{{$recoveriesRejectedCount}}</span>
                                  @endif
                              </a></li>
                              @endif
                       
                      </ul>
                  </li>
                 
                  @endif
             
                  @endif


                      @php
                      $departments = Auth::user()->employee->departments;
                      foreach($departments as $department){
                          $department_names[] = $department->name;
                      }
                      $roles = Auth::user()->roles;
                      foreach($roles as $role){
                          $role_names[] = $role->name;
                      }
                      $wsdepartment = App\Models\Department::where('name','Workshop')->first();
                      if (isset($wsdepartment)) {
                          $wsdepartment_head = App\Models\DepartmentHead::where('department_id',$wsdepartment->id)->where('employee_id',Auth::user()->employee->id)->first();
                      }
                      $stdepartment = App\Models\Department::where('name','Workshop')->first();
                      if (isset($stdepartment)) {
                          $stdepartment_head = App\Models\DepartmentHead::where('department_id',$stdepartment->id)->where('employee_id',Auth::user()->employee->id)->first();
                      }
                      $fndepartment = App\Models\Department::where('name','Finance')->first();
                      if (isset($fndepartment)) {
                          $fndepartment_head = App\Models\DepartmentHead::where('department_id',$fndepartment->id)->where('employee_id',Auth::user()->employee->id)->first();
                      }
                      @endphp
               @if (in_array('Finance', $department_names) || in_array('Workshop', $department_names) || in_array('Stores', $department_names) || in_array('Super Admin', $role_names))
               <li class="nav-header">
                  <span class="">{{ __('Workshop Management') }}</span>
               </li>

              @if ( isset($wsdepartment_head) || (in_array('Admin', $role_names) && in_array('Workshop', $department_names)) || in_array('Super Admin', $role_names))
              <li class="has-children">
                  <a href="#"><i class="fas fa-cog"></i> <span>{{ __('Master') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li class="{{ request()->routeIs('service_types.index') ? 'active' : '' }}">
                          <a href="{{route('service_types.index')}}"><i class="fas fa-list"></i> <span>{{ __('Service Types') }}</span> </a>
                      </li>
                      <li class="{{ request()->routeIs('inspection_groups.index') ? 'active' : '' }}">
                          <a href="{{route('inspection_groups.index')}}"><i class="fas fa-list"></i> <span>{{ __('Inspection Groups') }}</span> </a>
                      </li>
                      <li class="{{ request()->routeIs('inspection_types.index') ? 'active' : '' }}">
                          <a href="{{route('inspection_types.index')}}"><i class="fas fa-list"></i> <span>{{ __('Inspection Items') }}</span> </a>
                      </li>

                      <li class="has-children {{ request()->routeIs('categories.index') ? 'active' : '' }}" >
                          <a href="#"><i class="fas fa-sitemap"></i> <span>{{ __('Product Categories') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                          <ul class="child-nav">
                              <li><a href="{{route('categories.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Categories') }}</span></a></li>
                          </ul>
                      </li>
                      <li class="has-children {{ request()->routeIs('attributes.index') ? 'active' : '' }}">
                          <a href="#"><i class="fas fa-th-list"></i> <span>{{ __('Product Attributes') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                          <ul class="child-nav">
                              <li><a href="{{route('attributes.index')}}"><i class="fas fa-list "></i> <span>{{ __('Manage Attributes') }}</span></a></li>
                          </ul>
                      </li>
                     
                      <li class="has-children {{ request()->routeIs('brands.index') ? 'active' : '' }}">
                          <a href="#"><i class="fas fa-th-list"></i> <span>{{ __('Product Brands') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                          <ul class="child-nav">
                              <li><a href="{{route('brands.index')}}"><i class="fas fa-list "></i> <span>{{ __('Manage Brands') }}</span></a></li>
                          </ul>
                      </li>
                     

                  </ul>
              </li>

              @endif

                  @php
                      $bookingsPendingCount = App\Models\Booking::where('authorization','pending')
                      ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                      ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                      // ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
                      $bookingsApprovedCount = App\Models\Booking::where('authorization','approved')
                      ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                      ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                      $bookingsRejectedCount = App\Models\Booking::where('authorization','rejected')
                      ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                      ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                      $bookingsDeletedCount = App\Models\Booking::onlyTrashed()
                      ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
                  @endphp
                        <li class="has-children {{ request()->routeIs('bookings.*') ? 'active' : '' }}" >
                          <a href="#"><i class="fas fa-tasks"></i> <span>{{ __('Bookings') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                          <ul class="child-nav">
                              <li><a href="{{route('bookings.create')}}" ><i class="fas fa-plus "></i> <span>{{ __('Create Booking') }}</span></a></li>
                              <li><a href="{{route('bookings.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Bookings') }}</span></a></li>
                              
                              @if (in_array('Management', $rank_names) || isset($wsdepartment_head) || (in_array('Admin', $role_names) && in_array('Workshop', $department_names)) || in_array('Super Admin', $role_names))
                              <li>
                                  <a href="{{route('bookings.pending')}}" ><i class="fas fa-clock-o "></i> <span>{{ __('Pending Bookings') }}</span>
                                      @if ($bookingsPendingCount>0)
                                      <span class="label label-success ml-5">{{$bookingsPendingCount}}</span>
                                      @endif
                                  </a>
                              </li>
                              <li>
                                  <a href="{{route('bookings.approved')}}" ><i class="fas fa-check "></i> <span>{{ __('Approved Bookings') }}</span>
                                      @if ($bookingsApprovedCount>0)
                                      <span class="label label-success ml-5">{{$bookingsApprovedCount}}</span>
                                      @endif
                                  </a>
                              </li>
                              <li>
                                  <a href="{{route('bookings.rejected')}}" ><i class="fas fa-ban"></i> <span>{{ __('Rejected Bookings') }}</span>
                                      @if ($bookingsRejectedCount>0)
                                      <span class="label label-success ml-5">{{$bookingsRejectedCount}}</span>
                                      @endif
                                  </a>
                              </li>
                             
                              @endif
                          </ul>

                      </li>
                      <li class="has-children {{ request()->routeIs('inspections.index') ? 'active' : '' }}" >
                          @php
                          $inspectionsCount = Auth::user()->employee->inspections
                          ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                          ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->where('status',1)->count();
                          @endphp
                          <a href="#"><i class="fas fa-search"></i> <span>{{ __('Inspections') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                          <ul class="child-nav">
                              <li><a href="{{route('inspections.index')}}" ><i class="fas fa-list"></i> <span>{{ __('Manage Inspections') }}</span>
                                  @if ($inspectionsCount>0)
                                  <span class="label label-success ml-5">{{$inspectionsCount}}</span>
                                  @endif</a></li>
                          </ul>
                      </li>

                      <li class="has-children {{ request()->routeIs('tickets.index') ? 'active' : '' }}" >
                          @php
                          $jobCardsCount = Auth::user()->employee->tickets
                          ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                          ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->where('status',1)->count();
                          @endphp
                          <a href="#"><i class="fas fa-tasks"></i> <span>{{ __('Tickets') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                          <ul class="child-nav">
                              @if ( isset($fndepartment_head) || isset($stdepartment_head) || isset($wsdepartment_head) || (in_array('Admin', $role_names) && in_array('Workshop', $department_names)) || (in_array('Admin', $role_names) && in_array('Stores', $department_names)) || (in_array('Admin', $role_names) && in_array('Finance', $department_names)) || in_array('Super Admin', $role_names))
                              <li><a href="{{route('tickets.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Tickets') }}</span></a></li>
                              @endif
                              @if (in_array('Workshop', $department_names))
                              <li><a href="{{route('tickets.cards', Auth::user()->employee->id)}}" ><i class="fas fa-newspaper-o "></i> <span>{{ __('Job Cards') }}</span>
                                  @if ($jobCardsCount>0)
                                 <span class="label label-success ml-5">{{$jobCardsCount}}</span>
                                 @endif
                             </a>
                             </li>
                              @endif
                             
                             
                          </ul>

                      </li>

              {{-- <li class="has-children">
                  <a href="#"><i class="fas fa-parking"></i> <span>Workshop Services</span> <i class="fas fa-angle-right arrow"></i></a>
                 <ul class="child-nav"> 
                  <li><a href="{{route('workshop_services.index')}}" ><i class="fas fa-list "></i> <span>Manage Services</span></a></li>
                  <li><a href="{{route('rate_cards.index')}}" ><i class="fas fa-list "></i> <span>Manage Rates</span></a></li>
                 </ul>
              </li> --}}

              @php
              $gate_passesPendingCount = App\Models\GatePass::where('workshop_authorization','pending')
              ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
              ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
              // ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
              $gate_passesApprovedCount = App\Models\GatePass::where('workshop_authorization','approved')
              ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
              ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
              $gate_passesRejectedCount = App\Models\GatePass::where('workshop_authorization','rejected')
              ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
              ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
              @endphp

              <li class="has-children">
                  <a href="#"><i class="fas fa-door-open"></i> <span>{{ __('Gatepass') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li class="{{ request()->routeIs('gate_passes.pending',['department'=>'workshop']) ? 'active' : '' }}"><a href="{{route('gate_passes.pending',['department'=>'workshop'])}}" ><i class="fas fa-clock-o "></i> <span>{{ __('Pending Gatepasses') }}</span>
                          @if ($gate_passesPendingCount>0)
                          <span class="label label-success ml-5">{{$gate_passesPendingCount}}</span>
                          @endif
                      </a></li>
                      <li class="{{ request()->routeIs('gate_passes.approved',['department'=>'workshop']) ? 'active' : '' }}"><a href="{{route('gate_passes.approved',['department'=>'workshop'])}}" ><i class="fas fa-check "></i> <span>{{ __('Approved Gatepasses') }}</span>
                          @if ($gate_passesApprovedCount>0)
                          <span class="label label-success ml-5">{{$gate_passesApprovedCount}}</span>
                          @endif
                      </a></li>
                      <li class="{{ request()->routeIs('gate_passes.rejected',['department'=>'workshop']) ? 'active' : '' }}"><a href="{{route('gate_passes.rejected',['department'=>'workshop'])}}" ><i class="fas fa-ban "></i> <span>{{ __('Rejected Gatepasses') }}</span>
                          @if ($gate_passesRejectedCount>0)
                          <span class="label label-success ml-5">{{$gate_passesRejectedCount}}</span>
                          @endif
                      </a></li>
                  </ul>
              </li>
          
              @endif
              @if (in_array('Stores', $department_names) || in_array('Super Admin', $role_names))
              <li class="nav-header">
                  <span class="">{{ __('Stores & Inventory Management') }}</span>
              </li>
              <li class="has-children">
                  <a href="#"><i class="fas fa-building"></i> <span>{{ __('Stores') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li class="{{ request()->routeIs('stores.index') ? 'active' : '' }}"><a href="{{route('stores.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Stores') }}</span></a></li>
                      <li class="{{ request()->routeIs('transfers.index') ? 'active' : '' }}"><a href="{{route('transfers.index')}}" ><i class="fa fa-exchange "></i> <span>{{ __('Manage Transfers') }}</span></a></li>
                  </ul>
              </li>
              <li class="has-children {{ request()->routeIs('inventory_products.*') ? 'active' : '' }}" >
                  <a href="#"><i class="fas fa-boxes"></i> <span>{{ __('Products') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">

                      <li><a href="{{route('inventory_products.create')}}" ><i class="fas fa-plus "></i> <span>{{ __('Create Product') }}</span></a></li>
                      <li><a href="{{route('inventory_products.index')}}"><i class="fas fa-list "></i> <span>{{ __('Manage Products') }}</span></a></li>
                  </ul>
              </li>
              <li class="has-children {{ request()->routeIs('inventory_purchases.*') ? 'active' : '' }}">
                  @php
                      $purchasesPendingCount = App\Models\Purchase::where('authorization','pending')
                      ->where('department','inventory')
                      ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                      ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                      // ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
                      $purchasesApprovedCount = App\Models\Purchase::where('authorization','approved')
                      ->where('department','inventory')
                      ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                      ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                      $purchasesRejectedCount = App\Models\Purchase::where('authorization','rejected')
                      ->where('department','inventory')
                      ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                      ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                      $purchasesDeletedCount = App\Models\Purchase::onlyTrashed()
                      ->where('department','inventory')
                      ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
                  @endphp
                  <a href="#"><i class="fas fa-hand-holding-usd"></i> <span>{{ __('Purchase Orders') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('inventory_purchases.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Orders') }}</span></a></li>
                      @if (in_array('Management', $rank_names) || isset($wsdepartment_head) || isset($stdepartment_head) || in_array('Super Admin', $role_names))
                      <li>
                          <a href="{{route('inventory_purchases.pending')}}" ><i class="fas fa-clock-o "></i> <span>{{ __('Pending Orders') }}</span>
                              @if ($purchasesPendingCount>0)
                              <span class="label label-success ml-5">{{$purchasesPendingCount}}</span>
                              @endif
                          </a>
                      </li>
                      <li>
                          <a href="{{route('inventory_purchases.approved')}}" ><i class="fas fa-check "></i> <span>{{ __('Approved Orders') }}</span>
                              @if ($purchasesApprovedCount>0)
                              <span class="label label-success ml-5">{{$purchasesApprovedCount}}</span>
                              @endif
                          </a>
                      </li>
                      <li>
                          <a href="{{route('inventory_purchases.rejected')}}" ><i class="fas fa-ban "></i> <span>{{ __('Rejected Orders') }}</span>
                              @if ($purchasesRejectedCount>0)
                              <span class="label label-success ml-5">{{$purchasesRejectedCount}}</span>
                              @endif
                          </a>
                      </li>
                      <li>
                          <a href="{{route('inventory_purchases.deleted')}}" ><i class="fas fa-trash "></i> <span>{{ __('Deleted Orders') }}</span>
                              @if ($purchasesDeletedCount>0)
                              <span class="label label-success ml-5">{{$purchasesDeletedCount}}</span>
                              @endif
                          </a>
                      </li>
                      @endif
                  </ul>
              </li>
              <li class="has-children">
                  <a href="#"><i class="fas fa-th-list"></i> <span>{{ __('Inventory') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li class="{{ request()->routeIs('inventories.create') ? 'active' : '' }}"><a href="{{route('inventories.create')}}" ><i class="fas fa-plus "></i> <span>{{ __('Create Inventory') }}</span></a></li>
                      <li class="{{ request()->routeIs('inventories.index') ? 'active' : '' }}"><a href="{{route('inventories.index')}}"><i class="fas fa-list "></i> <span>{{ __('Manage Inventory') }}</span></a></li>
                      <li class="{{ request()->routeIs('inventory_assignments.index') ? 'active' : '' }}"><a href="{{route('inventory_assignments.index')}}"><i class="fas fa-list "></i> <span>{{ __('Inventory Assignments') }}</span></a></li>
                      <li class="{{ request()->routeIs('inventory_dispatches.index') ? 'active' : '' }}"><a href="{{route('inventory_dispatches.index')}}"><i class="fas fa-list "></i> <span>{{ __('Inventory Dispatches') }}</span></a></li>
                      <li class="{{ request()->routeIs('disposes.index') ? 'active' : '' }}"> <a href="{{route('disposes.index')}}"><i class="fas fa-list "></i> <span>{{ __('Disposed Items') }}</span></a></li>
                      <li class="{{ request()->routeIs('stock_adjustments.*') ? 'active' : '' }}"> <a href="{{route('stock_adjustments.index')}}"><i class="fas fa-clipboard-check "></i> <span>{{ __('Stock Adjustments') }}</span></a></li>
                  </ul>
              </li>

              {{-- <li class="has-children {{ request()->routeIs('stocks.index') ? 'active' : '' }}" >
                  <a href="#"><i class="fas fa-line-chart"></i> <span>Reports</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('stocks.index')}}" ><i class="fas fa-list "></i> <span>Stock Take</span></a></li>
                  </ul>
              </li> --}}
              <li class="nav-header">
                  <span class="">{{ __('Tyre Management') }}</span>
              </li>
              <li class="has-children {{ request()->routeIs('tyre_products.*') ? 'active' : '' }}" >
                  <a href="#"><i class="fas fa-boxes"></i> <span>{{ __('Products') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">

                      <li><a href="{{route('tyre_products.create')}}" ><i class="fas fa-plus "></i> <span>{{ __('Create Product') }}</span></a></li>
                      <li><a href="{{route('tyre_products.index')}}"><i class="fas fa-list "></i> <span>{{ __('Manage Products') }}</span></a></li>
                  </ul>
              </li>
              <li class="has-children {{ request()->routeIs('tyre_purchases.*') ? 'active' : '' }}" >
                  @php
                      $purchasesPendingCount = App\Models\Purchase::where('authorization','pending')
                      ->where('department','tyre')
                      ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                      ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                      // ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
                      $purchasesApprovedCount = App\Models\Purchase::where('authorization','approved')
                      ->where('department','tyre')
                      ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                      ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                      $purchasesRejectedCount = App\Models\Purchase::where('authorization','rejected')
                      ->where('department','tyre')
                      ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                      ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                      $purchasesDeletedCount = App\Models\Purchase::onlyTrashed()
                      ->where('department','tyre')
                      ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
                  @endphp
                  <a href="#"><i class="fas fa-hand-holding-usd"></i> <span>{{ __('Purchase Orders') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                  <ul class="child-nav">
                      <li><a href="{{route('tyre_purchases.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Orders') }}</span></a></li>
                      @if (in_array('Management', $rank_names) || isset($wsdepartment_head) || isset($stdepartment_head) || in_array('Super Admin', $role_names))
                      <li>
                          <a href="{{route('tyre_purchases.pending')}}" ><i class="fas fa-clock-o "></i> <span>{{ __('Pending Orders') }}</span>
                              @if ($purchasesPendingCount>0)
                              <span class="label label-success ml-5">{{$purchasesPendingCount}}</span>
                              @endif
                          </a>
                      </li>
                      <li>
                          <a href="{{route('tyre_purchases.approved')}}" ><i class="fas fa-check "></i> <span>{{ __('Approved Orders') }}</span>
                              @if ($purchasesApprovedCount>0)
                              <span class="label label-success ml-5">{{$purchasesApprovedCount}}</span>
                              @endif
                          </a>
                      </li>
                      <li>
                          <a href="{{route('tyre_purchases.rejected')}}" ><i class="fas fa-ban "></i> <span>{{ __('Rejected Orders') }}</span>
                              @if ($purchasesRejectedCount>0)
                              <span class="label label-success ml-5">{{$purchasesRejectedCount}}</span>
                              @endif
                          </a>
                      </li>
                      <li>
                          <a href="{{route('tyre_purchases.deleted')}}" ><i class="fas fa-trash "></i> <span>{{ __('Deleted Orders') }}</span>
                              @if ($purchasesDeletedCount>0)
                              <span class="label label-success ml-5">{{$purchasesDeletedCount}}</span>
                              @endif
                          </a>
                      </li>
                      @endif
                  </ul>
                  <li class="has-children">
                      <a href="#"><i class="fas fa-th-list"></i> <span>{{ __('Tyres') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                      <ul class="child-nav">
                          <li class="{{ request()->routeIs('tyres.create') ? 'active' : '' }}"><a href="{{route('tyres.create')}}" ><i class="fas fa-plus "></i> <span>{{ __('Create Tyre') }}</span></a></li>
                          <li class="{{ request()->routeIs('tyres.index') ? 'active' : '' }}"><a href="{{route('tyres.index')}}"><i class="fas fa-list "></i> <span>{{ __('Manage Tyres') }}</span></a></li>
                          <li class="{{ request()->routeIs('tyre_assignments.index') ? 'active' : '' }}"><a href="{{route('tyre_assignments.index')}}"><i class="fa fa-exchange "></i> <span>{{ __('Tyre Assignments') }}</span></a></li>
                          <li class="{{ request()->routeIs('tyre_dispatches.index') ? 'active' : '' }}"><a href="{{route('tyre_dispatches.index')}}"><i class="fa fa-list "></i> <span>{{ __('Tyre Dispatches') }}</span></a></li>
                          <li class="{{ request()->routeIs('disposes.index') ? 'active' : '' }}"><a href="{{route('disposes.index')}}"><i class="fas fa-list "></i> <span>{{ __('Disposed Items') }}</span></a></li>
                      </ul>
                  </li>
                  @php
                  $retreadsPendingCount = App\Models\Retread::where('authorization','pending')
                  ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                  ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                  // ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
                  $retreadsApprovedCount = App\Models\Retread::where('authorization','approved')
                  ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                  ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                  $retreadsRejectedCount = App\Models\Retread::where('authorization','rejected')
                  ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                  ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                  $retreadsDeletedCount = App\Models\Retread::onlyTrashed()
                  ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
              @endphp
                  <li class="has-children {{ request()->routeIs('retreads.*') ? 'active' : '' }}" >
                      <a href="#"><i class="fas fa-th-list"></i> <span>{{ __('Retreads') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                      <ul class="child-nav">
                          <li><a href="{{route('retreads.create')}}" ><i class="fas fa-plus "></i> <span>{{ __('Create Retread') }}</span></a></li>
                          <li><a href="{{route('retreads.index')}}"><i class="fas fa-list "></i> <span>{{ __('Manage Retread') }}</span></a></li>
                          @if (in_array('Management', $rank_names) || isset($wsdepartment_head) || isset($stdepartment_head) || in_array('Super Admin', $role_names))
                          <li>
                              <a href="{{route('retreads.pending')}}" ><i class="fas fa-clock-o "></i> <span>{{ __('Pending Retreads') }}</span>
                                  @if ($retreadsPendingCount>0)
                                  <span class="label label-success ml-5">{{$retreadsPendingCount}}</span>
                                  @endif
                              </a>
                          </li>
                          <li>
                              <a href="{{route('retreads.approved')}}" ><i class="fas fa-check "></i> <span>{{ __('Approved Retreads') }}</span>
                                  @if ($retreadsApprovedCount>0)
                                  <span class="label label-success ml-5">{{$retreadsApprovedCount}}</span>
                                  @endif
                              </a>
                          </li>
                          <li>
                              <a href="{{route('retreads.rejected')}}" ><i class="fas fa-ban "></i> <span>{{ __('Rejected Retreads') }}</span>
                                  @if ($retreadsRejectedCount>0)
                                  <span class="label label-success ml-5">{{$retreadsRejectedCount}}</span>
                                  @endif
                              </a>
                          </li>
                         
                          @endif
                      </ul>
                  </li>
              </li>

          

             

              @endif
            
                    
                      @if (in_array('Management', $rank_names) || in_array('Directors', $rank_names)|| in_array('Super Admin', $role_names))
                      <li class="nav-header">
                          <span class="">{{ __('Business Settings') }}</span>
                      </li>
                      @php
                          $companies = App\Models\Company::where('type','!=','admin')->get();
                          $admin_company = App\Models\Company::where('type','admin')->get()->first();
                      @endphp
                      @if (Auth::user()->is_admin())
                          <li  class="{{ request()->routeIs('company-profile',$admin_company->id) ? 'active' : '' }}">
                              <a href="{{route('company-profile',$admin_company->id)}}"><i class="fas fa-cog"></i><span> {{ $admin_company->name }}</span> </a>
                          </li>
                      @endif
                      @if ($companies->count() >0)
                          @foreach ($companies as $company)
                              <li class="{{ request()->routeIs('company-profile',$company->id) ? 'active' : '' }}">
                                  <a href="{{route('company-profile',$company->id)}}"><i class="fas fa-cog"></i><span> {{ $company->name }}</span> </a>
                              </li>
                          @endforeach
                      @endif

                     
                      <li class="{{ request()->routeIs('companies.index') ? 'active' : '' }}">
                          <a href="{{route('companies.index')}}"><i class="fas fa-plus-circle"></i> <span>{{ __('Create new business') }}</span> </a>
                      </li>
                      @endif
                     
                      <li class="nav-header">
                          <span class="">{{ __('Profile Settings') }}</span>
                      </li>
                      <li class="{{ request()->routeIs('profile',Auth::user()->id) ? 'active' : '' }}">
                          <a href="{{route('profile',Auth::user()->id)}}"><i class="fas fa-user"></i> <span>{{ __('My Profile') }}</span> </a>
                      </li>
                      @if (in_array('Super Admin', $role_names))
                      <li  class="{{ request()->routeIs('audits.all') ? 'active' : '' }}">
                          <a href="{{route('audits.all')}}"><i class="fas fa-history"></i> <span>{{ __('Audits') }}</span> </a>
                      </li>
                      @endif
                      <li>
                          <a href="{{route('logout')}}"><i class="fas fa-sign-out-alt" ></i> <span>{{ __('Logout') }}</span> </a>
                      </li>
      </div>
      <!-- /.sidebar-nav -->
  </div>
  <!-- /.sidebar-content -->
</div>

</div>
