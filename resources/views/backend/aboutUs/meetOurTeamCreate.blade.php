@extends('backend.layout.master')
@section('title', 'Add New Member')
@push('custom_css')
@endpush
@section('content')

    <!-- .page -->
    <div class="page bg-white">
        <!-- .page-inner -->
        <div class="page-inner">
            <!-- .page-title-bar -->
            <header class="page-title-bar">
                <div class="d-flex justify-content-between">
                    <h1 class="page-title"> Add New Member </h1>
                    <div class="btn-toolbar">
                        {{-- <button type="button" class="btn btn-primary">Add team</button> --}}
                    </div>
                </div>
            </header><!-- /.page-title-bar -->
            <!-- .page-section -->
            <div class="page-section">
                <!-- .card -->
                <div class="card card-fluid bg-light">
                    <!-- .card-body -->
                    <div class="card-body">
                        <form id="aboutus-form" action="{{ route('admin.meet-our-team.store') }}"
                            method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row pb-3">
                                <div class="col-sm-6">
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
                                <div class="col-sm-6">
                                    <!-- About Us Description -->
                                    <div class="form-group">
                                        <h4>Description</h4>
                                        <textarea name="description" class="form-control" id="" placeholder="Enter Description">
                                            {{ old('description', $about->content ?? '') }}
                                        </textarea>
                                        @error('description')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                {{-- <div class="col-sm-6">
                                    <!-- About Us More Description -->
                                    <div class="form-group">
                                        <h4>Additional Description <small class="text-muted" style="font-size: 12px"
                                                placeholder="Define Additional Description">(Optional)</small>
                                        </h4>
                                        <textarea name="more_description" class="form-control" id="">
                                            {{ old('more_description', $about->more_content ?? '') }}
                                        </textarea>
                                        @error('more_description')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div> --}}

                                <div class="col-sm-6">
                                    <!-- Image -->
                                    <div class="form-group">
                                        <h4>Image</h4>
                                        <input type="file"
                                            class="form-control dropify" name="image"
                                            data-default-file="{{ isset($about->image) ? asset('front/assets/images/' . $about->image) : asset('front/assets/images/default.png') }}">
                                        @error('image')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">Save</button>
                        </form>
                    </div><!-- /.card-body -->

                </div><!-- /.card -->
            </div><!-- /.page-section -->
        </div><!-- /.page-inner -->
    </div><!-- /.page -->


@endsection

@push('custom_js')
    <script>
        $(document).ready(function() {
            $(document).on('theme:init', function() {
                new SummernoteDemo();
            });

            // Initialize the correct summernote ID
            $('#summernote-banner').summernote({
                placeholder: 'Enter Banner Description',
                height: 150
            });

            // Sync summernote content to hidden input before form submit
            $('form').on('submit', function() {
                $('#banner_description').val($('#summernote-banner').summernote('code'));
            });
        });
    </script>
@endpush
