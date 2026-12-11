<style>
    .bg-black-300 {
    background-color: {{Auth::user()->company->color}};
    }
</style>
    @php
        $user = Auth::user();
    @endphp
<div class="left-sidebar fixed-sidebar bg-black-300 box-shadow tour-three">
    <div class="sidebar-content">
        <div class="user-info closed">
            <img src="{{ Auth::user()->profile_url }}" alt="{{Auth::user()->name}} {{Auth::user()->surname}}" class="img-circle profile-img" style="width: 90px; height:90px">
            <h6 class="title">{{Auth::user()->name}} {{Auth::user()->surname}}</h6>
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
                 <li class="nav-header">
                    <span class="">{{ __('Human Resource') }}</span>
                </li>
                <li class="has-children">
                    <a href="#"><i class="fas fa-cog"></i> <span>{{ __('Masters') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                    <ul class="child-nav">
                        <li class="{{ request()->routeIs('branches.index') ? 'active' : '' }}">
                            <a href="{{route('branches.index')}}"><i class="fas fa-list"></i> <span>{{ __('Branches') }}</span> </a>
                        </li>
                        @if ($user->is_admin())
                            <li class="{{ request()->routeIs('departments.index') ? 'active' : '' }}">
                                <a href="{{route('departments.index')}}"><i class="fas fa-list"></i> <span>{{ __('Departments') }}</span> </a>
                            </li>
                        @endif
                        <li class="{{ request()->routeIs('job_titles.index') ? 'active' : '' }}">
                            <a href="{{route('job_titles.index')}}"><i class="fas fa-list"></i> <span>{{ __('Job Titles') }}</span> </a>
                        </li>


                    </ul>
                </li>
                <li class="has-children">
                    <a href="#"><i class="fas fa-users"></i> <span>{{ __('Employees') }}</span> <i class="fas fa-angle-right arrow"></i></a>
                    <ul class="child-nav">
                        <li><a href="{{route('employees.create')}}" ><i class="fas fa-plus "></i> <span>{{ __('Create Employee') }}</span></a></li>
                        <li><a href="{{route('employees.index')}}"><i class="fas fa-list "></i> <span>{{ __('Manage Employees') }}</span></a></li>
                    </ul>
                </li>
                @php
                    $companies = App\Models\Company::where('type','!=','admin')->get();
                    $admin_company = App\Models\Company::where('type','admin')->get()->first();
                @endphp
                        <li class="nav-header">
                            <span class="">{{ __('Business Settings') }}</span>
                        </li>
                        @if ($companies->count() >0)
                            @foreach ($companies as $company)
                                <li class="{{ request()->routeIs('company-profile',$company->id) ? 'active' : '' }}">
                                    <a href="{{route('company-profile',$company->id)}}"><i class="fas fa-cog"></i><span> {{ $company->name }}</span> </a>
                                </li>
                            @endforeach
                        @endif

                        <li>
                            <a href="{{route('logout')}}"><i class="fas fa-sign-out-alt" ></i> <span>{{ __('Logout') }}</span> </a>
                        </li>
        </div>
        <!-- /.sidebar-nav -->
    </div>
    <!-- /.sidebar-content -->
</div>
