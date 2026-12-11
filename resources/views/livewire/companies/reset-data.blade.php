<div>
    <div class="alert alert-danger">
        <strong><i class="fa fa-exclamation-triangle"></i> {{ __('Start Afresh - Wipe Captured Data') }}</strong>
        <p class="mb-0 mt-5">
            {{ __('This permanently deletes') }} <strong>{{ __('all transactional/captured data system-wide') }}</strong> - trips, invoices,
            quotations, receipts, payments, journal entries, bank statements, attendance, payroll, SHEQ records,
            inventory movements, tickets, and similar activity - across the whole system, not just one company.
        </p>
        <p class="mb-0 mt-5">
            {{ __('Base modules are') }} <strong>{{ __('not') }}</strong> touched: vehicles, trailers, horses, drivers, employees, customers,
            vendors, consignees, loading/offloading points, destinations, and all configuration/lookup data (roles,
            chart of accounts, vehicle/trailer types, currencies, etc.).
        </p>
        <p class="mb-0 mt-5">
            {{ __('The chart of accounts, bank accounts, and similar master records are kept, but their') }} <strong>{{ __('stored balances are reset to 0') }}</strong> {{ __('(e.g. account/bank balances, fuel balances, tyre balances) since the transactions behind those balances are being wiped.') }}
        </p>
        <p class="mb-0 mt-5">
            The dashboard's cached KPIs (revenue, pending authorizations, fuel stock, etc.) are also cleared so the
            dashboard reflects the reset immediately instead of showing stale figures for up to 10 minutes.
        </p>
        <p class="mb-0 mt-5"><strong>{{ __('This action cannot be undone. Take a database backup before proceeding.') }}</strong></p>
    </div>

    <div class="checkbox" style="margin-bottom:15px;">
        <label>
            <input type="checkbox" wire:model="employeesOnly">
            <strong>{{ __('Truncate everything except employees') }}</strong>
            <span class="text-muted">{{ __('- return the system to its initial-deployment (seeded) state, keeping only the existing employees and their logins, so master data can be pulled fresh from Sage') }}</span>
        </label>
    </div>

    @if ($employeesOnly)
        <div class="alert alert-danger">
            <strong><i class="fa fa-exclamation-triangle"></i> {{ __('Keep Employees Only') }}</strong>
            <p class="mb-0 mt-5">
                {{ __('The system goes back to how it was') }} <strong>{{ __('straight after initial deployment') }}</strong>{{ __(': on top of the captured data above,') }} <strong>{{ __('all master data is wiped') }}</strong> - fleet, customers, vendors, transporters,
                consignees, brokers, products, stores, inventory, routes and locations. Pull them again from Sage
                (Integrations) afterwards.
            </p>
            <p class="mb-0 mt-5">
                {{ __('Seeded reference data (chart of accounts, expenses, taxes, vehicle/trailer/horse types, cargos, checklists, payment methods, ...) is') }} <strong>{{ __('wiped and re-seeded') }}</strong>{{ __(', so anything added to those lists after deployment is removed and the deployment defaults come back.') }}
            </p>
            <p class="mb-0 mt-5">
                {{ __('Employees, their driver profiles and') }} <strong>{{ __('all user logins/roles are kept') }}</strong>, together with the
                setup listed below. HR documents are kept; all other uploaded documents are removed. Sage links are
                cleared except the employee links, so the Sage pull creates fresh records.
            </p>
            <details class="mt-5">
                <summary><strong>{{ __('What is kept') }}</strong></summary>
                @foreach ($keepGroups as $group => $tables)
                    <div class="mt-5"><strong>{{ $group }}:</strong> <span class="text-muted">{{ implode(', ', $tables) }}</span></div>
                @endforeach
            </details>
        </div>
    @endif

    @if ($done)
        <div class="alert alert-success">
            <strong><i class="fa fa-check"></i> {{ __('Reset complete.') }}</strong> {{ __('Summary below and in storage/logs/laravel.log.') }}
        </div>
        <div class="panel-body p-0" style="overflow-x:auto; max-height: 300px; overflow-y: auto;">
            <table class="table table-striped table-bordered table-sm">
                <thead>
                    <tr><th>{{ __('Table') }}</th><th>{{ __('Result') }}</th></tr>
                </thead>
                <tbody>
                    @foreach ($results as $table => $result)
                        <tr>
                            <td>{{ $table }}</td>
                            <td class="{{ str_starts_with($result, 'FAILED') ? 'text-danger' : 'text-success' }}">{{ $result }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <hr>
    @endif

    @if (!empty($unclassified))
        <div class="alert alert-warning">
            <strong>{{ __('Note:') }}</strong> the tables below have data but aren't classified as either "wipe" or "keep" yet, so they were left untouched. Ask a developer to review them if they should be included.
            <ul class="mb-0">
                @foreach ($unclassified as $table => $count)
                    <li>{{ $table }}: {{ $count }} rows</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($total === 0 && empty($balances) && empty($links))
        <div class="alert alert-info">{{ __('There is currently no captured data or non-zero balances to reset.') }}</div>
    @else
        @if ($total > 0)
            <div class="panel-heading" style="padding-left:0;">
                <strong>{{ $total }}</strong> {{ __('rows across') }} {{ count($preview) }} modules will be deleted:
            </div>
            <div class="panel-body p-0" style="overflow-x:auto; max-height: 350px; overflow-y: auto;">
                @foreach ($preview as $group => $data)
                    <details class="mb-10">
                        <summary><strong>{{ $group }}</strong> ({{ $data['total'] }} rows)</summary>
                        <table class="table table-striped table-bordered table-sm">
                            <tbody>
                                @foreach ($data['tables'] as $table => $count)
                                    <tr><td>{{ $table }}</td><td class="w-10">{{ $count }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </details>
                @endforeach
            </div>
        @endif

        @if (!empty($partial))
            <div class="panel-heading" style="padding-left:0;">
                {{ __('These shared tables are only partly cleared (employee rows are kept):') }}
            </div>
            <div class="panel-body p-0">
                <table class="table table-striped table-bordered table-sm">
                    <tbody>
                        @foreach ($partial as $table => $count)
                            <tr><td>{{ $table }}</td><td class="w-10">{{ $count }} row(s) deleted</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if (!empty($links))
            <div class="panel-heading" style="padding-left:0;">
                {{ __('These kept rows point at wiped records and will be unlinked (set to empty):') }}
            </div>
            <div class="panel-body p-0">
                <table class="table table-striped table-bordered table-sm">
                    <tbody>
                        @foreach ($links as $column => $count)
                            <tr><td>{{ $column }}</td><td class="w-10">{{ $count }} row(s)</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if (!empty($balances))
            <div class="panel-heading" style="padding-left:0;">
                {{ __('These stored balances will be reset to 0 (rows are kept, only the balance changes):') }}
            </div>
            <div class="panel-body p-0" style="overflow-x:auto; max-height: 200px; overflow-y: auto;">
                <table class="table table-striped table-bordered table-sm">
                    <tbody>
                        @foreach ($balances as $column => $count)
                            <tr><td>{{ $column }}</td><td class="w-10">{{ $count }} row(s)</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <hr>

        <form wire:submit.prevent="runReset">
            <div class="form-group">
                <label for="confirmText">{{ __('Type') }} <strong>{{ $this->confirmWord }}</strong> {{ __('to confirm you want to permanently delete the data (and zero the balances) above') }}</label>
                <input type="text" id="confirmText" class="form-control" wire:model.defer="confirmText" autocomplete="off">
                @error('confirmText') <span class="text-danger error">{{ $message }}</span> @enderror
            </div>
            <div class="btn-group" role="group" style="float:right;">
                <button type="button" class="btn bg-gray btn-wide btn-rounded" wire:click="loadPreview">
                    <i class="fa fa-refresh"></i> {{ __('Refresh') }}
                </button>
                <button type="submit" class="btn btn-danger btn-wide btn-rounded">
                    <i class="fa fa-trash"></i> {{ $employeesOnly ? 'Wipe Everything Except Employees' : 'Permanently Wipe Data' }}
                </button>
            </div>
            <br><br>
        </form>
    @endif
</div>
