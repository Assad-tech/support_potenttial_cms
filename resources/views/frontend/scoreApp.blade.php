@extends('frontend.layouts.master')

@section('title', 'Score App')

@push('custom_css')
@endpush
@section('content')
    <div data-sa-url="https://e46017e6-bdee-4d75-8825-
ebf10b588d25.scoreapp.com/?sa_target=_top" data-sa-view="inline"
        style="max-width: 100%; 
width: 100%" data-sa-auto-height="1"></div>
    <script src="https://static.scoreapp.com/js/integration/v1/embedding.js?v=4AFn9H"></script>

@endsection

@push('custom_js')
@endpush
