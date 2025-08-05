@extends('backend.layout.master')
@section('title', 'Pain Points We Solve')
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
                    <h1 class="page-title"> Manage Pain Points We Solve</h1>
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
                                    action="{{ route('admin.update.pain-points-desc', $description->id ?? null) }}"
                                    method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="type" value="pain_points_desc">
                                    <div class="row pb-3">
                                        <div class="col-sm-12">
                                            <!-- Pain Points Description -->
                                            <div class="form-group">
                                                <h5>Paint Points Description</h5>
                                                <textarea name="more_description" class="form-control summernote-editor" id="" placeholder="Enter Description">
                                                            {{ old('description', $description->more_content ?? '') }}
                                                        </textarea>

                                                @error('more_description')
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
                                <a href="{{ route('admin.pain-points.add') }}" class="btn btn-primary ">Add New Point</a>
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
                                        @foreach ($painPoints as $index => $point)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $point->title ?? 'N/A' }}</td>
                                                <td>
                                                    <span title="{{ strip_tags($point->content) }}">
                                                        {!! Str::limit($point->content, 90) !!}
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('admin.pain-points.edit', $point->id) }}"
                                                        class="btn btn-sm btn-info">Edit</a>
                                                    <a href="{{ route('admin.pain-points.delete', $point->id) }}"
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
