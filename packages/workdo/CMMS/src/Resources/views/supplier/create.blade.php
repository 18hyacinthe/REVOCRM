{{ Form::open(['route' => ['supplier.store'], 'method' => 'post', 'enctype' => 'multipart/form-data' , 'class' => 'needs-validation' , 'novalidate']) }}

<input name="_token" value="{{ csrf_token() }}" type="hidden">
<input type="hidden" name="parts_id" value="{{ $parts_id }}">
<input type="hidden" name="components_id" value="{{ $components_id }}">
<div class="modal-body">

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('name', __('Name'), ['class' => 'col-form-label']) }}<x-required></x-required>
                {{ Form::text('name', null, ['class' => 'form-control', 'required' => 'required' , 'placeholder' => __('Enter Name')]) }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('location', __('Location'), ['class' => 'col-form-label']) }}
                <select name="location" class="form-control select2" required>
                    @foreach ($locations as $key => $value)
                        <option value="{{ $key }}" @if ($currentLocation == $key) selected @endif>
                            {{ $value }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        {{-- <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('contact', __('Contact'), ['class' => 'col-form-label']) }}
                {{ Form::text('contact', null, ['class' => 'form-control', 'required' => 'required' , 'placeholder' => __('Enter Contact')]) }}
            </div>
        </div> --}}
        <x-mobile divClass='col-md-6' name="contact" label='Contact' placeholder="{{ __('Enter Contact') }}" required></x-mobile>
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('email', __('Email'), ['class' => 'col-form-label']) }}<x-required></x-required>
                {{ Form::email('email', null, ['class' => 'form-control', 'required' => 'required' , 'placeholder' => __('Enter email')]) }}
            </div>
        </div>
        {{-- <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('phone', __('Phone No.'), ['class' => 'col-form-label']) }}
                {{ Form::text('phone', null, ['class' => 'form-control', 'required' => 'required' , 'placeholder' => __('Enter Phone')]) }}
            </div>
        </div> --}}
        <x-mobile divClass='col-md-6' name="phone" label='Phone No.' placeholder="{{ __('Enter Phone') }}" required></x-mobile>
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('image', __('Profile Image'), ['class' => 'col-form-label']) }}
                <input type="file" class="form-control" name="image" id="image" data-filename="image"
                    accept="image/*,.jpeg,.jpg,.png" required="required"
                    onchange="document.getElementById('blah').src = window.URL.createObjectURL(this.files[0])">
                <img id="blah" width="50%" class="mt-3">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('address', __('Address'), ['class' => 'col-form-label']) }}
                {{ Form::text('address', null, ['class' => 'form-control', 'required' => 'required' , 'placeholder' => __('Enter Address')]) }}
            </div>
        </div>
        @if (module_is_active('CustomField') && !$customFields->isEmpty())
            <div class="col-md-6">
                <div class="tab-pane fade show" id="tab-2" role="tabpanel">
                    @include('custom-field::formBuilder')
                </div>
            </div>
        @endif
    </div>
    <div class="modal-footer">
        <button type="button" class="btn  btn-light" data-bs-dismiss="modal">{{ __('Close') }}</button>
        {{ Form::submit(__('Create'), ['class' => 'btn  btn-primary']) }}
    </div>

</div>
{{ Form::close() }}



<script src="{{ asset('assets/libs/bootstrap-tagsinput/dist/bootstrap-tagsinput.min.js') }}"></script>
