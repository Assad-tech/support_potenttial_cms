@extends('backend.layout.master')
@section('title', 'About Us')
@push('custom_css')
@endpush
@section('content')
    <div class="page bg-white">
    
        {{-- AboutUs and Me Section --}}
        <!-- .page-inner -->
        <div class="page-inner">
            <!-- .page-title-bar -->
            <header class="page-title-bar">
                <div class="d-flex justify-content-between">
                    <h1 class="page-title"> Manage About Us </h1>
                    <div class="btn-toolbar"></div>
                </div>
            </header><!-- /.page-title-bar -->
            <!-- .page-section -->
            <div class="page-section">
                <!-- .card -->
                <div class="card card-fluid bg-light">
                    <!-- .card-header -->
                    <div class="card-header nav-scroller">
                        <!-- .nav-tabs -->
                        <ul class="nav nav-tabs card-header-tabs">
                            <li class="nav-item">
                                <a class="nav-link active show" data-toggle="tab" href="#about-us">About Us</a>
                            </li>
                            {{-- <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#about-me">About Me</a>
                            </li> --}}
                        </ul><!-- /.nav-tabs -->
                    </div><!-- /.card-header -->
                    <!-- .card-body -->
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane fade active show" id="about-us" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-12">
                                        <form id="aboutus-form"
                                            action="{{ route('admin.update.about-us', $about->id ?? null) }}"
                                            method="POST" enctype="multipart/form-data">
                                            @csrf

                                            <div class="row pb-3">
                                                <div class="col-sm-12">
                                                    <!-- Heading -->
                                                    <div class="form-group">
                                                        <h4>Heading</h4>
                                                        <input type="text" class="form-control"
                                                            value="{{ old('title', $about->title ?? '') }}" name="title"
                                                            placeholder="Enter Heading" id="title">
                                                        @error('title')
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row pb-3">
                                                <div class="col-sm-12">
                                                    <!-- About Us Description -->
                                                    <div class="form-group">
                                                        <h4>Description</h4>
                                                        <textarea name="description" class="form-control summernote-editor" id="" placeholder="Enter Description">
                                                            {{ old('description', $about->content ?? '') }}
                                                        </textarea>

                                                        @error('description')
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <!-- About Us More Description -->
                                                    <div class="form-group">
                                                        <h4>Additional Description <small class="text-muted"
                                                                style="font-size: 12px"
                                                                placeholder="Define Additional Description">(Optional)</small>
                                                        </h4>
                                                        <textarea name="more_description" class="form-control summernote-editor" id="">
                                                            {{ old('more_description', $about->more_content ?? '') }}
                                                        </textarea>

                                                        @error('more_description')
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- <div class="row pb-3">
                                                <div class="col-sm-6">
                                                    <!-- Image -->
                                                    <div class="form-group">
                                                        <h4>Image</h4>
                                                        <input type="file"
                                                            class="form-control dropify @error('image') is-invalid @enderror"
                                                            name="image"
                                                            data-default-file="{{ isset($about->image) ? asset('front/assets/images/' . $about->image) : asset('front/assets/images/default.png') }}">


                                                        @error('image')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div> --}}

                                            <button type="submit" class="btn btn-primary">Update</button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            {{-- <div class="tab-pane fade" id="about-me" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-12">
                                        <form id="aboutme-form"
                                            action="{{ route('admin.update.about-me', $aboutMe->id ?? null) }}"
                                            method="POST" enctype="multipart/form-data">

                                            @csrf

                                            <div class="row pb-3">
                                                <div class="col-sm-12">
                                                    <!-- Heading -->
                                                    <div class="form-group">
                                                        <h4>Heading</h4>
                                                        <input type="text" class="form-control" name="about_me_heading"
                                                            value="{{ $aboutMe->heading ?? '' }}" id="aboutme-heading">
                                                        @error('about_me_heading')
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row pb-3">
                                                <div class="col-sm-12">
                                                    <!-- About Me Description -->
                                                    <div class="form-group">
                                                        <h4>Description</h4>
                                                        <textarea name="about_me_description" class="form-control summernote-editor" id="summernote-aboutme-description">
                                                            {!! old('description', $aboutMe->description ?? '') !!}
                                                        </textarea>
                                                        @error('about_me_description')
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row pb-3">
                                                <div class="col-sm-6">
                                                    <!-- Image -->
                                                    <div class="form-group">
                                                        <h4>Image</h4>
                                                        <input type="file"
                                                            class="form-control dropify @error('image') is-invalid @enderror"
                                                            name="image"
                                                            data-default-file="{{ isset($aboutMe) && $aboutMe->image ? asset('front/assets/images/' . $aboutMe->image) : asset('front/assets/images/default.png') }}">

                                                        @error('image')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <button type="submit" class="btn btn-primary">Update</button>
                                        </form>
                                    </div>
                                </div>
                            </div> --}}
                        </div>
                    </div><!-- /.card-body -->

                </div><!-- /.card -->
            </div><!-- /.page-section -->
        </div><!-- /.page-inner -->

    </div><!-- /.page -->
@endsection

@push('custom_js')
    <script>
        $('form').on('submit', function() {
            $('.summernote-editor').each(function() {
                const code = $(this).summernote('code');
                $(this).val(code);
            });
        });
    </script>
@endpush
