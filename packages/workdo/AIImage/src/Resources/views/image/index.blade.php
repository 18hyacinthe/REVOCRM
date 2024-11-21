@extends('layouts.main')
@section('page-title')
    {{ __('AI Image') }}
@endsection
@section('page-breadcrumb')
    {{ __('AI Image') }}
@endsection
@section('page-action')

@endsection
@push('css')
    <style>
        .img-box-tab {
            margin: 10px 0
        }

        .ai-img {
            margin: auto;

        }

        .img-tab .ai-img {
            position: relative;
            overflow: hidden;
            cursor: pointer
        }

        .img-grid-width8 {
            max-width: 700px !important
        }

        .img-tab .ai-img img {
            position: relative;
            display: block;
            min-height: 100%;
            opacity: .8
        }

        .img-tab .ai-img .img-tab-text {
            padding: 2em;
            color: #fff;
            text-transform: uppercase;
            font-size: 1.25rem;
            -webkit-backface-visibility: hidden;
            backface-visibility: hidden;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%
        }

        .img-tab-text h2 {
            color: #fff;
            margin: 0;
            font-size: 1.5rem
        }

        .img-tab-text p {
            color: #fff;
            margin: 0;
            font-size: 1rem
        }

        .hide {
            display: none
        }

        .template-list-div:hover {
            -webkit-transform: translateY(-5px);
            -ms-transform: translateY(-5px);
            transform: translateY(-5px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.32);
            cursor: pointer;
            border-radius: 10px;
        }

        .ai-img.ai-img-two .img-tab-text {
            top: auto;
            bottom: 0;
            padding: 1em;
            height: 3.75em;
            background: #e2f7d9;
            color: #3c4a50;
            border-radius: 10px;
            -webkit-transition: -webkit-transform .35s;
            transition: transform .35s;
            -webkit-transform: translate3d(0, 100%, 0);
            transform: translate3d(0, 100%, 0)
        }


        .ai-img.ai-img-two h2 {
            float: left;
            font-size: 1.1rem;
            font-weight: 600;
            word-break: break-all;
            width: 50%;
            text-align: left;
            display: inline-block
        }

        .ai-img.ai-img-two p.description {
            position: absolute;
            font-size: 1rem !important;
            bottom: 7em;
            color: #fff;
            text-transform: none;
            opacity: 0;
            -webkit-backface-visibility: hidden;
            -webkit-transition: opacity .35s;
            transition: opacity .35s;
            line-height: 18px;
            padding: 15px 50px;
            background-color: rgba(0, 0, 0, .5);
            right: 30px;
            left: 30px;
            -webkit-clip-path: polygon(25% 0, 100% 0, 75% 100%, 0 100%);
            clip-path: polygon(7% 0, 100% 0, 93% 100%, 2% 100%)
        }

        .ai-img.ai-img-two p.col6 {
            left: 80px !important;
            right: 80px !important;
            bottom: 8rem
        }

        .ai-img.ai-img-two h2 {
            -webkit-transition: -webkit-transform .35s;
            transition: transform .35s;
            -webkit-transform: translate3d(0, 200%, 0);
            transform: translate3d(0, 200%, 0)
        }

        .ai-img.ai-img-two:hover p.description {
            opacity: 1
        }

        .ai-img.ai-img-two:hover .img-tab-text,
        .ai-img.ai-img-two:hover h2,
        .ai-img.ai-img-two:hover p.icon-links a {
            -webkit-transform: translate3d(0, 0, 0);
            transform: translate3d(0, 0, 0);
            padding-right: 10px
        }
    </style>
