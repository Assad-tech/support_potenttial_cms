@extends('backend.layout.master')
@section('title', 'Faqs')
@push('custom_css')
@endpush
@section('content')

    <!-- .page -->
    <div class="page bg-white">

        {{-- FAQs --}}
        <!-- .page-inner -->
        <div class="page-inner">
            <!-- .page-title-bar -->
            <header class="page-title-bar">
                <h1 class="page-title"> Manage FAQs</h1>
                {{-- <p class="text-muted"> Resize your browser window to see it in action. </p><!-- /title --> --}}
            </header><!-- /.page-title-bar -->
            <!-- .page-section -->
            <div class="page-section">
                <!-- .card -->
                {{-- ──────────── COVID section ─────────── --}}
                <div class="card card-fluid bg-light">
                    <div class="card-header">
                        <h4>COVID Section</h4>
                    </div>
                    <div class="card-body">

                        <form action="{{ route('admin.update.covid-section',$covid->id??'') }}" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <h5>Heading</h5>
                                        <input type="text" name="heading"
                                            class="form-control @error('heading') is-invalid @enderror"
                                            placeholder="Enter Heading"
                                            value="{{ old('heading', $covid->heading ?? '') }}">
                                        @error('heading')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <h5>Sub Heading</h5>
                                        <input type="text" name="sub_heading"
                                            class="form-control @error('sub_heading') is-invalid @enderror"
                                            placeholder="Enter Sub Heading"
                                            value="{{ old('sub_heading', $covid->content ?? '') }}">
                                        @error('sub_heading')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <h5>Video Link</h5>
                                        <input type="text" name="video_link"
                                            class="form-control @error('video_link') is-invalid @enderror"
                                            placeholder="Enter Video Link"
                                            value="{{ old('video_link', $covid->link ?? '') }}">
                                        @error('video_link')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </form>
                    </div>
                </div>
                <div class="card card-fluid bg-light">
                    <!-- .card-header -->
                    <div class="card-header">
                        <a href="{{ route('admin.add.media-faq') }}" class="btn btn-primary ">Add New FAQ</a>
                    </div>
                    @php
                        $i = 1;
                    @endphp
                    <!-- .card-body -->
                    <div class="card-body">
                        <!-- .table -->
                        <table id="faqs-responsive" class="table dt-responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th> Question </th>
                                    <th> Answer </th>
                                    <th> Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $i = 1; @endphp
                                @foreach ($faqs as $data)
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>
                                            <span data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="{{ $data->heading }}">
                                                {{ Str::limit($data->heading ?? 'N/A', 40, '...') }}
                                            </span>
                                        </td>
                                        <td>
                                            <span data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="{{ strip_tags($data->content) }}">
                                                {!! Str::limit(strip_tags($data->content ?? 'N/A'), 40, '...') !!}
                                            </span>
                                        </td>

                                        <td>
                                            <div class="d-flex">
                                                <a href="{{ route('admin.edit.media-faq', $data->id) }}"
                                                    class="btn btn-info btn-sm m-1">Edit</a>
                                                <a href="{{ route('admin.delete.media-faq', $data->id) }}"
                                                    onclick="return confirm('Are you sure you want to delete this?')"
                                                    class="btn btn-danger btn-sm m-1">Delete</a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>#</th>
                                    <th> Question </th>
                                    <th> Answer </th>
                                    <th> Action</th>
                                </tr>
                            </tfoot>
                        </table><!-- /.table -->
                    </div><!-- /.card-body -->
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
        $(document).ready(function() {
            $('#faqs-responsive').DataTable({
                responsive: false,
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
