@extends('layouts.main')
@section('page-title')
    {{ __('Bank Synchronization') }}
@endsection
@section('page-breadcrumb')
{{ __('Bank Synchronization ') }}
@endsection
@section('page-action')
@permission('plaid auth')
<div>
    <a  class="btn btn-sm btn-primary text-white" data-url="{{route('plaid.create')}}" data-ajax-popup="true"  data-size="md"data-bs-toggle="tooltip" title=""data-title="{{ __('Syncronize with plaid') }}"data-bs-original-title="{{ __('Syncronize with plaid') }}">
        {{ __('Plaid Sync') }}
    </a>
    <button style="display: none" id="plaid-link-btn">{{ __('Authenticate with Plaid') }}</button>
</div>
@endpermission
@endsection
@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-body table-border-style">
                <div class="table-responsive">
                    <table class="table mb-0 pc-dt-simple" id="assets">
                        <thead>
                            <tr>
                                <th>{{__('Transaction Date')}}</th>
                                <th>{{__('Transaction Name')}}</th>
                                <th>{{__('Transaction Amount')}}</th>
                                <th>{{__('Transaction status')}}</th>
                                <th>{{__('Action')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transactions as $transaction)
                                <tr class="font-style">
                                    <td>{{ $transaction['date'] }}</td>
                                    <td>{{ $transaction['name'] }}</td>
                                    <td>{{ $transaction['amount'] }}</td>
                                    <td>@if($transaction['plaid_trans_status']==1)<span class="status_badge p-2 px-3 rounded badge bg-primary">{{ __('Matched') }}</span>@else<span class="status_badge p-2 px-3 rounded badge bg-danger">{{ __('Unmatched') }}</span> @endif</td>
                                    <td class="Action">
                                        <span>
                                        @if($transaction['plaid_trans_status']==0)
                                            <?php $json= json_encode($transaction); ?>
                                            <div class="action-btn bg-info ms-2">
                                                <a  class="mx-3 btn btn-sm  align-items-center"
                                                    data-url="{{route('plaid.add.deatil',[\Illuminate\Support\Facades\Crypt::encrypt($json)]) }}" data-ajax-popup="true"  data-size="lg"
                                                    data-bs-toggle="tooltip" title=""
                                                    data-title="{{ __('Add detail') }}"
                                                    data-bs-original-title="{{ __('Add detail') }}">
                                                    <i class="ti ti-plus text-white"></i>
                                                </a>
                                            </div>
                                            @else
                                            <div class="action-btn bg-success ms-2">
                                                <a  class="mx-3 btn btn-sm  align-items-center"
                                                    data-bs-toggle="tooltip" title=""
                                                    data-title="{{ __('Synchronized') }}"
                                                    data-bs-original-title="{{ __('Synchronized') }}">
                                                    <i class="ti ti-checks text-white"></i>
                                                </a>
                                            </div>
                                            @endif
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@if(Route::current()->getName()=='plaid.token.link')
@push('scripts')
<script src="https://cdn.plaid.com/link/v2/stable/link-initialize.js"></script>
    <script>
        jQuery(function(){
            jQuery('#plaid-link-btn').click();
        });
        document.getElementById('plaid-link-btn').addEventListener('click', function() {
            var linkHandler = Plaid.create({
                token:'<?=$token?>',
                clientName: 'Your Client Name',
                env: 'sandbox',
                key: 'bed6c8cb8138eaf3516f5be5120799',
                product: ['transactions'],
                onSuccess: function(publicToken, metadata) {
                    window.location.href = '{{ url("/plaid/callback") }}?public_token=' + publicToken;
                },
                onExit: function(err, metadata) {
                    console.log('Plaid flow exited');
                }
            });

            linkHandler.open();
        });
    </script>
@endpush
@endif
