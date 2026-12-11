<?php

namespace App\Http\Controllers;

use App\Imports\BinsImport;
use App\Imports\RacksImport;
use App\Imports\TripsImport;
use App\Imports\TyresImport;
use Illuminate\Http\Request;
use App\Imports\AgentsImport;
use App\Imports\CargosImport;
use App\Imports\HorsesImport;
use App\Imports\BrokersImport;
use App\Imports\DriversImport;
use App\Imports\VendorsImport;
use App\Imports\TrailersImport;
use App\Imports\VehiclesImport;
use App\Exports\CompaniesImport;
use App\Imports\CountriesImport;
use App\Imports\CustomersImport;
use App\Imports\EmployeesImport;
use App\Imports\ProvincesImport;
use App\Imports\ConsigneesImport;
use App\Imports\ConsignorsImport;
use App\Imports\InventoriesImport;
use App\Exports\Templates\PeopleImportTemplate;
use App\Imports\DestinationsImport;
use App\Imports\BordersImport;
use App\Imports\ClearingAgentsImport;
use App\Imports\TransportersImport;
use App\Imports\LoadingPointsImport;
use App\Imports\EmployeesLeaveImport;
use App\Imports\OffloadingPointsImport;
use App\Imports\LocationsImport;
use App\Imports\RentalsImport;
use Illuminate\Support\Facades\Session;

class ImportsController extends Controller
{

    // Employees / Drivers templates are generated live so the Roles / Rank dropdowns match this system.
    public function downloadPeopleTemplate(string $type){
        abort_unless(in_array($type, PeopleImportTemplate::TYPES, true), 404);

        return (new PeopleImportTemplate($type))->download();
    }


    
    public function importEmployees(Request $request){
        $this->validate($request,[
            'file' => 'required'
        ]);
        $file = $request->file;
        ini_set('max_execution_time', 300);
        $import = new EmployeesImport;
        $import->import($file);
        Session::flash('success',\App\Support\Localization::msg('Employee(s) Imported Successfully!!'));
        return redirect()->back();
    }
    public function importRacks(Request $request){
        $this->validate($request,[
            'file' => 'required'
        ]);
        $file = $request->file;
        ini_set('max_execution_time', 300);
        $import = new RacksImport;
        $import->import($file);
        Session::flash('success',\App\Support\Localization::msg('Rack(s) Imported Successfully!!'));
        return redirect()->back();
    }
    public function importBins(Request $request){
        $this->validate($request,[
            'file' => 'required'
        ]);
        $file = $request->file;
        ini_set('max_execution_time', 300);
        $import = new BinsImport;
        $import->import($file);
        Session::flash('success',\App\Support\Localization::msg('Bin(s) Imported Successfully!!'));
        return redirect()->back();
    }

    public function importTrailers(Request $request){
        $this->validate($request,[
            'file' => 'required|file|mimes:xls,xlsx'
        ]);
        $file = $request->file;
        ini_set('max_execution_time', 300);
        $import = new TrailersImport;
        $import->import($file);
        Session::flash('success',\App\Support\Localization::msg('Trailer(s) Imported Successfully!!'));
        if (!empty($import->skippedForLimit)) {
            Session::flash('warning', implode(' ', $import->skippedForLimit));
        }
        return redirect()->back();
    }
   
    public function importTrips(Request $request){
        $this->validate($request,[
            'file' => 'required|file|mimes:xls,xlsx'
        ]);
        $file = $request->file;
        ini_set('max_execution_time', 300);
        $import = new TripsImport;
        $import->import($file);

        $skipped = $import->getSkippedRows();
        $warnings = $import->getWarnings();
        $created = collect($import->getCreated())
            ->map(fn ($names, $type) => count($names).' '.$type.'(s): '.implode(', ', $names))
            ->implode('; ');
        $created = $created ? ' New master data created - '.$created.'.' : '';
        $counts = count($import->getCreatedRows()).' trip(s) created, '.count($import->getUpdatedRows()).' updated.';
        if (!empty($skipped) || !empty($warnings)) {
            $line = fn ($rows) => collect($rows)->map(fn ($skip) => "{$skip['ref']}: {$skip['reason']}")->implode(' | ');
            Session::flash('warning', trim(
                $counts.' '
                .(empty($skipped) ? '' : count($skipped).' trip row(s) were skipped: '.$line($skipped).'. ')
                .(empty($warnings) ? '' : 'Imported with warnings: '.$line($warnings).'.')
                .$created
            ));
        } else {
            Session::flash('success','Trip(s) Imported Successfully!! '.$counts.$created);
        }
        return redirect()->back();
    }
   
