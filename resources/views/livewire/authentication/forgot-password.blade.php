<div>
    <x-loading/>
    <h4 class="text-center">{{ __('Forgot password?') }}</h4>
    <p class="text-muted text-center">{{ __('Enter your username and we will email you a link to reset your password.') }}</p>

    @if ($sent)
        <div class="alert alert-success">{{ $message }}</div>
    @endif

    <form wire:submit.prevent="findAccount">
        <div class="form-group">
            <label for="fp-username">{{ __('Username') }}</label>
            <input type="text" id="fp-username" wire:model.defer="username" class="form-control input-lg" placeholder="{{ __('Enter your account username') }}" autocomplete="off">
            @error('username') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>

        <div class="form-group mt-20">
            <a href="{{ route('login') }}" class="form-link"><small class="muted-text">{{ __('Back to login') }}</small></a>
            <button type="submit" class="btn btn-success btn-labeled pull-right">{{ __('Send Reset Link') }}<span class="btn-label btn-label-right"><i class="fa fa-envelope"></i></span></button>
            <div class="clearfix"></div>
        </div>
    </form>
</div>
