@php
    $company_settings = getCompanyAllSetting();
@endphp

<div class="card" id="mailchimp_sidenav">
    {{ Form::open(['route' => 'mailchimp.setting', 'enctype' => 'multipart/form-data']) }}

    <div class="card-header">
        <div class="row">
            <div class="col-lg-10 col-md-10 col-sm-10">
                <h5 class="">{{ __('MailChimp') }}</h5>
                <small>{{ __('Edit your Mailchimp settings') }}</small>
            </div>
            <div class="col-lg-2 col-md-2 col-sm-2 text-end">
                <div class="form-check form-switch custom-switch-v1 float-end">
                    <input type="checkbox" name="mailchimp_is" class="form-check-input input-primary" id="mailchimp_is"
                        {{ (isset($company_settings['mailchimp_is']) ? $company_settings['mailchimp_is'] : 'off') == 'on' ? 'checked' : '' }}>
                    <label class="form-check-label" for="mailchimp_is"></label>
                </div>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="form-group col-md-6">
                <label class="form-label ">{{ __('Api Key') }}</label> <br>
                <input class="form-control" placeholder="{{ __('Enter Api Key') }}" name="mailchimp_api_key"
                    type="text" value="{{ isset($company_settings['mailchimp_api_key']) ? $company_settings['mailchimp_api_key'] : '' }}" id="mailchimp_api_key"
                    {{ isset($company_settings['mailchimp_is']) && $company_settings['mailchimp_is'] == 'on' ? '' : ' disabled' }}>
                @if ($message = Session::get('mailchimp_error'))
                    <span class="help-block text-danger">
                        <strong>{{ $message }}</strong>
                    </span>
                @endif
            </div>
        </div>
        @if (isset($company_settings['mailchimp_api_key']) == 'disabled')
            <h5 class="mb-4">{{ __('Mails') }}</h5>
            <ul class="nav nav-pills mb-3" id="mailchimp-tab" role="tablist">
                @php
                    $active = 'active';
                @endphp

                @foreach ($mailchimp_modules as $module)
                    @if (module_is_active($module) || $module == 'general')
                        @if (Laratrust::hasPermission(strtolower($module) . ' manage') || $module == 'general')
                            <li class="nav-item">
                                <a class="nav-link text-capitalize {{ $active }}"
                                    id="mailchimp-{{ strtolower($module) }}-tab" data-bs-toggle="pill"
                                    href="#mailchimp-{{ strtolower($module) }}" role="tab"
                                    aria-controls="mailchimp-{{ strtolower($module) }}"
                                    aria-selected="true">{{ Module_Alias_Name($module) }}
                                </a>
                            </li>
                            @php
                                $active = '';
                            @endphp
                        @endif
                    @endif
                @endforeach
            </ul>
            <div class="tab-content" id="mailchimp-tabContent">
                @php
                    $active = 'active';
                @endphp
                @foreach ($mailchimp_modules as $module)
                    @if (module_is_active($module) || $module == 'general')
                        <div class="tab-pane fade {{ $active }} show" id="mailchimp-{{ strtolower($module) }}"
                            role="tabpanel" aria-labelledby="mailchimp-{{ strtolower($module) }}-tab">
                            <div class="row">
                                @foreach ($mail as $action)
                                    @php
                                        $status = \Workdo\Mailchimp\Entities\MailchimpModule::where('mailchimp_id', $action->id)->first();
                                    @endphp
                                    @if (Laratrust::hasPermission($action->permissions) ||
                                            Laratrust::hasPermission(strtolower($module) . ' manage') ||
                                            $action->permissions == null)
                                        @if ($action->module == $module)
                                            <div class="col-md-6 ">
                                                <div
                                                    class="d-flex align-items-center justify-content-between list_colume_notifi pb-2">
                                                    <div class="mb-3 mb-sm-0">
                                                        <h6>
                                                            <label for="{{ $action->action }}"
                                                                class="form-label">{{ $action->action }}
                                                            </label>
                                                        </h6>
                                                    </div>
                                                    <div class="text-end">
                                                        <div class="form-check form-switch d-inline-block">
                                                            <input type="hidden"
                                                                name="mailchimp[{{ $action->action }}][notification]"
                                                                value="0" />
                                                            <input class="form-check-input" id="mailchimp_"
                                                                name="mailchimp[{{ $action->action }}][notification]"
                                                                type="checkbox"
                                                                {{ !empty($status->status) == 1 ? 'checked' : '' }}
                                                                value="1">
                                                        </div>
                                                    </div>
                                                    <div class="text-end">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <select
                                                                    name="mailchimp[{{ $action->action }}][list_id]"
                                                                    id="audience" class="form-control"
                                                                    data-toggle='select'>
                                                                    <option value="">
                                                                        {{ __('---Select Audience---') }}
                                                                    </option>
                                                                    @foreach ($list as $key => $item)
                                                                        <option value="{{ $key }}"
                                                                            {{ !empty($status->list_id) == $key ? 'selected' : '' }}>
                                                                            {{ $item }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        @php
                            $active = '';
                        @endphp
                    @endif
                @endforeach
            </div>
        @endif
    </div>
    <div class="card-footer text-end">
        <input class="btn btn-print-invoice  btn-primary m-r-10" type="submit" value="{{ __('Save Changes') }}">
    </div>
</div>
{{ Form::close() }}

<script>
    $(document).on('click', '#mailchimp_is', function() {
        if ($('#mailchimp_is').prop('checked')) {
            $("#mailchimp_api_key").removeAttr("disabled");
        } else {
            $('#mailchimp_api_key').attr("disabled", "disabled");
        }
    });
</script>
