@extends('backend.layout.master')
@section('title', 'Update Content')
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
                    <h1 class="page-title"> Update Content</h1>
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
                        <form action="{{ route('admin.update.knowledge-hub', $info->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                {{-- Heading --}}
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <h4>Banner Heading</h4>
                                        <div id="summernote-heading" data-toggle="summernote"
                                            data-placeholder="Enter banner heading" data-height="100">
                                            {!! old('banner_heading', $info->banner_heading ?? '') !!}
                                        </div>
                                        <input type="hidden" name="banner_heading" id="banner_heading">
                                        @error('banner_heading')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <h4>Heading</h4>
                                        <input type="text" name="heading" class="form-control"
                                            placeholder="Enter heading"
                                            value="{{ old('heading', $info->heading ?? '') }}">
                                        @error('heading')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <h4>Content</h4>
                                        <div id="summernote-content" data-toggle="summernote"
                                            data-placeholder="Enter Content" data-height="350">
                                            {!! old('content', $info->description ?? '') !!}
                                        </div>
                                        <input type="hidden" name="content" id="content">
                                        @error('content')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                {{-- Icon --}}
                                {{-- <div class="col-sm-6">
                                    <div class="form-group">
                                        <h4>Icon Image</h4>
                                        <input type="file" name="icon_image" class="form-control dropify"
                                            data-default-file="{{ asset('front/assets/images/services/' . $info->icon) }}">
                                        @error('icon_image')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div> --}}
                            </div>
                            <button type="submit" class="btn btn-primary">Update</button>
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
            // Initialize both editors
            $('#summernote-heading').summernote({
                placeholder: 'Enter banner heading',
                height: 100
            });

            $('#summernote-content').summernote({
                placeholder: 'Enter content',
                height: 350
            });

            // Sync both editors to hidden fields before form submit
            $('form').on('submit', function() {
                $('#banner_heading').val($('#summernote-heading').summernote('code'));
                $('#content').val($('#summernote-content').summernote('code'));
            });
        });
    </script>
@endpush
