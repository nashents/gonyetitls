
  <style>
    .bg-black-300 {
    background-color: {{Auth::user()->company->color}};
    }
</style>

<div class="left-sidebar fixed-sidebar bg-black-300 box-shadow tour-three">
    <div class="sidebar-content">
        <div class="user-info closed">
            <img src="{{asset('images/uploads/'.Auth::user()->company->logo)}}" alt="{{Auth::user()->name}}" class="img-circle profile-img" style="width: 90px; height:90px">
            <h6 class="title">{{Auth::user()->name}}</h6>
            <small class="info">{{ __('Company') }}</small>
        </div>
        <!-- /.user-info -->

        <div class="sidebar-nav">
            <ul class="side-nav color-gray">
                <li class="nav-header">
                    <span class="">{{ __('Main Category') }}</span>
                </li>
                <li>
                    <a href="{{route('dashboard.index')}}"><i class="fas fa-tachometer-alt"></i> <span>{{ __('Dashboard') }}</span> </a>
                </li>
                @php
                $departments = Auth::user()->employee->departments;
                foreach($departments as $department){
                    $department_names[] = $department->name;
                }
                $roles = Auth::user()->roles;a
                foreach($roles as $role){
                    $role_names[] = $role->name;
                }
                @endphp
                @if (in_array('Admin', $role_names) || in_array('Super Admin', $role_names))
                <li class="nav-header">
                    <span class="">{{ __('Administration') }}</span>
                </li>
                @if (Auth::user()->is_admin())
                <li class="has-children">
                    <a href="#"><i class="fas fa-industry"></i> <span>{{ __('Companies') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                    <ul class="child-nav">
                        <li><a href="{{route('companies.index')}}" ><i class="fas fa-plus "></i> <span>{{ __('Create Company') }}</span></a></li>
                        <li><a href="{{route('companies.manage')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Companies') }}</span></a></li>
                    </ul>
                </li>
                @endif
                <li class="has-children">
                    <a href="#"><i class="fas fa-cog"></i> <span>{{ __('Masters') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                    <ul class="child-nav">

                        @if ((in_array('Admin', $role_names) && in_array('Human Resources', $department_names)) || in_array('Super Admin', $role_names))
                        <li>
                            <a href="{{route('branches.index')}}"><i class="fas fa-sitemap"></i> <span>{{ __('Branches') }}</span> </a>
                        </li>
                        <li>
                            <a href="{{route('departments.index')}}"><i class="far fa-building"></i> <span>{{ __('Departments') }}</span> </a>
                        </li>
                        <li>
                            <a href="{{route('job_titles.index')}}"><i class="far fa-file"></i> <span>{{ __('Job Titles') }}</span> </a>
                        </li>
                        <li>
                            <a href="{{route('leave_types.index')}}"><i class="fas fa-calendar"></i> <span>{{ __('Leave Types') }}</span> </a>
                        </li>
                        @endif
                        @if ((in_array('Admin', $role_names) && in_array('Transport & Logistics', $department_names)) || in_array('Super Admin', $role_names))
                        <li>
                            <a href="{{route('destinations.index')}}"><i class="fas fa-map-pin"></i> <span>{{ __('Destinations') }}</span> </a>
                        </li>
                        <li>
                            <a href="{{route('cargos.index')}}"><i class="fas fa-truck-loading"></i> <span>{{ __('Cargos') }}</span> </a>
                        </li>
                        <li>
                            <a href="{{route('countries.index')}}"><i class="fas fa-globe-africa"></i> <span>{{ __('Countries') }}</span> </a>
                        </li>
                        <li>
                            <a href="{{route('currencies.index')}}"><i class="far fa-money-bill-alt"></i> <span>{{ __('Currencies') }}</span> </a>
                        </li>
                        <li>
                            <a href="{{route('trip_types.index')}}"><i class="fas fa-road"></i> <span>{{ __('Trip Types') }}</span> </a>
                        </li>
                        <li>
                            <a href="{{route('vehicle_groups.index')}}"><i class="fas fa-truck"></i> <span>{{ __('Vehicle Groups') }}</span> </a>
                        </li>
                        <li>
                            <a href="{{route('vehicle_types.index')}}"><i class="fas fa-truck"></i> <span>{{ __('Vehicle Types') }}</span> </a>
                        </li>

                        <li>
                            <a href="{{route('vendor_types.index')}}"><i class="fas fa-user-friends"></i> <span>{{ __('Vendor Types') }}</span> </a>
                        </li>
                        @endif
                        @if ((in_array('Admin', $role_names) && in_array('Stores', $department_names)) || in_array('Super Admin', $role_names))
                        <li>
                            <a href="{{route('service_types.index')}}"><i class="fas fa-wrench"></i> <span>{{ __('Service Types') }}</span> </a>
                        </li>
                        {{-- <li>
                            <a href="{{route('brands.index')}}" ><i class="fas fa-list "></i> <span>Brands</span></a>
                        </li>
                        <li>
                            <a href="{{route('categories.index')}}" ><i class="fas fa-boxes "></i> <span>Categories</span></a>
                        </li>
                        <li>
                            <a href="{{route('stores.index')}}" ><i class="fas fa-warehouse "></i> <span>Stores</span></a>
                        </li>
                        <li>
                            <a href="{{route('attributes.index')}}" ><i class="fas fa-list "></i> <span>Attributes</span></a>
                        </li>
                        <li>
                            <a href="{{route('vehicle_makes.index')}}" ><i class="fas fa-truck "></i> <span>Vehicles</span></a>
                        </li> --}}
                        @endif
                    </ul>
                </li>
                @endif
                @if ((in_array('Admin', $role_names) && in_array('Transport & Logistics', $department_names)) || in_array('Super Admin', $role_names))
                <li class="has-children">
                    <a href="#"><i class="fas fa-handshake-slash"></i> <span>{{ __('Partners') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                    <ul class="child-nav">
                        <li><a href="{{route('brokers.index')}}"><i class="fas fa-user-friends"></i> <span>{{ __('Brokers') }}</span></a></li>
                        <li><a href="{{route('customers.index')}}" ><i class="fas fa-user-friends"></i> <span>{{ __('Customers') }}</span></a></li>
                        <li><a href="{{route('vendors.index')}}"><i class="fas fa-user-friends"></i> <span>{{ __('Vendors') }}</span></a></li>
                        <li class="has-children">
                            <a href="#"><i class="fas fa-line-chart"></i> <span>{{ __('Reports') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                            <ul class="child-nav">
                                <li><a href="{{route('brokers.reports')}}" ><i class="fas fa-info-circle "></i> <span>{{ __('Brokers') }}</span></a></li>
                                <li><a href="{{route('customers.reports')}}" ><i class="fas fa-info-circle "></i> <span>{{ __('Customers') }}</span></a></li>
                                <li><a href="{{route('vendors.reports')}}" ><i class="fas fa-info-circle "></i> <span>{{ __('Vendors') }}</span></a></li>
                            </ul>
                        </li>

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
                @if (in_array('Human Resources', $department_names) || in_array('Super Admin', $role_names))
                <li class="nav-header">
                    <span class="">{{ __('Human Resource') }}</span>
                </li>
                <li class="has-children">
                    <a href="#"><i class="fas fa-users"></i> <span>{{ __('Employees') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                    <ul class="child-nav">
                        <li><a href="{{route('employees.create')}}" ><i class="fas fa-user "></i> <span>{{ __('Employee') }}</span></a></li>
                        <li><a href="{{route('employees.index')}}"><i class="fas fa-list "></i> <span>{{ __('Manage Employees') }}</span></a></li>
                        <li><a href="{{route('employees.deleted')}}" ><i class="fas fa-trash "></i> <span>{{ __('Deleted Employees') }}</span></a></li>
                        <li><a href="{{route('drivers.create')}}" ><i class="fas fa-user "></i> <span>{{ __('Driver') }}</span></a></li>
                        <li><a href="{{route('drivers.index')}}"><i class="fas fa-list "></i> <span>{{ __('Manage Drivers') }}</span></a></li>
                        <li><a href="{{route('drivers.deleted')}}" ><i class="fas fa-trash "></i> <span>{{ __('Deleted Drivers') }}</span></a></li>
                        <li class="has-children">
                            <a href="#"><i class="fas fa-line-chart"></i> <span>{{ __('Reports') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                            <ul class="child-nav">
                                <li><a href="{{route('employees.reports')}}" ><i class="fas fa-info-circle "></i> <span>{{ __('Employees') }}</span></a></li>
                                <li><a href="{{route('drivers.reports')}}" ><i class="fas fa-info-circle "></i> <span>{{ __('Drivers') }}</span></a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                @endif
                <li class="has-children">
                    <a href="#"><i class="fas fa-calendar"></i> <span>{{ __('Leave Management') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                    <ul class="child-nav">
                        <li><a href="{{route('leaves.index')}}"><i class="fas fa-arrow-right "></i> <span>{{ __('My Applications') }}</span></a></li>

                        @if (in_array('HOD', $rank_names) || (in_array('Management', $rank_names) && in_array('Human Resources', $department_names)) || in_array('Super Admin', $role_names))
                        <li><a href="{{route('leaves.pending')}}"><i class="fas fa-clock-o "></i> <span>{{ __('Pending') }}</span></a></li>
                        <li><a href="{{route('leaves.approved')}}"><i class="fas fa-check "></i> <span>{{ __('Approved') }}</span></a></li>
                        <li><a href="{{route('leaves.rejected')}}"><i class="fas fa-ban "></i> <span>{{ __('Rejected') }}</span></a></li>
                        <li class="has-children">
                            <a href="#"><i class="fas fa-line-chart"></i> <span>{{ __('Reports') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                            <ul class="child-nav">
                                <li><a href="{{route('leaves.reports')}}" ><i class="fas fa-info-circle "></i> <span>{{ __('Applications') }}</span></a></li>
                            </ul>
                        </li>
                        @endif
                    </ul>
                </li>

                <li>
                    <a href="{{route('notices.index')}}"><i class="fas fa-bullhorn"></i> <span>{{ __('Notice') }}</span> </a>
                </li>
                <li>
                    <a href="{{route('emails.index')}}"><i class="fas fa-envelope"></i> <span>{{ __('E-Mail') }}</span> </a>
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
                $ranks = Auth::user()->employee->ranks;
                foreach($ranks as $rank){
                    $rank_names[] = $rank->name;
                }
                @endphp

                  @if (in_array('Super Admin', $role_names))
                <li class="nav-header">
                    <span class="">{{ __('Income & Expenses') }}</span>
                </li>
                <li>
                    <a href="{{route('cashflows.index')}}"><i class="fas fa-money-bill-wave"></i> <span>{{ __('Cashflow') }}</span> </a>
                </li>
                @endif

                    <li class="nav-header">
                        <span class="">{{ __('Transport & Logistics') }}</span>
                    </li>
                    @if (in_array('Transport & Logistics', $department_names) || in_array('Super Admin', $role_names))
                        <li class="has-children">
                            <a href="#"><i class="fas fa-truck"></i> <span>{{ __('Fleet Management') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                            <ul class="child-nav">
                                <li><a href="{{route('vehicles.create')}}" ><i class="fas fa-plus "></i> <span>{{ __('Vehicle') }}</span></a></li>
                                <li><a href="{{route('vehicles.index')}}"><i class="fas fa-list "></i> <span>{{ __('Manage Vehicles') }}</span></a></li>
                                <li><a href="{{route('trailers.index')}}" ><i class="fas fa-plus "></i> <span> {{ __('Trailers') }} </span></a></li>
                                <li><a href="{{route('trailers.manage')}}"><i class="fas fa-list "></i> <span>{{ __('Manage Trailers') }}</span></a></li>
                                <li><a href="{{route('assignments.index')}}"><i class="fas fa-tasks "></i> <span>{{ __('Assignments') }}</span></a></li>
                                <li class="has-children">
                                    <a href="#"><i class="fas fa-line-chart"></i> <span>{{ __('Reports') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                                    <ul class="child-nav">
                                        <li><a href="{{route('vehicles.reports')}}" ><i class="fas fa-info-circle "></i> <span>{{ __('Vehicles') }}</span></a></li>
                                        <li><a href="{{route('assignments.reports')}}" ><i class="fas fa-info-circle "></i> <span>{{ __('Assignments') }}</span></a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                    @endif
                    <li class="has-children">
                    <a href="#"><i class="fas fa-gas-pump"></i> <span>{{ __('Fuel Management') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                    <ul class="child-nav">
                        @php
                            $fuelsPendingCount = App\Models\Fuel::where('authorization','pending')
                            ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
                            $fuelsApprovedCount = App\Models\Fuel::where('authorization','approved')
                            ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
                        //  ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                        //  ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                            $fuelsRejectedCount = App\Models\Fuel::where('authorization','rejected')
                            ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
                            $fuelsDelectedCount = App\Models\Fuel::onlyTrashed()
                            ->whereDate('created_at', \Carbon\Carbon::today())->get()->count();
                         @endphp
                     @if (in_array('Transport & Logistics', $department_names) || in_array('Super Admin', $role_names))
                            <li class="has-children">
                                <a href="#"><span>{{ __('Fuel Orders') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                                <ul class="child-nav">
                                    <li><a href="{{route('fuels.index')}}" ><i class="fas fa-plus "></i> <span>{{ __('Create Order') }}</span></a></li>
                                    <li><a href="{{route('fuels.manage')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Orders') }}</span></a></li>
                                    @if (in_array('Management', $rank_names) || in_array('Super Admin', $role_names))
                                    <li><a href="{{route('fuels.pending')}}" ><i class="fas fa-clock-o "></i> <span>{{ __('Pending Orders') }}</span>
                                    @if ($fuelsPendingCount>0)
                                    <span class="label label-success ml-5">{{$fuelsPendingCount}}</span>
                                    @endif
                                    </a></li>
                                    <li><a href="{{route('fuels.approved')}}" ><i class="fas fa-check "></i> <span>{{ __('Approved Orders') }}</span>
                                    @if ($fuelsApprovedCount>0)
                                    <span class="label label-success ml-5">{{$fuelsApprovedCount}}</span>
                                    @endif
                                    </a></li>
                                    <li><a href="{{route('fuels.rejected')}}" ><i class="fas fa-ban "></i> <span>{{ __('Rejected Orders') }}</span>
                                    @if ($fuelsRejectedCount>0)
                                    <span class="label label-success ml-5">{{$fuelsRejectedCount}}</span>
                                    @endif
                                    </a></li>
                                    <li><a href="{{route('fuels.deleted')}}" ><i class="fas fa-trash "></i> <span>{{ __('Deleted Orders') }}</span>
                                    @if ($fuelsDelectedCount>0)
                                    <span class="label label-success ml-5">{{$fuelsDelectedCount}}</span>
                                    @endif
                                    </a></li>
                                    @endif
                                </ul>
                            </li>
                    @endif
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
                        @endphp
                        <li class="has-children">
                            <a href="#"><span>{{ __('Fuel Requisitions') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                            <ul class="child-nav">
                                <li><a href="{{route('fuel_requests.myrequests',Auth::user()->employee->id)}}" ><i class="fas fa-arrow-right "></i> <span>{{ __('My Requests') }}</span></a></li>
                                @if ( (in_array('Transport & Logistics', $department_names) && in_array('Management', $rank_names)) || in_array('Super Admin', $role_names))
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
                                <li><a href="{{route('fuel_requests.deleted')}}" ><i class="fas fa-trash "></i> <span>{{ __('Deleted Requests') }}</span>
                                    @if ($fuelRequesitionDelectedCount>0)
                                    <span class="label label-success ml-5">{{$fuelRequesitionDelectedCount}}</span>
                                    @endif
                                </a></li>
                                @endif
                            </ul>
                        </li>

                        <li class="has-children">
                            <a href="#"><span>{{ __('Fuel Allocations') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                            <ul class="child-nav">
                                @php
                                    $myAllocationCount = App\Models\Allocation::where('employee_id',Auth::user()->employee->id)
                                    ->where('created_at', '>', \Carbon\Carbon::now()->startOfWeek())
                                    ->where('created_at', '<', \Carbon\Carbon::now()->endOfWeek())->get()->count();
                                @endphp
                                <li><a href="{{route('allocations.myallocations',Auth::user()->employee->id)}}" ><i class="fas fa-arrow-right "></i> <span>{{ __('My Allocation') }}</span>
                                    @if ($myAllocationCount>0)
                                    <span class="label label-success ml-5">{{$myAllocationCount}}</span>
                                    @endif
                                </a></li>

                                @if ((in_array('Transport & Logistcs', $role_names) && in_array('Admin', $role_names)) || in_array('Super Admin', $role_names))
                                    <li><a href="{{route('allocations.index')}}" ><i class="fas fa-plus "></i> <span>{{ __('Create Allocation') }}</span></a></li>
                                    <li><a href="{{route('allocations.manage')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Allocations') }}</span></a></li>
                                    <li><a href="{{route('allocations.deleted')}}" ><i class="fas fa-trash "></i> <span>{{ __('Deleted Allocations') }}</span></a></li>
                                @endif
                            </ul>
                        </li>
                        @if (in_array('Transport & Logistics', $department_names) || in_array('Super Admin', $role_names))
                        <li class="has-children">
                            <a href="#"><span>{{ __('Fuel Suppliers') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                            <ul class="child-nav">
                                <li><a href="{{route('containers.index')}}" ><i class="fas fa-plus "></i> <span>{{ __('Create Supplier') }}</span></a></li>
                                <li><a href="{{route('containers.manage')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage Suppliers') }}</span></a></li>
                                <li><a href="{{route('containers.deleted')}}" ><i class="fas fa-trash "></i> <span>{{ __('Deleted Suppliers') }}</span></a></li>
                            </ul>
                        </li>
                        <li class="has-children">
                            <a href="#"><i class="fas fa-line-chart"></i> <span>{{ __('Reports') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                            <ul class="child-nav">
                                <li><a href="{{route('allocations.reports')}}" ><i class="fas fa-info-circle "></i> <span>{{ __('Allocations') }}</span></a></li>
                                <li><a href="{{route('fuel_requests.reports')}}" ><i class="fas fa-info-circle "></i> <span>{{ __('Fuel Requests') }}</span></a></li>
                                <li><a href="{{route('containers.reports')}}" ><i class="fas fa-info-circle "></i> <span>{{ __('Containers') }}</span></a></li>
                            </ul>
                        </li>
                        @endif
                        </ul>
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
                        @endphp
                    <li class="has-children">
                         <a href="#"><i class="fas fa-road"></i> <span>{{ __('Trip Management') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                        <ul class="child-nav">
                            <li class="has-children">
                                <a href="#"><i class="fas fa-cog"></i> <span>{{ __('Master') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                                <ul class="child-nav">
                                    <li><a href="{{route('expenses.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Expenses') }}</span></a></li>
                                    <li class="has-children">
                                        <a href="#"><i class="fas fa-map"></i> <span>{{ __('Points') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                                        <ul class="child-nav">
                                            <li><a href="{{route('loading_points.index')}}" ><i class="fas fa-map-marker"></i> <span>{{ __('Loading Points') }}</span></a></li>
                                            <li><a href="{{route('offloading_points.index')}}" ><i class="fas fa-map-marker "></i> <span>{{ __('Offloading Points') }}</span></a></li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>
                            <li class="has-children">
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
                            @endphp
                            <li><a href="{{route('trips.create')}}" ><i class="fas fa-plus "></i> <span>{{ __('Create') }}</span></a></li>
                            <li><a href="{{route('trips.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Manage') }}</span></a></li>
                            @if (in_array('Management', $rank_names) || in_array('Super Admin', $role_names))
                            <li><a href="{{route('trips.pending')}}" ><i class="fas fa-clock-o "></i> <span>{{ __('Pending') }}</span>
                            @if ($tripsPendingCount>0)
                            <span class="label label-success ml-5">{{$tripsPendingCount}}</span>
                            @endif
                            </a></li>
                            <li><a href="{{route('trips.approved')}}" ><i class="fas fa-check "></i> <span>{{ __('Approved') }}</span>
                                @if ($tripsApprovedCount>0)
                                <span class="label label-success ml-5">{{$tripsApprovedCount}}</span>
                                @endif
                            </a></li>
                            <li><a href="{{route('trips.rejected')}}" ><i class="fas fa-ban "></i> <span>{{ __('Rejected') }}</span>
                                @if ($tripsRejectedCount>0)
                                <span class="label label-success ml-5">{{$tripsRejectedCount}}</span>
                                @endif
                            </a></li>
                            <li><a href="{{route('trips.deleted')}}" ><i class="fas fa-trash "></i> <span>{{ __('Deleted') }}</span>
                            @if ($tripsDelectedCount>0)
                            <span class="label label-success ml-5">{{$tripsDelectedCount}}</span>
                            @endif
                            </a></li>
                            @endif
                            <li><a href="{{route('transport_orders.index')}}" ><i class="fas fa-list "></i> <span>{{ __('Transportation Orders') }}</span>
                                @if ($transportOrdersCount>0)
                                <span class="label label-success ml-5">{{$transportOrdersCount}}</span>
                                @endif
                            </a>
                            </li>

                                </ul>
                            </li>
                            <li class="has-children">
                                <a href="#"><i class="fas fa-file"></i> <span>{{ __('Quotations') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                                <ul class="child-nav">
                                    <li><a href="{{route('quotations.index')}}" ><i class="fas fa-plus "></i> <span>{{ __('Create Quotation') }}</span></a></li>
                                    <li><a href="{{route('quotations.deleted')}}" ><i class="fas fa-trash "></i> <span>{{ __('Deleted Quotations') }}</span></a></li>
                                </ul>
                            </li>
                            {{-- <li class="has-children">
                                <a href="#"><i class="fas fa-file"></i> <span>Invoices</span> <i class="fas fa-angle-right arrow"></i></a>
                                <ul class="child-nav">
                                    <li><a href="{{route('invoices.index')}}" ><i class="fas fa-plus "></i> <span>Create Invoice</span></a></li>
                                    <li><a href="{{route('invoices.deleted')}}" ><i class="fas fa-trash "></i> <span>Deleted Invoices</span></a></li>
                                </ul>
                            </li> --}}
                            <li class="has-children">
                                <a href="#"><i class="fas fa-line-chart"></i> <span>{{ __('Reports') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                                <ul class="child-nav">
                                    <li><a href="{{route('trips.reports')}}" ><i class="fas fa-info-circle "></i> <span>{{ __('Trips') }}</span></a></li>
                                    <li><a href="#" ><i class="fas fa-info-circle "></i> <span>{{ __('Quotations') }}</span></a></li>
                                    <li><a href="#" ><i class="fas fa-info-circle "></i> <span>{{ __('Invoices') }}</span></a></li>
                                </ul>
                            </li>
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
                        @endphp
                 @if (in_array('Stores', $department_names)|| in_array('Super Admin', $role_names))
                    {{-- <li class="has-children">
                        <a href="#"><i class="fas fa-ring"></i> <span>Tyre Management</span> <i class="fas fa-angle-right arrow"></i></a>
                        <ul class="child-nav">
                            <li><a href="{{route('tyres.create')}}" ><i class="fas fa-plus "></i> <span>Purchase & Fitment</span></a></li>
                            <li><a href="{{route('tyres.index')}}" ><i class="fas fa-list "></i> <span>Manage Purchases</span></a></li>
                            <li><a href="{{route('tyres.create')}}" ><i class="fas fa-plus "></i> <span>Unassigned</span></a></li>
                            <li><a href="{{route('tyres.all')}}" ><i class="fas fa-plus "></i> <span>All Tyres</span></a></li>
                            <li><a href="{{route('tyres.create')}}" ><i class="fas fa-wrench "></i><i class="fas fa-ring"></i><span>Retreads</span></a></li>
                        </ul>
                    </li> --}}
                    {{-- <li class="nav-header">
                        <span class="">Inventory Management</span>
                    </li>
                        <li class="has-children">
                            <a href="#"><i class="fas fa-boxes"></i> <span>Products</span> <i class="fas fa-angle-right arrow"></i></a>
                            <ul class="child-nav">
                                <li><a href="{{route('products.index')}}" ><i class="fas fa-plus "></i> <span>Create</span></a></li>
                                <li><a href="{{route('products.manage')}}" ><i class="fas fa-list "></i> <span>Manage Products</span></a></li>
                            </ul>
                        </li>
                        <li class="has-children">
                            <a href="#"><i class="fas fa-hand-holding-usd"></i> <span>Purchase</span> <i class="fas fa-angle-right arrow"></i></a>
                            <ul class="child-nav">
                                <li><a href="{{route('products.index')}}" ><i class="fas fa-plus "></i> <span>Purchase</span></a></li>
                            </ul>
                        </li>
                        <li class="has-children">
                            <a href="#"><i class="fas fa-line-chart"></i> <span>Stocks</span> <i class="fas fa-angle-right arrow"></i></a>
                            <ul class="child-nav">
                                <li><a href="{{route('stocks.create')}}" ><i class="fas fa-list "></i> <span>Opening Stock</span></a></li>
                                <li><a href="{{route('stocks.index')}}" ><i class="fas fa-list "></i> <span>Closing Stock</span></a></li>
                            </ul>
                        </li>
                        <li class="has-children">
                            <a href="#"><i class="fas fa-cart-plus"></i> <span>Orders</span> <i class="fas fa-angle-right arrow"></i></a>
                            <ul class="child-nav">
                                <li><a href="{{route('orders.create')}}" ><i class="fas fa-plus "></i> <span>Create</span></a></li>
                                <li><a href="{{route('orders.index')}}" ><i class="fas fa-list "></i> <span>Manage Orders</span></a></li>
                            </ul>
                        </li> --}}
                @endif
                        <li class="nav-header">
                            <span class="">{{ __('Account') }}</span>
                        </li>
                        @if (in_array('Super Admin', $role_names))
                        <li>
                            @if (isset(Auth::user()->company))
                            <a href="{{route('company-profile',Auth::user()->company->id)}}"><i class="fas fa-info-circle"></i> <span>{{ __('Company Profile') }}</span> </a>
                            @elseif(Auth::user()->employee->company)
                            <a href="{{route('company-profile',Auth::user()->employee->company->id)}}"><i class="fas fa-info-circle"></i> <span>{{ __('Company Profile') }}</span> </a>
                            @endif

                        </li>
                        @endif
                        <li>
                            <a href="{{route('profile',Auth::user()->id)}}"><i class="fas fa-user"></i> <span>{{ __('Profile') }}</span> </a>
                        </li>
                        <li>
                            <a href="{{route('logout')}}"><i class="fas fa-sign-out-alt" ></i> <span>{{ __('Logout') }}</span> </a>
                        </li>
        </div>
        <!-- /.sidebar-nav -->
    </div>
    <!-- /.sidebar-content -->
</div>
