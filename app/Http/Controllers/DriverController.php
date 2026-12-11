<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class DriverController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('drivers.index');
    }
    public function trips(Driver $driver)
    {
        $this->authorizeOwnDriverRecords($driver);
        return view('drivers.trips',[
            'driver' => $driver
        ]);
    }
    public function recoveries(Driver $driver)
    {
        $this->authorizeOwnDriverRecords($driver);
        return view('drivers.recoveries',[
            'driver' => $driver
        ]);
    }
    public function inspections(Driver $driver)
    {
        $this->authorizeOwnDriverRecords($driver);
        return view('drivers.inspections',[
            'driver' => $driver
        ]);
    }
    public function breakdowns(Driver $driver)
    {
        $this->authorizeOwnDriverRecords($driver);
        return view('drivers.breakdowns',[
            'driver' => $driver
        ]);
    }

    public function age()
    {
        return view('drivers.age');
    }
    public function performance()
    {
        return view('drivers.performance');
    }

    public function archived()
    {
        return view('drivers.archived');
    }

    public function reports(){
        return view('drivers.reports');
    }

    public function deleted()
    {
        return view('drivers.deleted');
    }

    public function archive($id){
        $driver = Driver::find($id);
        $employee = $driver->employee;
        if(isset($employee)){
            $employee->archive = 1;
            $employee->status = 0;
            $employee->update();
        }
        $driver->archive = 1;
        $driver->status = 0;
        $driver->update();
        Session::flash('success',\App\Support\Localization::msg('Driver Archived Successfully!!'));
        return redirect(route('drivers.archived'));
    }

    public function deactivate(Driver $driver){
        $employee = $driver->employee;
        if(isset($employee)){
            $employee->status = 0;
            $employee->update();
        }
        $driver->status = 0 ;
        $driver->deactivated_at = now();
        $driver->update();
        Session::flash('success',\App\Support\Localization::msg('Driver Successfully Deactivated'));
        return redirect(route('drivers.index'));
    }

    public function activate(Driver $driver){
        $employee = $driver->employee;
        if(isset($employee)){
            $employee->status = 1;
            $employee->update();
        }
        $driver->status = 1 ;
        $driver->deactivated_at = null;
        $driver->update();
        Session::flash('success',\App\Support\Localization::msg('Driver Successfully Activated'));
        return redirect(route('drivers.index'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('drivers.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Driver  $driver
     * @return \Illuminate\Http\Response
     */
    public function show(Driver $driver)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Driver  $driver
     * @return \Illuminate\Http\Response
     */
    public function edit(Driver $driver)
    {
        return view('drivers.edit')->with('driver',$driver);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Driver  $driver
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Driver $driver)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Driver  $driver
     * @return \Illuminate\Http\Response
     */
    public function destroy(Driver $driver)
    {
        $employee = $driver->employee;
      
        if ($employee) {
            $user = $employee->user;
            if ($user) {
                $user->delete();
            }
            $employee->delete();
        }
        $driver->delete();
        Session::flash('success',\App\Support\Localization::msg('Driver Deleted Successfully!!'));
        return redirect()->back();

    }

    /**
     * A logged-in driver may only open their own trips/inspections/breakdowns/recoveries
     * pages; changing the driver id in the URL must not show another driver's records.
     * Users who are not drivers (managers, HR, ops) and admins can still view any driver.
     */
    private function authorizeOwnDriverRecords(Driver $driver): void
    {
        $user = Auth::user();
        if (!$user || $user->is_admin) {
            return;
        }

        $ownDriver = $user->driver ?? optional($user->employee)->driver;
        if ($ownDriver && (int) $ownDriver->id !== (int) $driver->id) {
            abort(403, 'You can only view your own records.');
        }
    }
}
