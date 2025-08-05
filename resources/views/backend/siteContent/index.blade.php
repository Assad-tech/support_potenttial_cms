@extends('backend.layout.master')
@section('title', 'Site Content')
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
                    <h1 class="page-title"> Manage Site Content </h1>
                    <div class="btn-toolbar">
                    </div>
                </div>
            </header><!-- /.page-title-bar -->
            <!-- .page-section -->
            <div class="page-section">
                <!-- .card -->
                <div class="card card-fluid bg-light">
                    <!-- .card-body -->
                    <div class="card-body">
                        <form action="{{ route('admin.site-content.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            {{-- Logos --}}
                            <div class="row">
                                <div class="col-sm-6">
                                    <h5>Header logo</h5>
                                    <div class="form-group">
                                        <input type="file"
                                            class="form-control dropify @error('content.logo') is-invalid @enderror"
                                            name="content[logo]"
                                            data-default-file="{{ isset($contents['logo']) ? asset('front/assets/images/' . $contents['logo']) : '' }}">
                                    </div>
                                    @error('content.logo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-sm-6">
                                    <h5>Footer logo</h5>
                                    <div class="form-group">
                                        <input type="file"
                                            class="form-control dropify @error('content.footer_logo') is-invalid @enderror"
                                            name="content[footer_logo]"
                                            data-default-file="{{ isset($contents['footer_logo']) ? asset('front/assets/images/' . $contents['footer_logo']) : '' }}">
                                    </div>
                                    @error('content.footer_logo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Contact Info --}}
                            <div class="row pb-3">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <h5>Email</h5>
                                        <input type="email" placeholder="Enter Email"
                                            class="form-control @error('content.email') is-invalid @enderror"
                                            name="content[email]" value="{{ $contents['email'] ?? '' }}">
                                        @error('content.email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <h5>Phone</h5>
                                        <input type="text"
                                            class="form-control @error('content.phone') is-invalid @enderror"
                                            name="content[phone]" placeholder="Enter Phone"
                                            value="{{ $contents['phone'] ?? '' }}">
                                        @error('content.phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <h5>Copyright</h5>
                                        <input type="text" placeholder="Enter Copyright"
                                            class="form-control @error('content.copyright') is-invalid @enderror"
                                            name="content[copyright]" value="{{ $contents['copyright'] ?? '' }}">
                                        @error('content.copyright')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <!-- Linkedin -->
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <h4 for="Linkedin">Linkedin</h4>
                                        <input name="content[linkedin]" class="form-control"
                                            value="{{ $contents['linkedin'] ?? '' }}" placeholder="Enter Linkedin URL">
                                        @error('content.linkedin')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <h5>Address</h5>
                                        <textarea name="content[address]" class="form-control @error('content.address') is-invalid @enderror"
                                            placeholder="Enter Address">{{ $contents['address'] ?? '' }}</textarea>
                                        @error('content.address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                {{-- @dd($contents) --}}
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <h4>Description</h4>
                                        <textarea id="description-summernote" name="content[description]" class="summernote" placeholder="Enter Description">{!! old('content.description', $contents['description'] ?? '') !!}</textarea>
                                        @error('content.description')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <!-- Testimonials -->
                            <div class="row">
                                <div class="col-md-12">
                                    <h3>Testimonials</h3>
                                </div>
                                <!-- Testimonial Heading -->
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <h4 for="Testimonial Heading">Testimonial Heading</h4>
                                        <input name="content[testimonial_heading]" class="form-control"
                                            value="{{ $contents['testimonial_heading'] ?? '' }}"
                                            placeholder="Enter Testimonial Heading">
                                        @error('content.testimonial_heading')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Testimonial Description -->
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <h4>Testimonial Description</h4>
                                        <textarea id="testimonial-summernote" name="content[testimonial_description]" class="summernote"
                                            placeholder="Enter Testimonial Description">{!! old('content.testimonial_description', $contents['testimonial_description'] ?? '') !!}</textarea>
                                        @error('content.testimonial_description')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                            </div>
                            <hr>
                            <!-- Services -->
                            <div class="row">
                                <div class="col-md-12">
                                    <h3>Services</h3>
                                </div>
                                <!-- Service Heading -->
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <h4 for="Service Heading">Service Heading</h4>
                                        <input name="content[service_heading]" class="form-control"
                                            value="{{ $contents['service_heading'] ?? '' }}"
                                            placeholder="Enter Service Heading">
                                        @error('content.service_heading')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Service Description -->
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <h4>Service Description</h4>
                                        <textarea id="testimonial-summernote" name="content[service_description]" class="summernote"
                                            placeholder="Enter Description">{!! old('content.service_description', $contents['service_description'] ?? '') !!}</textarea>
                                        @error('content.service_description')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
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
        $(function() {
            // 1 – Initialise every Summernote with the shared class
            $('.summernote').summernote({
                height: 100,
                placeholder: 'Enter text…'
            });

            // 2 – Before submit, push each editor’s HTML back into its original <textarea>
            $('form').on('submit', function() {
                $('.summernote').each(function() {
                    const $editor = $(this);
                    $editor.val($editor.summernote('code'));
                });
            });
        });
    </script>
@endpush
