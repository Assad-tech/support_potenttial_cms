@extends('backend.layout.master')
@section('title', 'Time To Call')
@push('custom_css')
@endpush
@section('content')
    @php
        use Illuminate\Support\Str;
    @endphp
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
                        <h1 class="page-title"> Manage Time to Call</h1>
                        {{-- <a href="{{ route('admin.create.testimonials') }}" class="btn btn-primary ">Add New Testimonial</a> --}}
                    </div>
                    <!-- .card-body -->
                    <div class="card-body">
                        <form action="{{ route('admin.update.time-to-call', $content->id ?? '') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row">

                                {{-- ─────────── Title (Summernote) ─────────── --}}
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <h4>Title</h4>
                                        <div id="summernote-title" data-toggle="summernote" data-placeholder="Enter Title"
                                            data-height="80">
                                            {!! old('title', $content->title ?? '') !!}
                                        </div>
                                        <input type="hidden" name="title" id="title">
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- ─────────── Description (Summernote) ─────────── --}}
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <h4>Description</h4>
                                        <div id="summernote-description" data-toggle="summernote"
                                            data-placeholder="Enter Description" data-height="150">
                                            {!! old('description', $content->content ?? '') !!}
                                        </div>
                                        <input type="hidden" name="description" id="description">
                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    {{-- Image --}}
                                    <div class="form-group">
                                        <h4>Side Image</h4>
                                        <input type="file" name="side_image" class="form-control dropify"
                                            data-default-file="{{ isset($content->image) ? asset('front/assets/images/' . $content->image) : asset('front/assets/images/default.png') }}">
                                        @error('side_image')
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
                        hidden: '#more_description',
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
