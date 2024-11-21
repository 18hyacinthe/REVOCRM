<div class="card" id="twilio_sidenav">
    {{ Form::open(['route' => 'twilio.setting', 'enctype' => 'multipart/form-data']) }}

    <div class="card-header">
        <div class="row">
            <div class="col-lg-10 col-md-10 col-sm-10">
                <h5 class="">{{ __('Twilio') }}</h5>
                <small>{{ __('Edit your Twilio settings') }}</small>
            </div>
            <div class="col-lg-2 col-md-2 col-sm-2 text-end">
                <div class="form-check form-switch custom-switch-v1 float-end">
                    <input type="checkbox" name="twilio_notification_is" class="form-check-input input-primary"
                        id="twilio_notification_is"
                        {{ (isset($settings['twilio_notification_is']) && $settings['twilio_notification_is'] == 'on') ? ' checked ' : '' }}>
                    <label class="form-check-label" for="twilio_notification_is"></label>
                </div>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="form-group col-md-4">
                <label class="form-label ">{{ __('SID') }}</label> <br>
                <input class="form-control" placeholder="{{ __('Enter Twilio Sid') }}" name="twilio_sid" type="text"
                    value="{{ isset($settings['twilio_sid']) ? $settings['twilio_sid'] : '' }}" id="twilio_sid"
                    {{ (isset($settings['twilio_notification_is']) && $settings['twilio_notification_is'] == 'on') ? '' : ' disabled' }}>
            </div>
            <div class="form-group col-md-4">
                <label class="form-label ">{{ __('Token') }}</label> <br>
                <input class="form-control" placeholder="{{ __('Enter Twilio Token') }}" name="twilio_token"
                    type="text" value="{{ isset($settings['twilio_token']) ? $settings['twilio_token'] : '' }}" id="twilio_token"
                    {{ (isset($settings['twilio_notification_is']) && $settings['twilio_notification_is'] == 'on') ? '' : ' disabled' }}>
            </div>
            <div class="form-group col-md-4">
                <label class="form-label ">{{ __('From') }}</label> <br>
                <input class="form-control" placeholder="{{ __('Enter Twilio From') }}" name="twilio_from"
                    type="text" value="{{ isset($settings['twilio_from']) ? $settings['twilio_from'] : '' }}" id="twilio_from"
                    {{ (isset($settings['twilio_notification_is']) && $settings['twilio_notification_is'] == 'on') ? '' : ' disabled' }}>
            </div>
        </div>
        @stack('twilio_notification_list')
        <h5 class="mb-4">{{ __('Notifications') }}</h5>
        <ul class="nav nav-pills mb-3" id="twilio-tab" role="tablist">
            @php
                $active = 'active';
            @endphp
            @foreach ($notification_modules as $module)
                @if (module_is_active($module) || strtolower($module) == 'general')
                        <li class="nav-item">
                            <a class="nav-link text-capitalize {{ $active }}"
                                id="twilio-{{ strtolower($module) }}-tab" data-bs-toggle="pill"
                                href="#twilio-{{ strtolower($module) }}" role="tab"
                                aria-controls="twilio-{{ strtolower($module) }}"
                                aria-selected="true">{{ Module_Alias_Name($module) }}</a>
                        </li>
                        @php
                            $active = '';
                        @endphp
                @endif
            @endforeach
        </ul>
        <div class="tab-content" id="twilio-tabContent">
            @php
                $active = 'active';
            @endphp
            @foreach ($notification_modules as $module)
                @if (module_is_active($module) || strtolower($module) == 'general')
                    <div class="tab-pane fade {{ $active }} show" id="twilio-{{ strtolower($module) }}"
                        role="tabpanel" aria-labelledby="twilio-{{ strtolower($module) }}-tab">
                        <div class="row">
                            @foreach ($notify as $action)
                                @if (Laratrust::hasPermission($action->permissions ?? '') || $action->permissions == null)
                                    @if ($action->module == $module)
                                        <div class="col-md-4 ">
                                            <div
                                                class="d-flex align-items-center justify-content-between list_colume_notifi pb-2">
                                                <div class="mb-3 mb-sm-0">
                                                    <h6>
                                                        <label for="{{ $action->action }}"
                                                            class="form-label">{{ $action->action }}</label>
                                                    </h6>
                                                </div>
                                                <div class="text-end">
                                                    <div class="form-check form-switch d-inline-block">
                                                        <input type="hidden"
                                                            name="twilio[{{ 'Twilio ' . $action->action }}]"
                                                            value="0" />
                                                        <input class="form-check-input"
                                                            {{ (isset($settings['Twilio ' . $action->action]) && $settings['Twilio ' . $action->action] == true) ? 'checked' : '' }}
                                                            id="twilio_project_notificaation"
                                                            name="twilio[{{ 'Twilio ' . $action->action }}]"
                                                            type="checkbox" value="1">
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
    </div>
    <div class="card-footer text-end">
        <input class="btn btn-print-invoice  btn-primary m-r-10" type="submit" value="{{ __('Save Changes') }}">
    </div>
</div>
{{ Form::close() }}

<script>
    $(document).on('click', '#twilio_notification_is', function() {
        if ($('#twilio_notification_is').prop('checked')) {
            $("#twilio_sid").removeAttr("disabled");
            $("#twilio_token").removeAttr("disabled");
            $("#twilio_from").removeAttr("disabled");
        } else {
            $('#twilio_sid').attr("disabled", "disabled");
            $('#twilio_token').attr("disabled", "disabled");
            $('#twilio_from').attr("disabled", "disabled");
        }
    });
</script>
