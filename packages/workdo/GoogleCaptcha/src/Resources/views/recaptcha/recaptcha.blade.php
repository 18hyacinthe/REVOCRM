@if (isset($admin_settings['google_recaptcha_version']) && $admin_settings['google_recaptcha_version'] == 'v2-checkbox')
    <div class="form-group col-lg-12 col-md-12 mt-3">

        {!! NoCaptcha::display() !!}
        @error('g-recaptcha-response')
            <span class="error small text-danger" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
@else
    <div class="form-group col-lg-12 col-md-12 mt-3">
        <input type="hidden" id="g-recaptcha-response" name="g-recaptcha-response"
            class="form-control">
        @error('g-recaptcha-response')
            <span class="error small text-danger" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
@endif
<script src="{{ asset('js/jquery.min.js') }}"></script>

@if (isset($admin_settings['google_recaptcha_version']) && $admin_settings['google_recaptcha_version'] == 'v2-checkbox')
    {!! NoCaptcha::renderJs() !!}
@else
    <script src="https://www.google.com/recaptcha/api.js?render={{ $admin_settings['google_recaptcha_key'] }}"></script>
    <script>
        $(document).ready(function() {
            grecaptcha.ready(function() {
                grecaptcha.execute('{{ $admin_settings['google_recaptcha_key'] }}', {
                    action: 'submit'
                }).then(function(token) {

                    $('#g-recaptcha-response').val(token);
                });
            });
        });
    </script>
@endif
