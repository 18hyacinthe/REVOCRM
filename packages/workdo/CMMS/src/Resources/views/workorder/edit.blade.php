<link rel="stylesheet" href="{{ asset('packages/workdo/CMMS/src/Resources/assets//dropzone/dist/dropzone.css') }}">

{{ Form::model($workorder, ['route' => ['workorder.update', $workorder['id']], 'method' => 'PUT' , 'id' => 'assets_store' , 'class' => 'needs-validation' , 'novalidate']) }}
<div class="modal-body">
    <div class="text-end">
        @if (module_is_active('AIAssistant'))
            @include('aiassistant::ai.generate_ai_btn', [
                'template_module' => 'workorder',
                'module' => 'CMMS',
            ])
        @endif
    </div>
    <div class="row">
        <input name="_token" value="{{ csrf_token() }}" type="hidden">




        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('wo_name', __('WO Name'), ['class' => 'col-form-label']) }}
                {{ Form::text('wo_name', null, ['class' => 'form-control', 'required' => 'required']) }}
            </div>
        </div>

        @php($prioritys = Workdo\CMMS\Entities\Workorder::priority())

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('priority', __('Priority'), ['class' => 'col-form-label']) }}
                <select name="priority" class="form-control select2" id='location_id'>
                    @foreach ($prioritys as $priority)
                        <option {{ $workorder->priority == $priority['priority'] ? 'selected' : '' }}
                            value="{{ $priority['priority'] }}">{{ $priority['priority'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('location', __('Location'), ['class' => 'col-form-label']) }}
                <select name="location" class="form-control select2">
                    @foreach ($location as $key => $value)
                        <option value="{{ $key }}" @if ($workorder->location_id == $key) selected @endif>
                            {{ $value }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('components_id', __('Components'), ['class' => 'col-form-label']) }}

                {{ Form::select('components_id', $Component, null, ['class' => 'form-control select2', 'required' => 'required' , 'id' => 'component_id']) }}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('date', __('Due Date'), ['class' => 'col-form-label']) }}<x-required></x-required>
                {{ Form::date('date', null, ['class' => 'form-control', 'required' => 'required']) }}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('', __('Time'), ['class' => 'col-form-label']) }}
                {{ Form::time('time', null, ['class' => 'form-control', 'required' => 'required']) }}
            </div>
        </div>



        @if (Auth::user()->type == 'company')
            <div class="col-md-12">
                <div class="form-group">
                    {{ Form::label('user', __('User'), ['class' => 'col-form-label']) }}<x-required></x-required>
                    {{ Form::select('user[]', $user, explode(',', $workorder->sand_to), ['class' => 'form-control multi-select', 'id' => 'choices-multiple', 'multiple' => '']) }}
                    <span id="userRequiredNote" style="color: red; display: none;">{{ __('Please select at least one user.') }}</span>
                </div>
            </div>
        @endif

        <div class="col-md-12">
            <div class="form-group">
                {{ Form::label('instructions', __('Instructions'), ['class' => 'col-form-label']) }}
                {{ Form::text('instructions', null, ['class' => 'form-control', 'required' => 'required']) }}
            </div>
        </div>

        <div class="col-md-12">
            {{ Form::label('tags', __('Tags'), ['class' => 'col-form-label']) }}

                {{ Form::text('tags', $workorder->tags , ['class' => 'form-control', 'id' => 'choices-text-remove-button']) }}

        </div>

    </div>

</div>

<div class="modal-footer">
    <button type="button" class="btn  btn-light" data-bs-dismiss="modal">{{ __('Close') }}</button>
    {{ Form::submit(__('Update'), ['class' => 'btn  btn-primary']) }}
</div>
{{ Form::close() }}

<script src="{{ asset('assets/js/plugins/choices.min.js') }}"></script>
<script>
    if ($(".multi-select").length > 0) {
        $($(".multi-select")).each(function(index, element) {
            var id = $(element).attr('id');
            var multipleCancelButton = new Choices(
                '#' + id, {
                    removeItemButton: true,
                }
            );
        });
    }

    var textRemove = new Choices(
        document.getElementById('choices-text-remove-button'), {
            delimiter: ',',
            editItems: true,
            maxItemCount: 5,
            removeItemButton: true,
        }
    );
</script>

<script>
    $(document).ready(function() {
        $('#assets_store').submit(function(event) {
            var selectedOptions = $('#choices-multiple option:selected');
            if (selectedOptions.length < 1) {
                event.preventDefault();
                $('#userRequiredNote').show();
            } else {
                $('#userRequiredNote').hide();
            }
        });
    });
</script>


<script>
    @if (module_is_active('CMMS'))
        $(document).on('change', 'select[name=location]', function() {
            var location_id = $(this).val();
            getcomponent(location_id);
        });

        function getcomponent(did) {
            $.ajax({
                url: '{{ route('getcomponent') }}',
                type: 'POST',
                data: {
                    "location_id": did,
                    "_token": "{{ csrf_token() }}",
                },
                success: function(data) {
                    $('#component_id').empty();
                    $('#component_id').append();
                    $.each(data, function(key, value) {
                        $('#component_id').append('<option value="' + key + '">' + value +
                            '</option>');
                    });
                }
            });
        }
    @endif
</script>
