@extends('layouts.main')
@section('page-title')
    {{ __('AI Images History') }}
@endsection
@section('page-breadcrumb')
    {{ __('AI Images History') }}
@endsection
@section('page-action')
@endsection
@section('content')
    <div class="row">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body table-border-style">
                        <div class="table-responsive">
                            <table class="table mb-0 pc-dt-simple" id="assets">
                                <thead>
                                    <tr>
                                        <th> {{ __('Images') }}</th>
                                        <th>{{ __('Name') }}</th>
                                        <th> {{ __('Description') }}</th>
                                        <th>{{ __('Resolution') }}</th>
                                        <th> {{ __('Created On') }}</th>
                                        <th> {{ __('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($images as $temp)
                                        <tr>
                                            <td><img src="{{ check_file($temp->image) ? get_file($temp->image) : get_file(asset('workdo/AIImage/src/Resources/assets/upload/ai-image-not-found.png')) }}"
                                                    width="50px" height="50px"></td>
                                            <td><?= ucfirst($temp->name) ?></td>
                                            <td><?= ucfirst($temp->description) ?></td>
                                            <td>{{ $temp->resolution }}</td>
                                            <td>{{ $temp->created_on }}</td>
                                            <td>
                                                <div class="action-btn bg-info ms-2">
                                                    @if (\Auth::user()->isAbleTo('ai image download'))
                                                        <a href="{{ check_file($temp->image) ? get_file($temp->image) : get_file('uploads/ai_image/dummy.png') }}"
                                                            download data-bs-toggle="tooltip" title="Download"
                                                            class="mx-3 btn btn-sm  align-items-center"
                                                            data-bs-original-title="Download">
                                                            <i class="ti ti-download text-white"></i>
                                                        </a>
                                                    @else
                                                        <a href="#" onclick="preventAccess();"
                                                            data-bs-toggle="tooltip" title="Download"
                                                            class="mx-3 btn btn-sm  align-items-center"
                                                            data-bs-original-title="Download">
                                                            <i class="ti ti-download text-white"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                                <div class="action-btn bg-danger ms-2">
                                                    {!! Form::open(['method' => 'DELETE', 'route' => ['delete.image', [$temp->id]]]) !!}

                                                    <a href="#"data-bs-toggle="tooltip" title=""
                                                        data-original-title="Delete"
                                                        class="mx-3 btn btn-sm  align-items-center show_confirm"
                                                        data-bs-original-title="Delete">
                                                        <i class="ti ti-trash text-white"></i>
                                                    </a>
                                                    {!! Form::close() !!}
                                                </div>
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
    </div>
@endsection
@push('scripts')
    <script type="text/javascript">
        function preventAccess() {
            toastrs('error', 'Permission Denied.', 'error');
        }
    </script>
@endpush
