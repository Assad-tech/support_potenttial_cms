@extends('frontend.layouts.master')
@section('title', 'Service Details')
@push('custom_css')
@endpush
@section('content')
    <section class="banner-pad">
        <div class="container">
            <div class="row banner-row">
                <div class="col-md-8" data-aos="fade-right" data-aos-duration="1000">
                    {{-- @dd($service) --}}
                    {!! $service->banner_heading ?? '' !!}
                    {{-- <h1 class="inner-h">NDIS Critical <span>Systems Audit</span> </h1> --}}
                </div>
                <div class="col-md-4 clarity-btn aos-init aos-animate" data-aos="fade-left" data-aos-duration="1000">
                    <a class="btn crm-btn ml-auto" href="{{ $service->link ?? '#' }}" style="width: fit-content;">
                        {{ $service->link_text ?? 'Book Now' }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    {!! $service->description ?? '' !!}

    {{-- <section class="critical-sec ">
        <div class="container">
            <div class="row">
                <div class="col-md-6" data-aos="fade-right" data-aos-duration="1000">
                    <div class="about-cont">
                        <ul>
                            <li>This isn't about ticking boxes. It's about building a business that works.​</li>
                            <li>Running an NDIS business is hard.​</li>
                            <li>Margins are tight. ​ </li>
                            <li>Compliance pressures are constant. ​</li>
                            <li>Your team is stretched.​</li>
                            <li>And if you're being honest, you're making it up as you go more often than you'd like.​</li>
                        </ul>
                        <p>The NDIS Systems Audit is critical and your moment to stop guessing and start leading with
                            clarity.​</p>
                        <p>This isn't a NDIS compliance audit. It's a deep dive into quality and sustainability, built for
                            business owners, not just Quality Managers.​</p>
                        <p>Most NDIS Providers Are Running at Risk, and Don't Know It Yet​</p>
                        <p>Most providers think they're compliant. But compliance doesn't guarantee quality. It doesn't
                            prevent burnout, turnover, inefficiency, or financial waste.​</p>
                        <p>The most common feedback we hear is "I knew we had issues… but I had no idea how deep they
                            went."​</p>
                        <p>Ever feel like you're solving the same problem again and again? That's a sign you're treating
                            symptoms, not causes. If you're constantly facing: ​</p>
                        <ul>
                            <li>Missed deadlines ​ </li>
                            <li>Constant complaints ​ </li>
                            <li>Chaotic shifts​</li>
                            <li>Exhausted staff​</li>
                            <li>Paperwork panic every time an NDIS internal audit is mentioned.</li>
                        </ul>
                        <p>Then what you need isn't another bandaid. You need a precise, honest diagnostic of how your
                            business is functioning.​</p>
                    </div>
                </div>

                <div class="col-md-6 critical-img" data-aos="fade-left" data-aos-duration="1000">
                    <div class="critical-box">
                        <p>Supporting Potential has provided us with quality work, taking time to understand our needs as a
                            business, and supporting our cultural values and providing all our staff with a culturally safe
                            space to explore changes and direction of our service. Selena, Director Youth-Led Services</p>
                    </div>
                    <img src="assets/images/critical1.jpg" alt="" />
                    <div class="critical-box-2">
                        <p>“As a new provider, we needed more than compliance — we needed a partner who could guide us
                            through growth with confidence. Angela and the team at Supporting Potential delivered exactly
                            that. From post-audit policy review to clinical governance, system implementation, and launching
                            our first ILO service, their insight has been invaluable. Their flexible, as-needed model has
                            allowed us to stay agile while accessing the kind of expertise that’s usually out of reach for
                            small providers. They don’t just know the sector — they help shape it.” </p>
                        <strong>Jo, Business Unit Manager, NNA Direct Support Services </strong>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="critical-sec2">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12 col-12 " data-aos="fade-right" data-aos-duration="1000">
                    <div class="crm-content">
                        <div class="crm-box ">
                            <h2>Critical System Audit Cont.</h2>
                            <p>This is not a template or generic checklist. It’s a business-first review of what’s working —
                                and what’s quietly costing you thousands. We review:​</p>
                            <ul>
                                <li>Compliance Pressure Points - Are Your Systems Embedded or Just on Paper?​</li>
                                <li>Operational Efficiency - Where are you bleeding time, money, and energy?​</li>
                                <li>Leadership and Workforce Capability - Do your team leaders know how to lead, or are they
                                    just keeping the roster afloat?​</li>
                                <li>Policies, Processes, & Practice Alignment - Are the tools you’ve invested in actually
                                    being used in real-time decision-making?​</li>
                                <li>Hidden risks that don’t seem urgent until they blow up.​</li>
                            </ul>
                            <p>Most Providers Are Leaking Money Without Realising It​ Our common findings include:</p>
                            <ul>
                                <li>Over-servicing participants = funding waste and increased liability​</li>
                                <li>Unclear roles = duplicated effort​</li>
                                <li>Poor rostering = excess overtime or under-utilisation​</li>
                                <li>Non-billable admin time = productivity loss​</li>
                                <li>Staff turnover = recruitment and retraining costs up to $25,000 per person​</li>
                                <li>System workarounds = expensive and frustrating double-handling ​</li>
                            </ul>
                            <p>“You know you’ve got a problem… but you don’t know what it is. That’s where I come in.”—
                                <b>Angela Harvey</b>.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-md-6 col-sm-12 col-12" data-aos="fade-left" data-aos-duration="1000">
                    <div class=" crm-content">
                        <div class=" crm-box ">
                            <h2>What You’ll Walk Away With​</h2>
                            <p>A plain English report that shows you exactly what’s going wrong — and how to fix it​
                                Fast-impact strategies that reduce cost, confusion, and compliance chaos​ A 1-hour
                                leadership debrief to prioritise changes and coach your response​</p>
                            <h5>Confidence. Clarity. Control​</h5>
                            <p>Our Guarantee - If we can’t identify at least 10x our fee in potential savings or
                                improvements — you don’t pay. That’s how confident we are in the value of this work.​ </p>
                            <p>This Audit is Your Turning Point​</p>
                            <p>It’s not about blame. It’s about business and building something sustainable — for your team,
                                your clients, and yourself — this is where you start.​</p>
                            <p>Book the NDIS Critical Systems Audit Or schedule a free 20-minute clarity call to find out if
                                this is right for your business.​</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}


@endsection

@push('custom_js')
@endpush
