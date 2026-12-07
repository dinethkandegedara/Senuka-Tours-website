@if(\App\Rules\RecaptchaV2Rule::isEnabled())
    @once
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endonce
    <div class="mb-3">
        <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
        @error('g-recaptcha-response')
            <div class="invalid-feedback d-block small">{{ $message }}</div>
        @enderror
        <div class="invalid-feedback" data-error="g-recaptcha-response"></div>
    </div>
@endif
