{{ Form::open(['url' => 'salesaccount', 'method' => 'post', 'enctype' => 'multipart/form-data']) }}
<div class="modal-body">
    <div class="text-end">
        @if (module_is_active('AIAssistant'))
            @include('aiassistant::ai.generate_ai_btn', [
                'template_module' => 'account',
                'module' => 'Sales',
            ])
        @endif
    </div>
    <div class="row">
        <div class="col-6">
            <div class="form-group">
                {{ Form::label('name', __('Name'), ['class' => 'form-label']) }}
                {{ Form::text('name', null, ['class' => 'form-control', 'placeholder' => __('Enter Name'), 'required' => 'required']) }}
            </div>
        </div>
        <div class="col-6">
            <div class="form-group">
                {{ Form::label('email', __('Email'), ['class' => 'form-label']) }}
                {{ Form::text('email', null, ['class' => 'form-control', 'placeholder' => __('Enter Email'), 'required' => 'required']) }}
            </div>
        </div>
        <div class="col-6">
            <div class="form-group">
                {{ Form::label('phone', __('Phone'), ['class' => 'form-label']) }}
                {{ Form::text('phone', null, ['class' => 'form-control', 'placeholder' => __('Enter Phone'), 'required' => 'required']) }}
            </div>
        </div>
        <div class="col-6">
            <div class="form-group">
                {{ Form::label('website', __('Website'), ['class' => 'form-label']) }}
                {{ Form::text('website', null, ['class' => 'form-control', 'placeholder' => __('Website'), 'required' => 'required']) }}
            </div>
        </div>
        <div class="col-6">
            <div class="form-group">
                {{ Form::label('billingaddress', __('Billing Address'), ['class' => 'form-label']) }}
                <div class="action-btn bg-primary ms-2 float-end">
                    <a class="mx-3 btn btn-sm d-inline-flex align-items-center text-white " id="billing_data"
                        data-bs-toggle="tooltip" data-placement="top" title="{{ __('Same As Billing Address') }}"><i
                            class="fas fa-copy"></i></a>
                    <span class="clearfix"></span>
                </div>
                {{ Form::text('billing_address', null, ['class' => 'form-control', 'placeholder' => __('Billing Address'), 'required' => 'required']) }}
            </div>

        </div>
        <div class="col-6">
            <div class="form-group">
                {{ Form::label('shippingaddress', __('Shipping Address'), ['class' => 'form-label']) }}
                {{ Form::text('shipping_address', null, ['class' => 'form-control', 'placeholder' => __('Shipping Address'), 'required' => 'required']) }}
            </div>
        </div>
        <div class="col-3">
            <div class="form-group">
                {{ Form::text('billing_city', null, ['class' => 'form-control', 'placeholder' => __('Billing City'), 'required' => 'required']) }}
            </div>
        </div>
        <div class="col-3">
            <div class="form-group">
                {{ Form::text('billing_state', null, ['class' => 'form-control', 'placeholder' => __('Billing State'), 'required' => 'required']) }}
            </div>
        </div>
        <div class="col-3">
            <div class="form-group">
                {{ Form::text('shipping_city', null, ['class' => 'form-control', 'placeholder' => __('Shipping City'), 'required' => 'required']) }}
            </div>
        </div>
        <div class="col-3">
            <div class="form-group">
                {{ Form::text('shipping_state', null, ['class' => 'form-control', 'placeholder' => __('Shipping State'), 'required' => 'required']) }}
            </div>
        </div>
        <div class="col-3">
            <div class="form-group">
                {{ Form::text('billing_country', null, ['class' => 'form-control', 'placeholder' => __('Billing Country'), 'required' => 'required']) }}
            </div>
        </div>
        <div class="col-3">
            <div class="form-group">
                {{ Form::number('billing_postalcode', null, ['class' => 'form-control', 'placeholder' => __('Billing Postal Code'), 'required' => 'required']) }}
            </div>
        </div>
        <div class="col-3">
            <div class="form-group">
                {{ Form::text('shipping_country', null, ['class' => 'form-control', 'placeholder' => __('Shipping Country'), 'required' => 'required']) }}
            </div>
        </div>
        <div class="col-3">
            <div class="form-group">
                {{ Form::number('shipping_postalcode', null, ['class' => 'form-control', 'placeholder' => __('Shipping Postal Code'), 'required' => 'required']) }}
            </div>
        </div>
        <div class="col-12">
            <hr class="mt-2 mb-2">
            <h6>{{ __('Detail') }}</h6>
        </div>

        <div class="col-6">
            <div class="form-group">
                {{ Form::label('type', __('Type'), ['class' => 'form-label']) }}
                {!! Form::select('type', $accountype, null, [
                    'class' => 'form-control',
                    'placeholder' => 'Sélectionner le Type',
                    'required' => 'required',
                ]) !!}
            </div>
        </div>
        <div class="col-6">
            <div class="form-group">
                {{ Form::label('industry', __('Industry'), ['class' => 'form-label']) }}
                {!! Form::select('industry', $industry, null, [
                    'class' => 'form-control',
                    'placeholder' => 'Sélectionner l\'Industrie',
                    'required' => 'required',
                ]) !!}
            </div>
        </div>
        <div class="col-6">
            <div class="form-group">
                {{ Form::label('document_id', __('Document'), ['class' => 'form-label']) }}
                {!! Form::select('document_id', $document_id, null, ['class' => 'form-control']) !!}
            </div>
        </div>
        <div class="col-6">
            <div class="form-group">
                {{ Form::label('user', __('Assign User'), ['class' => 'form-label']) }}
                {!! Form::select('user', $user, null, ['class' => 'form-control']) !!}
            </div>
        </div>
        <div class="col-6">
            <div class="form-group">
                {{ Form::label('Description', __('Description'), ['class' => 'form-label']) }}
                {{ Form::textarea('description', null, ['class' => 'form-control', 'rows' => 2, 'placeholder' => __('Enter Description')]) }}
            </div>
        </div>
        @if (module_is_active('CustomField') && !$customFields->isEmpty())
            <div class="col-6">
                <div class="tab-pane fade show" id="tab-2" role="tabpanel">
                    @include('customfield::formBuilder')
                </div>
            </div>
        @endif
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn  btn-light" data-bs-dismiss="modal">{{ __('Close') }}</button>
    {{ Form::submit(__('Save'), ['class' => 'btn btn-primary ']) }}
</div>
{{ Form::close() }}
