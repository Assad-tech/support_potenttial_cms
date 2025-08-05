@extends('backend.layout.master')
@section('title', 'Why We Are')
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
                    <h1 class="page-title"> Manage Why We Are</h1>
                    <div class="btn-toolbar"></div>
                </div>
            </header><!-- /.page-title-bar -->
            <!-- .page-section -->
            <div class="page-section">
                <!-- .card -->
                <div class="card card-fluid bg-light">
                    <!-- .card-header -->
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-12">
                                <form id="aboutus-form"
                                    action="{{ route('admin.update.why-we-are-image', $image->id ?? null) }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="type" value="why_we_are_image">
                                    <div class="row pb-3">
                                        <div class="col-sm-6">
                                            <!-- Image -->
                                            <div class="form-group">
                                                <h4>Side Image</h4>
                                                <input type="file" class="form-control dropify" name="image"
                                                    data-default-file="{{ isset($image->image) ? asset('front/assets/images/' . $image->image) : asset('front/assets/images/default.png') }}">
                                                @error('image')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                                @error('type')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <button type="submit" class="btn btn-success">Update</button>
                                        </div>
                                </form>
                            </div>
                        </div>
                    </div><!-- /.card-header -->
                    <hr>
                    <!-- .card-body -->
                    <div class="card-body p-0 mt-2">
                        @php
                            $i = 1;
                        @endphp
                        <div class="row">
                            <div class="col-md-12 my-2">
                                <a href="{{ route('admin.why-we-are.add') }}" class="btn btn-primary ">Add New</a>
                            </div>
                            <div class="col-md-12">
                                <!-- .table -->
                                <table id="dt-responsive" class="table dt-responsive nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Title</th>
                                            <th>Description</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($whyWeAre as $index => $point)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $point->title ?? 'N/A' }}</td>
                                                <td>
                                                    <span title="{{ strip_tags($point->content) }}">
                                                        {!! Str::limit($point->content, 90) !!}
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('admin.why-we-are.edit', $point->id) }}"
                                                        class="btn btn-sm btn-info">Edit</a>
                                                    <a href="{{ route('admin.why-we-are.delete', $point->id) }}"
                                                        class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Are you sure you want to delete this?')">Delete</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>#</th>
                                            <th>Title</th>
                                            <th>Description</th>
                                            <th>Action</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div><!-- /.card -->
                </div><!-- /.page-section -->
            </div><!-- /.page-inner -->

        </div><!-- /.page -->
    @endsection

    @push('custom_js')
        <script src="{{ asset('admin/assets/vendor/datatables.net/js/jquery.dataTables.min.js') }}"></script>
        <script src="{{ asset('admin/assets/vendor/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
        <script src="{{ asset('admin/assets/vendor/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}">
        </script>
        <script src="{{ asset('admin/assets/javascript/pages/dataTables.bootstrap.js') }}"></script>
        <script>
            $(document).ready(function() {
                $('#dt-responsive').DataTable({
                    responsive: true,
                    autoWidth: false,
                    dom: "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                        "<'table-responsive'tr>" +
                        "<'row align-items-center'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 d-flex justify-content-end'p>>",
                    language: {
                        paginate: {
                            previous: '<i class="fa fa-lg fa-angle-left"></i>',
                            next: '<i class="fa fa-lg fa-angle-right"></i>'
                        }
                    },
                });
            });
        </script>

        <script>
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
        </script>
    @endpush
