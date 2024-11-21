@extends('layouts.main')
@section('page-title')
    {{ __('Manage Cases') }}
@endsection
@section('title')
    {{ __('Cases') }}
@endsection
@section('page-breadcrumb')
    {{ __('Cases') }}
@endsection
@push('css')
    <link rel="stylesheet" href="{{ asset('Modules/Sales/Resources/assets/css/custom.css') }}">
@endpush
@section('page-action')
    <div>
        @stack('addButtonHook')

        <a href="{{ route('commoncases.grid') }}" class="btn btn-sm btn-primary btn-icon" data-bs-toggle="tooltip"
            title="{{ __('Grid View') }}">
            <i class="ti ti-layout-grid text-white"></i>
        </a>
        @permission('case create')
            <a data-size="lg" data-url="{{ route('commoncases.create', ['commoncases', 0]) }}" data-ajax-popup="true"
                data-bs-toggle="tooltip" data-title="{{ __('Create New Case') }}"title="{{ __('Create') }}"
                class="btn btn-sm btn-primary btn-icon">
                <i class="ti ti-plus"></i>
            </a>
        @endpermission
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body table-border-style">
                    <div class="table-responsive">
                        <table class="table mb-0 pc-dt-simple" id="assets">
                            <thead>
                                <tr>
                                    <th scope="col" class="sort" data-sort="name">{{ __('Name') }}</th>
                                    <th scope="col" class="sort" data-sort="budget">{{ __('File') }}</th>
                                    <th scope="col" class="sort" data-sort="name">{{ __('Number') }}</th>
                                    <th scope="col" class="sort" data-sort="completion">{{ __('Account') }}</th>
                                    <th scope="col" class="sort" data-sort="status">{{ __('Status') }}</th>
                                    <th scope="col" class="sort" data-sort="completion">{{ __('Priority') }}</th>
                                    <th scope="col" class="sort" data-sort="completion">{{ __('Assigned User') }}</th>
                                    @if (Laratrust::hasPermission('case show') ||
                                            Laratrust::hasPermission('case edit') ||
                                            Laratrust::hasPermission('case delete'))
                                        <th scope="col" class="text-end">{{ __('Action') }}</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cases as $case)
                                    <tr>
                                        <td>
                                            <a href="{{ route('commoncases.edit', $case->id) }}" data-size="md"
                                                data-title="{{ __('Cases Details') }}" class="text-primary">
                                                {{ $case->name }}
                                            </a>
                                        </td>
                                        <td class="budget">
                                            @if (!empty($case->attachments))
                                                <a href="{{ get_file($case->attachments) }}" download=""><i
                                                        class="ti ti-download"></i></a>
                                            @else
                                                <span>
                                                    {{ __('No File') }}
                                                </span>
                                            @endif

                                        </td>
                                        <td>{{ $case->number }}</td>
                                        <td>
                                            {{ !empty($case->accounts->name) ? $case->accounts->name : '--' }}
                                        </td>
                                        <td>
                                            @if ($case->status == 0)
                                                <span class="badge bg-success p-2 px-3 rounded"
                                                    style="width: 73px;">{{ __(Modules\Sales\Entities\CommonCase::$status[$case->status]) }}</span>
                                            @elseif($case->status == 1)
                                                <span class="badge bg-info p-2 px-3 rounded"
                                                    style="width: 73px;">{{ __(Modules\Sales\Entities\CommonCase::$status[$case->status]) }}</span>
                                            @elseif($case->status == 2)
                                                <span class="badge bg-warning p-2 px-3 rounded"
                                                    style="width: 73px;">{{ __(Modules\Sales\Entities\CommonCase::$status[$case->status]) }}</span>
                                            @elseif($case->status == 3)
                                                <span class="badge bg-danger p-2 px-3 rounded"
                                                    style="width: 73px;">{{ __(Modules\Sales\Entities\CommonCase::$status[$case->status]) }}</span>
                                            @elseif($case->status == 4)
                                                <span class="badge bg-danger p-2 px-3 rounded"
                                                    style="width: 73px;">{{ __(Modules\Sales\Entities\CommonCase::$status[$case->status]) }}</span>
                                            @elseif($case->status == 5)
                                                <span class="badge bg-warning p-2 px-3 rounded"
                                                    style="width: 73px;">{{ __(Modules\Sales\Entities\CommonCase::$status[$case->status]) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($case->priority == 0)
                                                <span class="badge bg-primary p-2 px-3 rounded"
                                                    style="width: 73px;">{{ __(Modules\Sales\Entities\CommonCase::$priority[$case->priority]) }}</span>
                                            @elseif($case->priority == 1)
                                                <span class="badge bg-info p-2 px-3 rounded"
                                                    style="width: 73px;">{{ __(Modules\Sales\Entities\CommonCase::$priority[$case->priority]) }}</span>
                                            @elseif($case->priority == 2)
                                                <span class="badge bg-warning p-2 px-3 rounded"
                                                    style="width: 73px;">{{ __(Modules\Sales\Entities\CommonCase::$priority[$case->priority]) }}</span>
                                            @elseif($case->priority == 3)
                                                <span class="badge bg-danger  p-2 px-3 rounded"
                                                    style="width: 73px;">{{ __(Modules\Sales\Entities\CommonCase::$priority[$case->priority]) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ !empty($case->assign_user) ? $case->assign_user->name : '' }}
                                        </td>
                                        @if (Laratrust::hasPermission('case show') ||
                                                Laratrust::hasPermission('case edit') ||
                                                Laratrust::hasPermission('case delete'))
                                            <td class="text-end">
                                                @if (module_is_active('SalesForce'))
                                                    @include('salesforce::layouts.addHook', [
                                                        'object' => $case,
                                                        'type' => 'Case',
                                                    ])
                                                @endif
                                                @permission('case show')
                                                    <div class="action-btn bg-warning ms-2">
                                                        <a data-size="md" data-url="{{ route('commoncases.show', $case->id) }}"
                                                            data-ajax-popup="true" data-bs-toggle="tooltip"
                                                            data-title="{{ __('Cases Details') }}"title="{{ __('Quick View') }}"
                                                            class="mx-3 btn btn-sm d-inline-flex align-items-center text-white ">
                                                            <i class="ti ti-eye"></i>
                                                        </a>
                                                    </div>
                                                @endpermission
                                                @permission('case edit')
                                                    <div class="action-btn bg-info ms-2">
                                                        <a href="{{ route('commoncases.edit', $case->id) }}"
                                                            class="mx-3 btn btn-sm d-inline-flex align-items-center text-white "
                                                            data-bs-toggle="tooltip"
                                                            data-title="{{ __('Edit Cases') }}"title="{{ __('Details') }}"><i
                                                                class="ti ti-pencil"></i></a>
                                                    </div>
                                                @endpermission
                                                @permission('case delete')
                                                    <div class="action-btn bg-danger ms-2">
                                                        {!! Form::open(['method' => 'DELETE', 'route' => ['commoncases.destroy', $case->id]]) !!}
                                                        <a href="#!"
                                                            class="mx-3 btn btn-sm   align-items-center text-white show_confirm"
                                                            data-bs-toggle="tooltip" title="{{ __('Delete') }}"
                                                             data-confirm="{{ __('Are You Sure?') }}"
                                                            data-text="{{ __('This action can not be undone. Do you want to continue?') }}"
                                                            data-confirm-no="Non" 
                                                            data-confirm-yes="{{ __('Yes') }}"
                                                            data-confirm-yes="delete-form-{{$case->id}}">
                                                            <i class="ti ti-trash"></i>
                                                        </a>
                                                        {!! Form::close() !!}
                                                    @endpermission
                                                </div>
                                            </td>
                                        @endif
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
@push('scripts')
<script>
$(document).on('click', '.show_confirm', function(event) {
    event.preventDefault();

    let form = $(this).closest('form');
    let confirmText = $(this).attr('data-confirm') || 'Are You Sure?';
    let confirmDescription = $(this).attr('data-text') || 'This action cannot be undone. Do you want to continue?';
    let confirmNo = $(this).attr('data-confirm-no') || 'No';
    let confirmYes = $(this).attr('data-confirm-yes') || 'Yes';

    Swal.fire({
        title: confirmText,
        text: confirmDescription,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: confirmYes,
        cancelButtonText: confirmNo,
         customClass: {
        confirmButton: 'btn btn-success',  // Classe pour le bouton "Yes" en vert
        cancelButton: 'btn btn-danger'      // Classe pour le bouton "No" en rouge
        },
        buttonsStyling: false  // Nécessaire pour utiliser les classes personnalisées
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
});


</script>
@endpush