<div>
    <style>
        /* Too many tabs to fit on one row: keep them on one line and scroll sideways */
        .business-settings-tabs { overflow-x: auto; overflow-y: hidden; -webkit-overflow-scrolling: touch; scrollbar-width: thin; border-bottom: 1px solid #ddd; }
        .business-settings-tabs::-webkit-scrollbar { height: 6px; }
        .business-settings-tabs::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 3px; }
        .business-settings-tabs > .nav-tabs { display: flex; flex-wrap: nowrap; border-bottom: 0; }
        .business-settings-tabs > .nav-tabs > li { float: none; flex: 0 0 auto; margin-bottom: 0; }
        .business-settings-tabs > .nav-tabs > li > a { white-space: nowrap; margin-bottom: 0; }
        .business-settings-tabs > .nav-tabs > li > a select { min-width: 180px; }
    </style>
    <div class="business-settings-tabs">
    <ul class="nav nav-tabs" role="tablist">
        @if (Auth::user()->is_admin())
            <li role="presentation" class="active">
                <a href="#personal" aria-controls="personal" role="tab" data-toggle="tab">
                <select class="form-control"
                        wire:model.live="company_id">
                    @foreach($companies as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->name }}
                        </option>
                    @endforeach
                </select>
                </a>
            </li>
        @else
            <li role="presentation" class="active"><a href="#personal" aria-controls="personal" role="tab" data-toggle="tab">
            {{$company->name}} Details</a></li>
        @endif
        
            
        <li role="presentation"><a href="#hr" aria-controls="hr" role="tab" data-toggle="tab">{{ __('HR') }}</a></li>
        <li role="presentation"><a href="#invoices" aria-controls="invoices" role="tab" data-toggle="tab">{{ __('Invoices & Quotations') }}</a></li>
        <li role="presentation"><a href="#dates" aria-controls="dates" role="tab" data-toggle="tab">{{ __('Dates & Currencies') }}</a></li>
        <li role="presentation"><a href="#documents" aria-controls="documents" role="tab" data-toggle="tab">{{ __('Documents') }}</a></li>
        <li role="presentation"><a href="#bank_accounts" aria-controls="bank_accounts" role="tab" data-toggle="tab">{{ __('Bank Accounts') }}</a></li>
        <li role="presentation"><a href="#notifications" aria-controls="notifications" role="tab" data-toggle="tab">{{ __('Notifications') }}</a></li>
        @if (Auth::user()->is_admin())
            <li role="presentation"><a href="#modules" aria-controls="modules" role="tab" data-toggle="tab">{{ __('Modules') }}</a></li>
        @endif
        <li role="presentation"><a href="#settings" aria-controls="settings" role="tab" data-toggle="tab">{{ __('Settings') }}</a></li>
        <li role="presentation"><a href="#budgets" aria-controls="budgtes" role="tab" data-toggle="tab">{{ __('Budgets') }}</a></li>
        @if (App\Models\DataBackup::userCanManage(Auth::user()))
            <li role="presentation"><a href="#backup" aria-controls="backup" role="tab" data-toggle="tab">{{ __('Backup') }}</a></li>
        @endif
        @if (Auth::user()->is_admin())
                <li role="presentation"><a href="#integrations" aria-controls="integrations" role="tab" data-toggle="tab">{{ __('Integrations') }}</a></li>
                <li role="presentation"><a href="#reset-data" aria-controls="reset-data" role="tab" data-toggle="tab">{{ __('Data Reset') }}</a></li>
                <li role="presentation"><a href="#fix-trip-expense-dates" aria-controls="fix-trip-expense-dates" role="tab" data-toggle="tab">{{ __('Fix Trip Expense Dates') }}</a></li>
                <li role="presentation"><a href="#fix-fuel-order-bills" aria-controls="fix-fuel-order-bills" role="tab" data-toggle="tab">{{ __('Fix Fuel Order Bills') }}</a></li>
        @endif
    </ul>
    </div>
    <div class="tab-content bg-white p-15">
        <div role="tabpanel" class="tab-pane active" id="personal">
            <form wire:submit.prevent="update()">
                <div class="form-group">
                    <label for="name">{{ __('Company Name') }}<span class="required" style="color: red">*</span></label>
                    <input type="text" class="form-control" wire:model.debounce.300ms="name" required>
                    @error('name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">Email<span class="required" style="color: red">*</span></label>
                                <input type="email" class="form-control"  wire:model.debounce.300ms="email" placeholder="{{ __('Email used to receive emails') }}" required>
                                @error('email') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div> 
                            <div class="form-group">
                                <label for="email">{{ __('2nd Email') }}</label>
                                <input type="email" class="form-control"  wire:model.debounce.300ms="second_email" placeholder="{{ __('2nd Email') }}" >
                                @error('second_email') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div> 
                            <div class="form-group">
                                <label for="email">{{ __('3rd Email') }}</label>
                                <input type="email" class="form-control"  wire:model.debounce.300ms="third_email" placeholder="{{ __('3rd Email') }}" >
                                @error('third_email') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div> 
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="phonenumber">{{ __('Phonenumber') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="phonenumber" required>
                                @error('phonenumber') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label for="phonenumber">{{ __('2nd Phonenumber') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="second_phonenumber" placeholder="{{ __('2nd Phonenumber') }}">
                                @error('second_phonenumber') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label for="phonenumber">{{ __('3rd Phonenumber') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="third_phonenumber" placeholder="{{ __('3rd Phonenumber') }}">
                                @error('third_phonenumber') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Country') }}</label>
                                <input type="text" class="form-control"  wire:model.debounce.300ms="country" >
                                @error('country') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div> 
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="city">{{ __('City/Town') }}</label>
                                <input type="text" class="form-control"  wire:model.debounce.300ms="city" >
                             @error('city') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="suburb">{{ __('Suburb') }}</label>
                                <input type="text" class="form-control"  wire:model.debounce.300ms="suburb">
                                @error('suburb') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="street_address">{{ __('Street Address') }}</label>
                                <input type="text" class="form-control"  wire:model.debounce.300ms="street_address">
                                @error('street_address') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>  
                    <div class="row">
                        <div class="col-md-4">
                            <label for="one" class="radio-label">{{ __('Vat Number') }}</label>
                            <input type="text" class="form-control"  wire:model.debounce.300ms="vat_number" placeholder="{{ __('Enter VAT Number') }}">
                            @error('vat_number') <span class="text-danger error">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-md-4">
                            <label for="one" class="radio-label">{{ __('TIN Number') }}</label>
                            <input type="text" class="form-control"  wire:model.debounce.300ms="tin_number" placeholder="{{ __('Enter TIN Number') }}" >
                            @error('tin_number') <span class="text-danger error">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-md-4">
                            <label for="one" class="radio-label">{{ __('Vendor Number') }}</label>
                            <input type="text" class="form-control"  wire:model.debounce.300ms="vendor_number" placeholder="{{ __('Enter Vendor Number') }}" >
                            @error('vendor_number') <span class="text-danger error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="row" style="margin-top:15px;">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="company_locale"><i class="fa fa-language"></i> {{ __('Default Language') }}</label>
                                <select id="company_locale" class="form-control" wire:model.defer="locale">
                                    @foreach (\App\Support\Localization::supported() as $code => $lang)
                                        <option value="{{ $code === 'en' ? '' : $code }}">{{ $lang['native'] }}{{ $lang['native'] !== $lang['name'] ? ' ('.$lang['name'].')' : '' }}</option>
                                    @endforeach
                                </select>
                                <small style="color:#555;">{{ __('Used by everyone in the company unless they pick their own language from the top bar.') }}</small>
                                @error('locale') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="btn-group" role="group" style="float: right;">
                        <button type="submit" class="btn btn-success btn-wide btn-rounded" ><i class="fa fa-refresh"></i>{{ __('Update') }}</button>
                    </div>
                    <br>
                    <hr>     
            </form>
          
        </div>
        <div role="tabpanel" class="tab-pane" id="hr">
            @livewire('companies.hr', ['id' => $company->id])
          </div>
        <div role="tabpanel" class="tab-pane" id="invoices">
            @livewire('companies.invoices', ['id' => $company->id])
          </div>
        <div role="tabpanel" class="tab-pane" id="dates">
            @livewire('companies.dates', ['id' => $company->id])
          </div>
        <div role="tabpanel" class="tab-pane" id="documents">
            @livewire('documents.index', ['id' => $company->id,'category' =>'company'])
          </div>
          <div role="tabpanel" class="tab-pane" id="bank_accounts">
            @livewire('bank-accounts.index', ['id' => $company->id])
          </div>
        <div role="tabpanel" class="tab-pane" id="notifications">
            @livewire('notifications.index')
        </div>
        @if (Auth::user()->is_admin())
            <div role="tabpanel" class="tab-pane" id="modules">
                @livewire('modules.index', ['id' => $company->id])
            </div>
        @endif
        <div role="tabpanel" class="tab-pane" id="settings">
            @livewire('companies.settings', ['id' => $company->id])
            @if (Auth::user()->canManageCredentialAccess())
                @livewire('companies.credential-access', ['id' => $company->id])
            @endif
        </div>
        <div role="tabpanel" class="tab-pane" id="budgets">
            @livewire('budgets.index', ['id' => $company->id])
        </div>
        @if (App\Models\DataBackup::userCanManage(Auth::user()))
            <div role="tabpanel" class="tab-pane" id="backup">
                @livewire('companies.backup')
            </div>
        @endif
        @if (Auth::user()->is_admin())
            <div role="tabpanel" class="tab-pane" id="integrations">
                @livewire('company-integrations.index', ['id' => $company->id])
            </div>
            <div role="tabpanel" class="tab-pane" id="reset-data">
                @livewire('companies.reset-data')
            </div>
            <div role="tabpanel" class="tab-pane" id="fix-trip-expense-dates">
                @livewire('companies.fix-trip-expense-dates')
            </div>
            <div role="tabpanel" class="tab-pane" id="fix-fuel-order-bills">
                @livewire('companies.fix-fuel-order-bills')
            </div>
        @endif
    
        <div class="row">
            <div class="col-md-12">
                <div class="btn-group pull-right mt-10" >
                   <a onclick="goBack()" class="btn bg-gray btn-wide btn-rounded"><i class="fa fa-arrow-left"></i>{{ __('Back') }}</a>
                </div>
            </div>
            </div>
    </div>
</div>
