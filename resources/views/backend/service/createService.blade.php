@extends('backend.layout.master')
@section('title', 'Add new service')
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
                    <h1 class="page-title"> Add new Service </h1>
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
                        <form action="{{ route('admin.store.services') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                {{-- Heading --}}
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <h4>Banner Heading</h4>
                                        <div id="summernote-heading" data-toggle="summernote"
                                            data-placeholder="Enter banner heading" data-height="100">
                                            {!! old('banner_heading', $content->banner_heading ?? '') !!}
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
                                            value="{{ old('heading', $content->heading ?? '') }}">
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
                                            {!! old('content', $content->content ?? '') !!}
                                        </div>
                                        <input type="hidden" name="content" id="content">
                                        @error('content')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                {{-- url --}}
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <h4>Link</h4>
                                        <input type="text" name="link" class="form-control" placeholder="Enter link"
                                            value="{{ old('link', $content->link ?? '') }}">
                                        @error('link')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <h4>Link Text</h4>
                                        <input type="text" name="link_text" class="form-control" placeholder="Enter link_text"
                                            value="{{ old('link_text', $content->link_text ?? '') }}">
                                        @error('link_text')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                {{-- Icon --}}
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <h4>Icon Image</h4>
                                        <input type="file" name="icon_image" class="form-control dropify">
                                        @error('icon_image')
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
            // Initialize both editors
            $('#summernote-heading').summernote({
                placeholder: 'Enter banner heading',
                height: 100
            });

            $('#summernote-content').summernote({
                placeholder: 'Enter content',
                height: 350,
                callbacks: {
                    onImageUpload: function(files) {
                        uploadImage(files[0]);
                    }
                }
            });

            function uploadImage(file) {
                var data = new FormData();
                data.append("file", file);
                data.append("_token", "{{ csrf_token() }}");

                $.ajax({
                    url: "{{ route('admin.upload.image') }}",
                    type: "POST",
                    data: data,
                    contentType: false,
                    processData: false,
                    success: function(url) {
                        $('#summernote').summernote('insertImage', url);
                    },
                    error: function(xhr) {
                        alert("Image upload failed");
                    }
                });
            }

            // Sync both editors to hidden fields before form submit
            $('form').on('submit', function() {
                $('#banner_heading').val($('#summernote-heading').summernote('code'));
                $('#content').val($('#summernote-content').summernote('code'));
            });
        });
    </script>
@endpush
