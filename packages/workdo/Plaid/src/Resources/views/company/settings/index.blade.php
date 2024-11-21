
@php
    $company_settings = getCompanyAllSetting();
@endphp
@permission('plaid manage')
<div class="card" id="plaid-sidenav">
    {{ Form::open(array('route' => 'plaid.setting.store', 'enctype' => "multipart/form-data")) }}
    <div class="card-header">
        <div class="row">
            <div class="col-lg-10 col-md-10 col-sm-10">
                <h5 class="">{{ __('Plaid') }}</h5>
                <small>{{ __('Edit your Plaid settings') }}</small>
            </div>
            <div class="col-lg-2 col-md-2 col-sm-2 text-end">
                <div class="form-check form-switch custom-switch-v1 float-end">
                    <input type="checkbox" name="plaid_is_on" class="form-check-input input-primary" id="plaid_is_on"
                        {{(isset($company_settings['plaid_is_on']) ? $company_settings['plaid_is_on'] : 'off')== 'on' ? ' checked ' : '' }}>
                    <label class="form-check-label" for="plaid_is_on"></label>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <label class="plaid-label col-form-label" for="plaid_mode">{{ __('Plaid Mode') }}</label> <br>
                <div class="d-flex">
                    <div class="mr-2">
                        <div class=" p-3">
                            <div class="form-check">
                                <label class="form-check-labe text-dark">
                                    <input type="radio" name="company_plaid_mode " value="sandbox" class="form-check-input"
                                        {{ empty($company_settings['company_plaid_mode']) || (isset($company_settings['company_plaid_mode']) ? $company_settings['company_plaid_mode'] : '') == '' || $company_settings['company_plaid_mode']  == 'sandbox' ? 'checked="checked"' : '' }}>
                                    {{ __('Sandbox') }}
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="mr-2">
                        <div class=" p-3">
                            <div class="form-check">
                                <label class="form-check-labe text-dark">
                                    <input type="radio" name="company_plaid_mode " value="live" class="form-check-input"
                                        {{ !empty($company_settings['company_plaid_mode']) && $company_settings['company_plaid_mode'] == 'live' ? 'checked="checked"' : '' }}>

                                    {{ __('Live') }}
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-group col-md-6">
                <label class="form-label ">{{ __('Client ID') }}</label> <br>
                <input class="form-control plaid_class" placeholder="{{ __('Enter Plaid Client ID') }}" name="plaid_client_id" type="text" value="{{ company_setting('plaid_client_id') }}" id="plaid_client_id"   {{ (isset($company_settings['plaid_is_on']) ? $company_settings['plaid_is_on'] : 'off') == 'on' ? '' : ' disabled' }}>
            </div>
            <div class="form-group col-md-6">
                <label class="form-label ">{{ __('Secret Key') }}</label> <br>
                <input class="form-control plaid_class" placeholder="{{ __('Enter Plaid Secret Key') }}" name="plaid_secret_id" type="text" value="{{ company_setting('plaid_secret_id') }}" id="plaid_secret_id"  {{(isset($company_settings['plaid_is_on']) ? $company_settings['plaid_is_on'] : 'off') == 'on' ? '' : ' disabled' }}>
            </div>
            <div class="form-group col-md-6">
                <label class="form-label ">{{ __('User Name') }}</label> <br>
                <input class="form-control plaid_class" placeholder="{{ __('Enter Plaid User Name') }}" name="plaid_user_name" type="text" value="{{ company_setting('plaid_user_name') }}" id="plaid_user_name"  {{(isset($company_settings['plaid_is_on']) ? $company_settings['plaid_is_on'] : 'off') == 'on' ? '' : ' disabled' }}>
            </div>
            <div class="form-group col-md-6">
                <label class="form-label ">{{ __('User ID') }}</label> <br>
                <input class="form-control plaid_class" placeholder="{{ __('Enter Plaid User ID') }}" name="plaid_user_id" type="number" min='0' value="{{ company_setting('plaid_user_id') }}" id="plaid_user_id"  {{(isset($company_settings['plaid_is_on']) ? $company_settings['plaid_is_on'] : 'off') == 'on' ? '' : ' disabled' }}>
            </div>

            <div class="form-group col-md-6">
                <label class="form-label ">{{ __('Select Country') }}</label> <br>
                <select class="form-control plaid_class"  name="plaid_country_code"  id="plaid_country_code"  {{ (isset($company_settings['plaid_is_on']) ? $company_settings['plaid_is_on'] : 'off') == 'on' ? '' : ' disabled' }}>
                    <option selected disabled>{{ __('Select Country') }}</option>
                    @foreach ($plaid_country as $ke => $val)
                        <option @if((isset($company_settings['plaid_country_code']) ? $company_settings['plaid_country_code'] : '')==$ke) selected @endif value="{{ $ke }}">{{ $val }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-6">
                <label class="form-label ">{{ __('Select Language') }}</label> <br>
                <select class="form-control plaid_class"  name="plaid_lang_code"  id="plaid_lang_code"  {{(isset($company_settings['plaid_is_on']) ? $company_settings['plaid_is_on'] : 'off') == 'on' ? '' : ' disabled' }}>
                    <option selected disabled>{{ __('Select Language') }}</option>
                    @foreach ($plaid_lang as $key => $value)
                        <option @if((isset($company_settings['plaid_lang_code']) ? $company_settings['plaid_lang_code'] : '')==$key) selected @endif value="{{ $key }}">{{ $value }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="card-footer text-end">
        <input class="btn btn-print-invoice  btn-primary m-r-10" type="submit" value="{{ __('Save Changes') }}">
    </div>
</div>
    {{Form::close()}}
@endpermission

<script>
    $(document).on('click', '#plaid_is_on', function() {
        if ($('#plaid_is_on').prop('checked')) {
            $(".plaid_class").removeAttr("disabled");
        } else {
            $('.plaid_class').attr("disabled", "disabled");
        }
    });
</script>
