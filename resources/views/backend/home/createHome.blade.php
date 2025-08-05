@extends('backend.layout.master')
@section('title', 'Landing Page')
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
                    <h1 class="page-title"> Landing Page </h1>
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
                        <form action="{{ route('admin.update.landing-page') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-sm-12">
                                    {{-- Heading --}}
                                    <div class="form-group">
                                        <h4>Heading</h4>
                                        <input type="text" name="heading" class="form-control"
                                            placeholder="Enter Landing Page Heading"
                                            value="{{ old('heading', $heading->content ?? '') }}">
                                        @error('heading')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    {{-- Page Description --}}
                                    <div class="form-group">
                                        <h4>Page Description</h4>
                                        <div id="summernote-banner" data-toggle="summernote"
                                            data-placeholder="Enter Page Description" data-height="150">
                                            {!! old('page_description', $desc->content ?? '') !!}
                                        </div>
                                        <input type="hidden" name="page_description" id="page_description">
                                        @error('page_description')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                {{-- Side Heading 1 --}}
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <h4>Side Heading 1</h4>
                                        <input type="text" name="side_heading_1" class="form-control"
                                            placeholder="Enter Side Heading 1"
                                            value="{{ old('side_heading_1', $sideHeading1->content ?? '') }}">
                                        @error('side_heading_1')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <h4>Side Heading 2</h4>
                                        <input type="text" name="side_heading_2" class="form-control"
                                            placeholder="Enter Side Heading 2"
                                            value="{{ old('side_heading_2', $sideHeading2->content ?? '') }}">
                                        @error('side_heading_2')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <h4>Side Heading 2</h4>
                                        <input type="text" name="side_heading_3" class="form-control"
                                            placeholder="Enter Side Heading 3"
                                            value="{{ old('side_heading_3', $sideHeading3->content ?? '') }}">
                                        @error('side_heading_3')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Banner --}}
                                {{-- <div class="col-sm-6">
                                    <div class="form-group">
                                        <h4>Banner</h4>
                                        <input type="file" name="banner_image" class="form-control dropify">
                                        @error('banner_image')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div> --}}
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

            // Update the hidden input when the form is submitted
            $('form').on('submit', function() {
                $('#page_description').val($('#summernote-banner').summernote('code'));
            });
        });
    </script>
@endpush
