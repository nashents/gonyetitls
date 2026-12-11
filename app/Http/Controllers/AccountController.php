<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Support\Facades\Session;
use App\Http\Requests\StoreAccountRequest;
use App\Http\Requests\UpdateAccountRequest;

class AccountController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('accounts.index');
    }
    public function accountsReceivable()
    {
        // The old Accounts Receivable screen was an unfinished copy of Customer
        // Statements (empty component, unbalanced Blade); use the working page.
        return redirect()->route('customer_statements.index');
    }
    public function accountsPayable()
    {
        return view('accounts.payable');
    }
    public function tax()
    {
        return view('accounts.tax');
    }
    public function bulkCatchUp()
    {
        return view('accounts.bulk-catch-up');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreAccountRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreAccountRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Account  $account
     * @return \Illuminate\Http\Response
     */
    public function show(Account $account)
    {
        return view('accounts.show')->with('account',$account);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Account  $account
     * @return \Illuminate\Http\Response
     */
    public function edit(Account $account)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateAccountRequest  $request
     * @param  \App\Models\Account  $account
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateAccountRequest $request, Account $account)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Account  $account
     * @return \Illuminate\Http\Response
     */
    public function destroy(Account $account)
    {
        if ($account->is_locked || $account->isProtectedControl()) {
            Session::flash('error', \App\Support\Localization::msg('This account is a core system account required by the application and cannot be deleted.'));
            return redirect()->back();
        }

        // An account that has been used can't go: this used to delete every
        // bill with a line on it, wiping supplier bills (and leaving their
        // payments hanging) just to remove a chart-of-accounts entry.
        $inUse = $account->bill_expenses()->exists()
            || \App\Models\JournalEntryLine::where('account_id', $account->id)->exists()
            || \App\Models\Payment::where('account_id', $account->id)->exists();
        if ($inUse) {
            Session::flash('error', \App\Support\Localization::msg('Account :p1 has transactions (bills, payments or journal lines) and can\'t be deleted. Deactivate it instead.', ['p1' => $account->name]));
            return redirect()->back();
        }

        $account->delete();
        Session::flash('success',\App\Support\Localization::msg('Account Deleted Successfully'));
        return redirect()->back();
    }

    public function deactivate(Account $account)
    {
        if ($account->isProtectedControl()) {
            Session::flash('error', "\"{$account->name}\" is a protected control account and can't be changed.");
            return redirect()->back();
        }
        $account->status = 0;
        $account->update();
        Session::flash('success', \App\Support\Localization::msg('Account Deactivated Successfully'));
        return redirect()->back();
    }

    public function activate(Account $account)
    {
        if ($account->isProtectedControl()) {
            Session::flash('error', "\"{$account->name}\" is a protected control account and can't be changed.");
            return redirect()->back();
        }
        $account->status = 1;
        $account->update();
        Session::flash('success', \App\Support\Localization::msg('Account Activated Successfully'));
        return redirect()->back();
    }
}