    public function downloadEmployeesLeaveTemplate(Request $request){
        ini_set('max_execution_time', 300);
        $staffType = \App\Support\HrAccess::staffType($request->query('staff_type'));

        return (new \App\Exports\Templates\EmployeeLeaveImportTemplate($staffType))->download();
    }

    public function importEmployeesLeave(Request $request){
        $this->validate($request,[
            'file' => 'required|file|mimes:xls,xlsx'
        ]);
        $file = $request->file;
        ini_set('max_execution_time', 300);
        $import = new EmployeesLeaveImport;
        $import->import($file);

        $skipped = $import->getSkippedRows();
        if (!empty($skipped)) {
            $summary = collect($skipped)
                ->map(fn ($skip) => "Row {$skip['row']}: {$skip['reason']}")
                ->implode(' | ');
            Session::flash('warning', count($skipped).' row(s) were skipped: '.$summary);
        } else {
            Session::flash('success',\App\Support\Localization::msg('Employee Leave Data Imported Successfully!!'));
        }

        return redirect()->back();
    }

    public function importConsignees(Request $request){
        $this->validate($request,[
            'file' => 'required|file|mimes:xls,xlsx'
        ]);
        $file = $request->file;
        ini_set('max_execution_time', 300);
        $import = new ConsigneesImport;
        $import->import($file);
        Session::flash('success',\App\Support\Localization::msg('Consignees Imported Successfully!!'));
        return redirect()->back();
    }

    public function importConsignors(Request $request){
        $this->validate($request,[
            'file' => 'required|file|mimes:xls,xlsx'
        ]);
        ini_set('max_execution_time', 300);
        $import = new ConsignorsImport;
        $import->import($request->file);
        Session::flash('success',\App\Support\Localization::msg('Consignors Imported Successfully!!'));
        return redirect()->back();
    }

    public function importProvinces(Request $request){
        $this->validate($request,[
            'file' => 'required|file|mimes:xls,xlsx'
        ]);
        $file = $request->file;
        ini_set('max_execution_time', 300);
        $import = new ProvincesImport;
        $import->import($file);
        Session::flash('success',\App\Support\Localization::msg('Province(s) Imported Successfully!!'));
        return redirect()->back();
    }

 
 
    public function importTyres(Request $request){
        $this->validate($request,[
            'file' => 'required|file|mimes:xls,xlsx'
        ]);
        $file = $request->file;
        ini_set('max_execution_time', 300);
        $import = new TyresImport;
        $import->import($file);
        Session::flash('success',\App\Support\Localization::msg('Tyre(s) Imported Successfully!!'));
        return redirect()->back();
    }
    public function importCountries(Request $request){
        $this->validate($request,[
            'file' => 'required|file|mimes:xls,xlsx'
        ]);
        $file = $request->file;
        ini_set('max_execution_time', 300);
        $import = new CountriesImport;
        $import->import($file);
        Session::flash('success',\App\Support\Localization::msg('Countries Imported Successfully!!'));
        return redirect()->back();
    }
    public function importCargos(Request $request){
        $this->validate($request,[
            'file' => 'required|file|mimes:xls,xlsx'
        ]);
        $file = $request->file;
        ini_set('max_execution_time', 300);
        $import = new CargosImport;
        $import->import($file);
        Session::flash('success',\App\Support\Localization::msg('Cargo(s) Imported Successfully!!'));
        return redirect()->back();
    }
    public function importDestinations(Request $request){
        $this->validate($request,[
            'file' => 'required|file|mimes:xls,xlsx'
        ]);
        $file = $request->file;
        ini_set('max_execution_time', 300);
        $import = new DestinationsImport;
        $import->import($file);
        Session::flash('success',\App\Support\Localization::msg('Destination(s) Imported Successfully!!'));
        return redirect()->back();
    }
    public function importLoadingPoints(Request $request){
        $this->validate($request,[
            'file' => 'required|file|mimes:xls,xlsx'
        ]);
        $file = $request->file;
        ini_set('max_execution_time', 300);
        $import = new LoadingPointsImport;
        $import->import($file);
        Session::flash('success',\App\Support\Localization::msg('LoadingsPoint(s) Imported Successfully!!'));
        return redirect()->back();
    }
    public function importOffloadingPoints(Request $request){
        $this->validate($request,[
            'file' => 'required|file|mimes:xls,xlsx'
        ]);
        $file = $request->file;
        ini_set('max_execution_time', 300);
        $import = new OffloadingPointsImport;
        $import->import($file);
        Session::flash('success',\App\Support\Localization::msg('OffloadingsPoint(s) Imported Successfully!!'));
        return redirect()->back();
    }

