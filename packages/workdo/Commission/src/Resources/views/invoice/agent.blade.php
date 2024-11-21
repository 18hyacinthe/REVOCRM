<div class="salesinvoice col-12">
        <div class="row">
            <div class="col-6">
                <div class="form-group">
                    {{ Form::label('commission_plan', __('Commission Plan'), ['class' => 'form-label']) }}
                    {!! Form::select('commission_plan', [], null, [
                        'class' => 'form-control commission_plan',
                        'placeholder' => 'Select Commission',
                        'id' => 'comissionPlan',
                    ]) !!}
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    {{ Form::label('agent', __('Select Agent'), ['class' => 'form-label']) }}
                    <div id="agent-div">
                        <select class="form-control choices comissionAgents" name="agent" id="selectAgent"
                            placeholder="{{ __('Select Agent') }}" multiple>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
<script>
    $(document).on('change', '#account_type', function() {
        var selected = $(this).val();
        getPlans(selected);
    });

    function getPlans(selected) {
        $.ajax({
            url: '{{ route('get.commission.plans') }}',
            type: 'POST',
            data: {
                "selected": selected, 
                "_token": "{{ csrf_token() }}",
            },

            success: function(data) {

                $('#comissionPlan').empty();
                if (data.commissionstr != 0) {                    

                    $('#comissionPlan').append(
                        '<option value="" disabled selected>{{ __('Select Commission') }}</option>');
                    $.each(data.commissions, function(key, value) {
                        $('#comissionPlan').append('<option value="' + key + '">' + value +
                            '</option>');
                    });
                }
            }
        });
    }

    $(document).on('change', '.commission_plan', function() {
        var selectedPlan = $(this).val(); 

        getAgent(selectedPlan);
    });

    function getAgent(selectedPlan) { 
        $.ajax({
            url: '{{ route('getagent') }}',
            type: 'POST',
            data: {
                "selectedPlan": selectedPlan, 
                "_token": "{{ csrf_token() }}",
            },

            success: function(data) {
                $('#agent-div').empty();

                var agents =
                    '<select class="form-control" name="agent" id="selectAgent" placeholder="{{ __('Select CommissionPlan') }}"  multiple>';
                agents += '<option value="" disabled>{{ __('Select Agent') }}</option>';
                $.each(data, function(key, value) {
                    agents += '<option value="' + key + '">' + value + '</option>';

                });
                agents += '</select>';
                console.log(agents);
                $("#agent-div").append(agents);
                var multipleCancelButton = new Choices('#selectAgent', {
                    removeItemButton: true,
                });

            }
        });
    }
</script>
