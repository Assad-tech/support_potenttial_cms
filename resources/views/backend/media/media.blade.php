@extends('backend.layout.master')
@section('title', 'Media')
@push('custom_css')
@endpush
@section('content')
    <!-- .page -->
    <div class="page bg-white">
        <!-- .page-inner -->
        <div class="page-inner">
            <!-- .page-title-bar -->
            <header class="page-title-bar">
                {{-- <p class="text-muted"> Resize your browser window to see it in action. </p><!-- /title --> --}}
            </header><!-- /.page-title-bar -->
            <!-- .page-section -->
            <div class="page-section">
                <!-- .card -->
                <div class="card card-fluid bg-light">
                    <!-- .card-header -->
                    <div class="card-header d-flex justify-content-between">
                        <h1 class="page-title"> Manage Media</h1>
                        {{-- <a href="{{ route('admin.create.testimonials') }}" class="btn btn-primary ">Add New Testimonial</a> --}}
                    </div>
                    <!-- .card-body -->
                    <div class="card-body">
                        <form action="{{ route('admin.update.media-section', $content->id ?? '') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <h5>Heading</h5>
                                        <input type="text" class="form-control @error('heading') is-invalid @enderror"
                                            value="{{ old('heading', $content->heading ?? '') }}" name="heading"
                                            id="heading" placeholder="Enter Heading">
                                        @error('heading')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- ─────────── Description (Summernote) ─────────── --}}
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <h5>Description</h5>
                                        <div id="summernote-description" data-toggle="summernote"
                                            data-placeholder="Enter Description" data-height="150">
                                            {!! old('description', $content->content ?? '') !!}
                                        </div>
                                        <input type="hidden" name="description" id="description">
                                        @error('description')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- ─────────── Side Description (Summernote, optional) ─────────── --}}
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <h5>Side Content</h5>
                                        <div id="summernote-more-description" data-toggle="summernote"
                                            data-placeholder="Enter Side Content " data-height="150">
                                            {!! old('side_content', $content->side_content ?? '') !!}
                                        </div>
                                        <input type="hidden" name="side_content" id="side_content">
                                        @error('side_content')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- ─────────── Link and Icon ─────────── --}}
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <h5>Link</h5>
                                        <input type="text" name="link"
                                            class="form-control @error('link') is-invalid @enderror"
                                            placeholder="Enter Link" value="{{ old('link', $content->link ?? '') }}">
                                        @error('link')
                                            <div class="invalid-feedback">{{ $message }}</div>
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

            // Wait for your theme to finish loading (if you rely on 'theme:init').
            $(document).on('theme:init', function() {
                new SummernoteDemo(); // your theme’s helper, if needed
                initSummernotes(); // our custom setup
            });

            // If you AREN’T firing 'theme:init', call directly:
            initSummernotes();

            function initSummernotes() {
                const editors = [{
                        div: '#summernote-title',
                        hidden: '#title',
                        height: 80
                    },
                    {
                        div: '#summernote-description',
                        hidden: '#description',
                        height: 150
                    },
                    {
                        div: '#summernote-more-description',
                        hidden: '#side_content',
                        height: 150
                    }
                ];

                editors.forEach(e => {
                    $(e.div).summernote({
                        height: e.height,
                        placeholder: $(e.div).data('placeholder')
                    });
                });

                // Push Summernote HTML into hidden inputs right before submit
                $('form').on('submit', function() {
                    editors.forEach(e => {
                        $(e.hidden).val($(e.div).summernote('code'));
                    });
                });
            }
        });
    </script>
@endpush
