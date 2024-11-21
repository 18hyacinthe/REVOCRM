
<div class="modal-body">
    <div class="table-responsive">
        <table class="table table-bordered ">
            <tbody><tr role="row">
                <th>{{__('Transaction Date') }}</th>
                <td>{{ $transactions->date }}</td>
            </tr>
            <tr>
                <th>{{ __('Transaction Name') }}</th>
                <td>{{ $transactions->name }}</td>
            </tr>
            <tr>
                <th>{{ __('Transaction Amount') }}</th>
                <td>{{ $transactions->amount }}</td>
            </tr>
        </tbody></table>
    </div>

    <div class="row">
        <div class="col-md-auto">
            <div class="form-check form-check-inline">
                <input class="form-check-input transaction_add" type="radio" id="add_to_tansfer" data-name="{{ __('Create New Transfer') }}" name="transaction_add" data-url="{{ route('bank-transfer.create') }}">
                <label for="add_to_tansfer" class="form-check-label" >
                   {{ __('Transfer') }}
                </label>
            </div>
        </div>
        <div class="col-md-auto">
            <div class="form-check form-check-inline">
                <input class="form-check-input transaction_add" type="radio" id="add_to_payment" data-name="{{ __('Create New Payment') }}" name="transaction_add" data-url="{{ route('payment.create') }}">
                <label for="add_to_payment" class="form-check-label" >
                   {{ __('Expense Payment') }}
                </label>
            </div>
        </div>
        <div class="col-md-auto">
            <div class="form-check form-check-inline">
                <input class="form-check-input transaction_add" type="radio" id="add_to_revenue"  data-name="{{ __('Create New Revenue') }}"  name="transaction_add" data-url="{{ route('revenue.create') }}">
                <label for="add_to_revenue" class="form-check-label" >
                   {{ __('Revenue') }}
                </label>
            </div>
        </div>
        <div class="col-md-auto">
            <div class="form-check form-check-inline">
                <input class="form-check-input transaction_add" type="radio" id="add_to_invoice_payment" data-name="{{ __('Add Payment') }}" name="transaction_add" data-url="">
                <label for="add_to_invoice_payment" class="form-check-label" >
                   {{ __('Invoice Payment') }}
                </label>
            </div>
        </div>
        <div class="col-md-auto">
            <div class="form-check form-check-inline">
                <input class="form-check-input transaction_add" type="radio" id="add_to_bill_payment" data-name="{{ __('Add Payment') }}" name="transaction_add" data-url="">
                <label for="add_to_bill_payment" class="form-check-label" >
                   {{ __('Bill Payment') }}
                </label>
            </div>
        </div>
        <div class="form-group col-md-12 d-none" id="selecet_invoice">
           <label class="form-label">{{ ('Select Invoice') }}</label>
           <select class="form-control " name="selecet_invoice" id="invoices">
               <option selected disabled>{{ __('Select Invoice') }}</option>
               @foreach ($invoice as $val)
               <option value="{{ $val->id }}">{{ App\Models\Invoice::invoiceNumberFormat($val->invoice_id) }}</option>
               @endforeach
           </select>
        </div>
        <div class="form-group col-md-12 d-none" id="selecet_bill">
            <label class="form-label">{{ ('Select Bill') }}</label>
            <select class="form-control " name="selecet_bill" id="bills">
                <option selected disabled>{{ __('Select Bill') }}</option>
                @foreach ($bill as $val)
                <option value="{{ $val->id }}">{{ Workdo\Account\Entities\Bill::billNumberFormat($val->bill_id) }}</option>
                @endforeach
            </select>
         </div>
    </div>

</div>
<div class="modal-footer">
    <button type="button" class="btn  btn-light" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
    <a  class="btn  btn-primary text-white" id="redirect-to-add-transaction"
        data-url="" data-ajax-popup="true"  data-size="lg"
        data-bs-toggle="tooltip" title=""
        data-title=""
        data-bs-original-title="{{ __('Add') }}" style="pointer-events: none">
        {{ ('Create') }}
    </a>

</div>
<script>

$('body').on('click','.transaction_add',function(){
   var check= $('input[name="transaction_add"]:checked').attr('id');
   if(check=='add_to_invoice_payment')
   {
        $('#selecet_invoice').removeClass('d-none');
        $('#selecet_bill').addClass('d-none');
   }
   else if(check=='add_to_bill_payment')
   {
        $('#selecet_invoice').addClass('d-none');
        $('#selecet_bill').removeClass('d-none');
   }
   else
   {
        $('#selecet_bill').addClass('d-none');
        $('#selecet_invoice').addClass('d-none');
        var url = $('input[name="transaction_add"]:checked').attr('data-url');
        var name = $('input[name="transaction_add"]:checked').attr('data-name');
        $('#redirect-to-add-transaction').attr('data-title',name);
        $('#redirect-to-add-transaction').attr('title',name);
        $('#redirect-to-add-transaction').attr('data-url',url);
        $('#redirect-to-add-transaction').css('pointer-events', 'all');
   }

})

$('body').on('change','#invoices',function(){
    var token= $('meta[name="csrf-token"]').attr('content');
    var id = $("#invoices option:selected").val();
    var type='invoice';
    $.ajax({
        url: '{{ url("plaid/data-url")}}',
        method:"POST",
        data: {"_token": token,"id":id,"type":type},
        success: function(data) {
            var name = $('input[name="transaction_add"]:checked').attr('data-name');
            $('#redirect-to-add-transaction').attr('data-title',name);
            $('#redirect-to-add-transaction').attr('title',name);
            $('#redirect-to-add-transaction').attr('data-url',data);
            $('#redirect-to-add-transaction').css('pointer-events', 'all');
        }
    });
})

$('body').on('change','#bills',function(){
    var token= $('meta[name="csrf-token"]').attr('content');
    var id = $("#bills option:selected").val();
    var type='bill';
    $.ajax({
        url: '{{ url("plaid/data-url")}}',
        method:"POST",
        data: {"_token": token,"id":id,"type":type},
        success: function(data) {
            var name = $('input[name="transaction_add"]:checked').attr('data-name');
            $('#redirect-to-add-transaction').attr('data-title',name);
            $('#redirect-to-add-transaction').attr('title',name);
            $('#redirect-to-add-transaction').attr('data-url',data);
            $('#redirect-to-add-transaction').css('pointer-events', 'all');
        }
    });
})
$('body').on('click','#redirect-to-add-transaction',function(){

    setTimeout(function() {
        $('#reference').val('By Plaid');
        $('#description').val('This transaction Synchronize from plaid');
        $('#amount').val("{{ $transactions->amount }}");
        $('#date').val("{{ $transactions->date }}");
    }, 1000);
})

</script>
