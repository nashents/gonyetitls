<div>
    <x-loading/>
    <h4 class="text-center">{{ __('Password Reset') }}</h4>

    @if ($done)
        <div class="alert alert-success">{{ $message }}</div>
        <div class="text-center mt-20">
            <a href="{{ route('login') }}" class="btn btn-success">{{ __('Go to login') }}</a>
        </div>
    @else
        @if ($message)
            <div class="alert alert-danger">{{ $message }}</div>
        @endif
        <p class="text-muted text-center">{{ __('Click the button below to reset your pin. The new pin will be sent to your email.') }}</p>
        <div class="form-group mt-20">
            <a href="{{ route('login') }}" class="form-link"><small class="muted-text">{{ __('Back to login') }}</small></a>
            <button type="button" wire:click.prevent="resetPassword()" class="btn btn-success btn-labeled pull-right">{{ __('Reset Pin') }}<span class="btn-label btn-label-right"><i class="fa fa-refresh"></i></span></button>
            <div class="clearfix"></div>
        </div>
    @endif
</div>
