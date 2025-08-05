@extends('backend.layout.master')
@section('title', 'Update blog')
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
                    <h1 class="page-title"> Update blog </h1>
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
                        <form action="{{ route('admin.update.blogs', $content->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="row">
                                        {{-- Name --}}
                                        <div class="col-sm-8">
                                            <div class="form-group">
                                                <h4>Blog Name</h4>
                                                <input type="text" name="name" class="form-control"
                                                    placeholder="Enter Product Name"
                                                    value="{{ old('name', $content->title ?? '') }}">
                                                @error('name')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                                <h4>Category</h4>
                                                <select name="category_id" class="form-control" id="">
                                                    <option value="">Select Category</option>
                                                    @foreach ($categories as $category)
                                                        <option value="{{ $category->id }}"
                                                            {{ old('category_id', $content->blog_category_id) == $category->id ? 'selected' : '' }}>
                                                            {{ $category->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('category_id')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        {{-- Summary --}}
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <h4>Summary</h4>
                                                <textarea name="summary" class="form-control" id="" placeholder="Enter Summary">{{ old('summary', $content->summary ?? '') }}</textarea>
                                                @error('summary')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        {{-- Description --}}
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <h4>Description</h4>
                                                <div id="summernote-description" data-toggle="summernote"
                                                    data-placeholder="Enter Description" data-height="150">
                                                    {!! old('description', $content->body ?? '') !!}
                                                </div>
                                                <input type="hidden" name="description" id="description">
                                                @error('description')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        {{-- Image --}}
                                        <div class="col-sm-8">
                                            <div class="form-group">
                                                <h4>Blog Image</h4>
                                                <input type="file" name="image" class="form-control dropify"
                                                    data-default-file="{{ asset('front/assets/images/blogs/' . $content->image) }}">
                                                @error('image')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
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
            $(document).on('theme:init', function() {
                new SummernoteDemo();
            });
            $('#summernote-description').summernote({
                placeholder: 'Enter Description',
                height: 150
            });

            // Fix here: sync summernote-description to description input
            $('form').on('submit', function() {
                $('#description').val($('#summernote-description').summernote('code'));
            });
        });
    </script>
@endpush
