<div class="card" id="whatsapp_sidenav">
    {{ Form::open(array('route' => 'whatsapp.setting.store', 'enctype' => "multipart/form-data")) }}

    <div class="card-header">
        <div class="row">
            <div class="col-lg-10 col-md-10 col-sm-10">
                <h5 class="">{{ __('Whatsapp (Twilio)') }}</h5>
                <small>{{ __('Edit your Whatsapp settings') }}</small>
            </div>
            <div class="col-lg-2 col-md-2 col-sm-2 text-end">
                <div class="form-check form-switch custom-switch-v1 float-end">
                    <input type="checkbox" name="whatsapp_notification_is" class="form-check-input input-primary" id="whatsapp_notification_is" {{ (isset($settings['whatsapp_notification_is']) && $settings['whatsapp_notification_is']=='on') ? ' checked ' : '' }} >
                    <label class="form-check-label" for="whatsapp_notification_is"></label>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="form-group col-md-4">
                <label class="form-label ">{{ __('Whatsapp Twilio SID') }}</label> <br>
                <input class="form-control" placeholder="{{ __('Enter Whatsapp Twilio Sid') }}" name="whatsapp_twilio_sid" type="text" value="{{ isset($settings['whatsapp_twilio_sid']) ? $settings['whatsapp_twilio_sid'] : '' }}" id="whatsapp_twilio_sid" {{ (isset($settings['whatsapp_notification_is']) && $settings['whatsapp_notification_is']=='on') ? '' : ' disabled' }}>
            </div>

            <div class="form-group col-md-4">
                <label class="form-label ">{{ __('Whatsapp Twilio Auth Token') }}</label> <br>
                <input class="form-control" placeholder="{{ __('Enter Whatsapp Twilio Auth Token') }}" name="whatsapp_twilio_auth_token" type="text" value="{{ isset($settings['whatsapp_twilio_auth_token']) ? $settings['whatsapp_twilio_auth_token'] : '' }}" id="whatsapp_twilio_auth_token" {{ (isset($settings['whatsapp_notification_is']) && $settings['whatsapp_notification_is']=='on') ? '' : ' disabled' }}>
            </div>

            <div class="form-group col-md-4">
                <label class="form-label ">{{ __('Whatsapp Twilio Number') }}</label> <br>
                <input class="form-control" placeholder="{{ __('Enter Whatsapp Twilio Number') }}" name="whatsapp_twilio_number" type="text" value="{{ isset($settings['whatsapp_twilio_number']) ? $settings['whatsapp_twilio_number'] : '' }}" id="whatsapp_twilio_number" {{ (isset($settings['whatsapp_notification_is']) && $settings['whatsapp_notification_is']=='on') ? '' : ' disabled' }}>
                <div class="text-xs">{{__('Enter whatsapp Number with you country code.')}} <span style="color: red">{{__('(for ex: +91)') }}</span></div>
            </div>
        </div>
            <h5 class="mb-4">{{ __('Notifications') }}</h5>
            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                @php
                    $active = 'active';
                @endphp
                @foreach ($notification_modules as $module)
                @if(module_is_active($module) || strtolower($module) == 'general')
                        <li class="nav-item">
                            <a class="nav-link text-capitalize {{ $active }}" id="whatsapp-{{ strtolower($module) }}-tab" data-bs-toggle="pill" href="#whatsapp-{{ strtolower($module) }}" role="tab" aria-controls="pills-{{ strtolower($module) }}" aria-selected="true">{{ Module_Alias_Name($module) }}</a>
                        </li>
                        @php
                            $active = '';
                        @endphp
                    @endif
                @endforeach
            </ul>
            <div class="tab-content" id="pills-tabContent">
                @php
                    $active = 'active';
                @endphp
                @foreach ($notification_modules as $module)
                    @if(module_is_active($module) || strtolower($module) == 'general')
                    <div class="tab-pane fade {{ $active }} show" id="whatsapp-{{ strtolower($module) }}" role="tabpanel" aria-labelledby="whatsapp-{{ strtolower($module) }}-tab">
                            <div class="row">
                            @foreach ($notify as $key=>$action)
                                @if (Laratrust::hasPermission($action->permissions ?? '') || $action->permissions == null)
                                    @if($action->module == $module)
                                        <div class="col-md-4 ">
                                            <div class="d-flex align-items-center justify-content-between list_colume_notifi pb-2">
                                                <div class="mb-3 mb-sm-0">
                                                    <h6>
                                                        <label for="{{ 'whatsapp_notificaation_'.$key }}" class="form-label">{{ $action->action }}</label>
                                                    </h6>
                                                </div>
                                                <div class="text-end">
                                                    <div class="form-check form-switch d-inline-block">
                                                        <input type="hidden"
                                                            name="whatsapp[{{'Whatsapp ' . $action->action }}]"
                                                            value="0" />
                                                        <input class="form-check-input"
                                                            {{ company_setting('Whatsapp ' . $action->action) == true ? 'checked' : '' }}
                                                            id="whatsapp_notificaation_{{$key}}"
                                                            name="whatsapp[{{'Whatsapp ' . $action->action }}]"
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
    {{Form::close()}}

<script>
    $(document).on('click','#whatsapp_notification_is',function(){
        if( $('#whatsapp_notification_is').prop('checked') )
        {
            $("#whatsapp_twilio_sid").removeAttr("disabled");
            $("#whatsapp_twilio_auth_token").removeAttr("disabled");
            $("#whatsapp_twilio_number").removeAttr("disabled");
        } else {
            $('#whatsapp_twilio_sid').attr("disabled", "disabled");
            $('#whatsapp_twilio_auth_token').attr("disabled", "disabled");
            $('#whatsapp_twilio_number').attr("disabled", "disabled");
        }
    });
</script>