    public function importVehicles(Request $request){
        $this->validate($request,[
            'file' => 'required|file|mimes:xls,xlsx'
        ]);
        $file = $request->file;
        ini_set('max_execution_time', 300);
        $import = new VehiclesImport;
        $import->import($file);
        Session::flash('success',\App\Support\Localization::msg('Vehicle(s) Imported Successfully!!'));
        if (!empty($import->skippedForLimit)) {
            Session::flash('warning', implode(' ', $import->skippedForLimit));
        }
        return redirect()->back();
    }
    public function importCustomers(Request $request){
        $this->validate($request,[
            'file' => 'required|file|mimes:xls,xlsx'
        ]);
        $file = $request->file;
        ini_set('max_execution_time', 300);
        $import = new CustomersImport;
        $import->import($file);
        Session::flash('success',\App\Support\Localization::msg('Customer(s) Imported Successfully!!'));
        return redirect()->back();
    }
    public function importBorders(Request $request){
        $this->validate($request,[
            'file' => 'required|file|mimes:xls,xlsx'
        ]);
        $file = $request->file;
        ini_set('max_execution_time', 300);
        $import = new BordersImport;
        $import->import($file);
        Session::flash('success',\App\Support\Localization::msg('Border(s) Imported Successfully!!'));
        return redirect()->back();
    }
    public function importClearingAgents(Request $request){
        $this->validate($request,[
            'file' => 'required|file|mimes:xls,xlsx',
            'border_ids' => 'nullable|array',
            'border_ids.*' => 'exists:borders,id',
        ]);
        $file = $request->file;
        ini_set('max_execution_time', 300);
        $import = new ClearingAgentsImport($request->input('border_ids', []));
        $import->import($file);
        Session::flash('success',\App\Support\Localization::msg('Clearing Agent(s) Imported Successfully!!'));
        return redirect()->back();
    }
    public function importAgents(Request $request){
        $this->validate($request,[
            'file' => 'required|file|mimes:xls,xlsx'
        ]);
        $file = $request->file;
        ini_set('max_execution_time', 300);
        $import = new AgentsImport;
        $import->import($file);
        Session::flash('success',\App\Support\Localization::msg('Agent(s) Imported Successfully!!'));
        return redirect()->back();
    }
    public function importTransporters(Request $request){
        $this->validate($request,[
            'file' => 'required|file|mimes:xls,xlsx'
        ]);
        $file = $request->file;
        ini_set('max_execution_time', 300);
        $import = new TransportersImport;
        $import->import($file);
        Session::flash('success',\App\Support\Localization::msg('Transporter(s) Imported Successfully!!'));
        return redirect()->back();
    }
    public function importHorses(Request $request){
        $this->validate($request,[
            'file' => 'required|file|mimes:xls,xlsx'
        ]);
        $file = $request->file;
        ini_set('max_execution_time', 300);
        $import = new HorsesImport;
        $import->import($file);
        Session::flash('success',\App\Support\Localization::msg('Horse(s) Imported Successfully!!'));
        if (!empty($import->skippedForLimit)) {
            Session::flash('warning', implode(' ', $import->skippedForLimit));
        }
        return redirect()->back();
    }
    public function importDrivers(Request $request){
        $this->validate($request,[
            'file' => 'required|file|mimes:xls,xlsx'
        ]);
        $file = $request->file;
        ini_set('max_execution_time', 300);
        $import = new DriversImport;
        $import->import($file);
        Session::flash('success',\App\Support\Localization::msg('Driver(s) Imported Successfully!!'));
        return redirect()->back();
    }
    public function importVendors(Request $request){
        $this->validate($request,[
            'file' => 'required|file|mimes:xls,xlsx'
        ]);
        $file = $request->file;
        ini_set('max_execution_time', 300);
        $import = new VendorsImport;
        $import->import($file);
        Session::flash('success',\App\Support\Localization::msg('Vendor(s) Imported Successfully!!'));
        return redirect()->back();
    }
    public function importBrokers(Request $request){
        $this->validate($request,[
            'file' => 'required|file|mimes:xls,xlsx'
        ]);
        $file = $request->file;
        ini_set('max_execution_time', 300);
        $import = new BrokersImport;
        $import->import($file);
        Session::flash('success',\App\Support\Localization::msg('Broker(s) Imported Successfully!!'));
        return redirect()->back();
    }
    public function importCompanies(Request $request){
        $this->validate($request,[
            'file' => 'required|file|mimes:xls,xlsx'
        ]);
        $file = $request->file;
        ini_set('max_execution_time', 300);
        $import = new CompaniesImport;
        $import->import($file);
        Session::flash('success',\App\Support\Localization::msg('Companies Imported Successfully!!'));
        return redirect()->back();
    }

