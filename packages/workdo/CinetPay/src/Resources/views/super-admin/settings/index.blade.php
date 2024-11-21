<div class="card" id="cinetpay-sidenav">
    {{ Form::open(['route' => 'cinetpay.setting.store', 'enctype' => 'multipart/form-data']) }}

    <div class="card-header">
        <div class="row">
            <div class="col-lg-10 col-md-10 col-sm-10">
                <h5 class="">{{ __('CinetPay') }}</h5>

                <small>{{ __('These details will be used to collect subscription plan payments.Each subscription plan will have a payment button based on the below configuration.') }}</small>

            </div>
            <div class="col-lg-2 col-md-2 col-sm-2 text-end">
                <div class="form-check form-switch custom-switch-v1 float-end">
                    <input type="checkbox" name="cinetpay_is_on" class="form-check-input input-primary" id="cinetpay_is_on"
                        {{ (isset($settings['cinetpay_is_on']) ? $settings['cinetpay_is_on'] : 'off') == 'on' ? ' checked ' : '' }}>
                    <label class="form-check-label" for="cinetpay_is_on"></label>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row mt-2">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="cinetpay_api_key" class="form-label">{{ __('CinetPay API Key') }}</label>
                    <input class="form-control stripe_webhook" placeholder="{{ __('CinetPay API Key') }}" name="cinetpay_api_key"
                        type="text" value="{{ isset($settings['cinetpay_api_key']) ? $settings['cinetpay_api_key'] : '' }}"
                        {{ (isset($settings['cinetpay_is_on']) ? $settings['cinetpay_is_on'] : 'off') == 'on' ? '' : ' disabled' }}
                        id="cinetpay_api_key">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="cinetpay_site_id" class="form-label">{{ __('CinetPay Site ID') }}</label>
                    <input class="form-control stripe_webhook" placeholder="{{ __('CinetPay Site ID') }}"
                        name="cinetpay_site_id" type="text"
                        value="{{ isset($settings['cinetpay_site_id']) ? $settings['cinetpay_site_id'] : '' }}"
                        {{ (isset($settings['cinetpay_is_on']) ? $settings['cinetpay_is_on'] : 'off') == 'on' ? '' : ' disabled' }}
                        id="cinetpay_site_id">
                </div>
            </div>
        </div>

    </div>
    <div class="card-footer text-end">
        <input class="btn btn-print-invoice  btn-primary m-r-10" type="submit" value="{{ __('Save Changes') }}">
    </div>
    {{ Form::close() }}
</div>
<script>
    $(document).on('click', '#cinetpay_is_on', function() {
        if ($('#cinetpay_is_on').prop('checked')) {
            $(".stripe_webhook").removeAttr("disabled");
        } else {
            $('.stripe_webhook').attr("disabled", "disabled");
        }
    });
</script>