@endpush
@section('content')
    <div class="row">
        <form id="openai-image-form" action="" method="post" enctype="multipart/form-data" class="mt-24">
            @csrf
            <div class="row">
                <div class="col-lg-4 col-md-12 col-sm-12">
                    <div class="card border-0" id="template-input">
                        <div class="card-body  pb-0">
                            <div class="row">
                                <div class="template">
                                    <div class="template-icon d-flex">
                                        <div class="btn btn-sm btn-light-primary">
                                            <i class="ti ti-camera email-icon"></i>
                                        </div>
                                        <div class="ms-2 mt-1">
                                            <h6 class=" ">{{ __('AI Image Generator') }}</h6>
                                        </div>
                                    </div>
                                    <p class="text-muted mt-3">{{ __('Turn any of your text into sophisticated image') }}
                                    </p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label class="form-label">{{ __('Image Name') }}<span
                                                class="text-muted">({{ __('optional') }})</span></label>
                                        <input type="text" class="form-control @error('name') is-danger @enderror"
                                            id="name" name="name" value="New Image">
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label class="form-label">{{ __('Image Description') }}</label>
                                        <textarea rows="3" cols="50" type="text" class="form-control @error('title') is-danger @enderror"
                                            id="title" name="title" placeholder="e.g. Rocket getting to the moon" required></textarea>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="form-label">{{ __('Image Type') }}</label>
                                        <select id="img_type" class="form-control" name="img_type"
                                            onchange="type_of_image()" data-placeholder="{{ __('Select Image Type') }}">
                                            <option value='0'>{{ __('Realistic') }}</option>
                                            <option value='1'selected>{{ __('Artistic') }}</option>

                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 art-img-div">
                                    <div class="form-group">
                                        <label class="form-label">{{ __('Art Style') }}</label>
                                        <select id="style" class="form-control " name="style"
                                            data-placeholder="{{ __('Select Image Style') }}">
                                            @foreach ($ImageStyle as $key => $ImageStyle)
                                                <option value='{{ $key }}'>{{ $ImageStyle }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-12 col-sm-12 art-img-div">
                                    <div class="form-group">
                                        <label class="form-label">{{ __('Medium') }}</label>
                                        <select id="medium" class="form-control" name="medium"
                                            data-placeholder="{{ __('Select Image Medium') }}">
                                            @foreach ($ImageMedium as $ke => $ImageMedium)
                                                <option value='{{ $ke }}'>{{ $ImageMedium }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-12 col-sm-12 art-img-div">
                                    <div class="form-group">
                                        <label class="form-label">{{ __('Mood') }}</label>
                                        <select id="mood" class="form-control" name="mood"
                                            data-placeholder="{{ __('Select Image Mood') }}">
                                            @foreach ($ImageMood as $k => $ImageMood)
                                                <option value='{{ $k }}'>{{ $ImageMood }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-12 col-sm-12 ">
                                    <div class="form-group">
                                        <label class="form-label">{{ __('Image Resolution') }}</label>
                                        <select id="resolution" class="form-control" name="resolution"
                                            data-placeholder="{{ __('Set image resolution') }}">
                                            @foreach ($resolution as $ky => $resolution)
                                                <option value='{{ $ky }}'>{{ $resolution }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label class="form-label">{{ __('Number of Images') }} </label>
                                        <select id="max-results" name="max_results" class="form-control"
                                            data-placeholder="{{ __('Set max number of results') }}">
                                            @foreach ($max_results as $kye => $max_results)
                                                <option value='{{ $kye }}'>{{ $max_results }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="card-footer mt-3">
                            <div class="text-end ">
                                <span id="ai_processing" style="display: none">{{ __('Processing') }}</span>
                                <button type="submit" name="submit" class="btn btn-primary  pl-7 pr-7 fs-11 pt-2 pb-2"
                                    id="ai_generate">{{ __('Generate Image') }}</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8 col-md-12 col-sm-12">
                    <div class=" card-body p-0 row">
                        @if (count($data) > 0)
                            @foreach ($data as $val)
                                <div class="col-sm-2 col-md-2 col-6 mb-3 img-tab">
                                    <div class="custom-row">
                                        <div class="column-8 hide-md column-xs-12 hide-xs hide-sm img-box-tab">
                                            <div class="ai-img img-grid-width8 ai-img-two">
                                                <img src="{{ check_file($val->image) ? get_file($val->image) : get_file(asset('workdo/AIImage/Resources/assets/upload/ai-image-not-found.png')) }}"
                                                    class="img-fluid"
                                                    style="max-width: 100%;height:148px; border-radius: 10px;">
                                                <div class="img-tab-text " style="padding:25px 10px 10px 10px">
                                                    <div class="text-center">
                                                        @if (\Auth::user()->isAbleTo('ai image download'))
                                                            <a href="{{ check_file($val->image) ? get_file($val->image) : get_file(asset('workdo/AIImage/Resources/assets/upload/ai-image-not-found.png')) }}"
                                                                download data-bs-toggle="tooltip" title="Download"
                                                                class="btn btn-sm btn-primary"
                                                                data-bs-original-title="Download">
                                                                <i class="ti ti-download"></i>
                                                            </a>
                                                        @else
                                                            <a onclick="preventAccess();" data-bs-toggle="tooltip"
                                                                title="Download" class="btn btn-sm btn-primary"
                                                                data-bs-original-title="Download">
                                                                <i class="ti ti-download"></i>
                                                            </a>
                                                        @endif
                                                        <a href="{{ route('delete.image', [$val->id]) }}"
                                                            class="btn btn-sm btn-danger" data-bs-toggle="tooltip"
                                                            title="" data-original-title="Delete"
                                                            data-bs-original-title="Delete">
                                                            <span class="btn-inner--icon"><i
                                                                    class="ti ti-trash"></i></span>
                                                        </a>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="data-not-found-div">
                                @if (file_exists('packages/workdo/AIImage/src/Resources/assets/upload/data-not-found.png'))
                                <img src="{{ asset('packages/workdo/AIImage/src/Resources/assets/upload/data-not-found.png') }}"
                                style="width: -webkit-fill-available;">
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
@push('scripts')
    <script type="text/javascript">
        $(function() {
            type_of_image();
        });

        function type_of_image() {
            var type = $("#img_type option:selected").val();
            if (type == 0) {
                $(".art-img-div").css("display", "none");
            } else {
                $(".art-img-div").css("display", "");
            }
        }
        $('#openai-image-form').on('submit', function(e) {

            e.preventDefault();

            let form = $(this);


            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                method: 'POST',
                url: '{{ url('aiimage/generate/image') }}',
                data: form.serialize(),
                beforeSend: function() {
                    $("#ai_generate").empty();
                    var html = '<span class="spinner-grow spinner-grow-sm" role="status"></span>';
                    $("#ai_generate").append(html);
                    $('#ai_generate').prop('disabled', true);
                },
                success: function(data) {
                    if (data['status'] == 'success') {
                        location.reload(true);

                    } else {
                        $('#ai_generate').prop('disabled', false);
                        $("#ai_generate").empty();
                        var html = `{{ __('Generate Image') }}`;
                        $("#ai_generate").append(html);
                        toastrs('error', data['message'], 'error');

                    }
                },
                error: function(data) {
                    $('#ai_generate').prop('disabled', false);
                    $("#ai_generate").empty();
                    var html = `{{ __('Generate Image') }}`;
                    $("#ai_generate").append(html);
                    console.log(data)
                }
            });
        });

        function preventAccess() {
            toastrs('error', 'Permission Denied.', 'error');
        }
    </script>
@endpush