    public function importLocations(Request $request){
        $this->validate($request,[
            'file' => 'required|file|mimes:xls,xlsx'
        ]);
        ini_set('max_execution_time', 300);
        $import = new LocationsImport;
        $import->import($request->file);
        Session::flash('success', \App\Support\Localization::msg('Worksite(s) Imported Successfully!! (:p1 created, :p2 updated)', ['p1' => $import->created, 'p2' => $import->updated]));
        $this->flashSkipped($import->skipped);
        return redirect()->back();
    }

    public function importRentals(Request $request){
        $this->validate($request,[
            'file' => 'required|file|mimes:xls,xlsx'
        ]);
        ini_set('max_execution_time', 300);
        $import = new RentalsImport;
        $import->import($request->file);
        Session::flash('success', \App\Support\Localization::msg('Rental(s) Imported Successfully!! (:p1 created)', ['p1' => $import->created]));
        $this->flashSkipped($import->skipped);
        return redirect()->back();
    }

    // Generated live: one column per allowance / deduction, employees without a salary pre-listed.
    public function downloadSalariesTemplate(){
        $this->authorize('create', \App\Models\Salary::class);

        return (new \App\Exports\Templates\SalariesImportTemplate)->download();
    }

    public function importSalaries(Request $request){
        $this->authorize('create', \App\Models\Salary::class);
        $this->validate($request,[
            'file' => 'required|file|mimes:xls,xlsx'
        ]);
        if (!$request->user()->employee?->company) {
            Session::flash('error', \App\Support\Localization::msg('Your user account is not linked to an employee record with a company, so salaries cannot be imported.'));
            return redirect()->back();
        }
        ini_set('max_execution_time', 300);
        $import = new \App\Imports\SalariesImport;
        $import->import($request->file);
        Session::flash('success', \App\Support\Localization::msg('Salaries Imported Successfully!! (:p1 created, :p2 updated)', ['p1' => $import->created, 'p2' => $import->updated]));

        $warnings = [];
        if (!empty($import->unknownColumns)) {
            $warnings[] = 'Column(s) not recognised and not imported: '.implode(', ', $import->unknownColumns).'. Add the earning / deduction in the system, then download a fresh template.';
        }
        if (!empty($import->skipped)) {
            $more = count($import->skipped) > 10 ? ' ... and '.(count($import->skipped) - 10).' more' : '';
            $warnings[] = count($import->skipped).' row(s) skipped: '.implode('; ', array_slice($import->skipped, 0, 10)).$more;
        }
        if (!empty($warnings)) {
            Session::flash('warning', implode(' | ', $warnings));
        }
        return redirect()->back();
    }

    private function flashSkipped(array $skipped){
        if (!empty($skipped)) {
            $more = count($skipped) > 10 ? ' ... and '.(count($skipped) - 10).' more' : '';
            Session::flash('warning', count($skipped).' row(s) skipped: '.implode('; ', array_slice($skipped, 0, 10)).$more);
        }
    }
}
