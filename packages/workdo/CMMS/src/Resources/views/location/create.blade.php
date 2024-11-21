{{ Form::open(['route' => ['location.store'], 'method' => 'post' , 'class' => 'needs-validation' , 'novalidate']) }}
<div class="modal-body">
    <div class="row">
        <div class="col-12">
            <div class="form-group">
                {{ Form::label('name', __('Name'),['class' => 'col-form-label']) }}<x-required></x-required>
                {{ Form::text('name', null, ['class' => 'form-control','required'=>'required' , 'placeholder' => __('Enter Name')]) }}
            </div>
        </div>
        <div class="col-12">
            <div class="form-group">
                {{ Form::label('address', __('Address'),['class' => 'col-form-label']) }}<x-required></x-required>
                {{ Form::textarea('address', null, ['class' => 'form-control', 'required' => 'required', 'rows' => 3 , 'placeholder' => __('Enter Address')]) }}
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn  btn-light" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
    {{ Form::submit(__('Create'), ['class' => 'btn  btn-primary']) }}
</div>
{{ Form::close() }}
