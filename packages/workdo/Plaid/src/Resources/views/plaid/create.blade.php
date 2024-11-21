{{ Form::open(array('url' => 'plaid/auth', 'class' => 'needs-validation', 'novalidate'))}}
<div class="modal-body">
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('date', __('From Date'),['class'=>'form-label']) }}<x-required></x-required>
                {{ Form::date('start_date',null, ['class' => 'form-control ','required'=>'required','placeholder' => 'Select From Date']) }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('date', __('To Date'),['class'=>'form-label']) }}<x-required></x-required>
                {{ Form::date('end_date',null, ['class' => 'form-control ','required'=>'required','placeholder' => 'Select To Date']) }}
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn  btn-light" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
    {{ Form::submit(__('Plaid Sync'), ['class' => 'btn  btn-primary']) }}
</div>
{{ Form::close() }}
