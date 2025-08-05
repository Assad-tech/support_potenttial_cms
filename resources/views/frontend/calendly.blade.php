@extends('frontend.layouts.master')

@section('title', 'Calendly')

@push('custom_css')
@endpush
@section('content')

    <!-- Calendly inline widget begin -->
    <div class="calendly-inline-widget"
        data-url="https://calendly.com/angela-
supportingpotential/clarity-call?hide_event_type_details=1&hide_gdpr_banner=1"
        style="min-
width:320px;height:700px;"></div>
    <script type="text/javascript" src="https://assets.calendly.com/assets/external/widget.js" async></script>
    <!-- Calendly inline widget end -->
@endsection

@push('custom_js')
@endpush
