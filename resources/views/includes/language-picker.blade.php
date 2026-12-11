{{-- Compact language picker for pages without the staff navbar (login, customer portal). --}}
@php
    $lpCurrent = \App\Support\Localization::current();
    $lpStyle = $lpStyle ?? 'text-align:center; margin:6px 0 10px;';
@endphp
<div class="language-picker" style="{{ $lpStyle }}">
    <label for="languagePicker" style="font-weight:normal; font-size:12px; color:#6b7280; margin-right:4px;">
        <i class="fa fa-globe"></i> {{ __('Language') }}
    </label>
    <select id="languagePicker" aria-label="{{ __('Language') }}"
            style="font-size:12px; padding:2px 6px; border:1px solid #d1d5db; border-radius:4px; background:#fff;"
            onchange="if (this.value) { window.location.href = this.value; }">
        @foreach (\App\Support\Localization::supported() as $lpCode => $lpLang)
            <option value="{{ route('language.switch', $lpCode) }}" lang="{{ $lpCode }}" {{ $lpCode === $lpCurrent ? 'selected' : '' }}>{{ $lpLang['native'] }}</option>
        @endforeach
    </select>
</div>
