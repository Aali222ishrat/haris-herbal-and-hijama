@extends('layouts.app')

@section('content')

<section class="page-header">
    <div class="container">
        <nav>
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                <li class="breadcrumb-item active">About</li>
            </ol>
        </nav>
        <h1 class="mb-0">About Haris Herbal</h1>
    </div>
</section>
<section class="section">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <div class="doctor-card">
                    <div class="doctor-portrait"><span class="ribbon">Founder &amp; Hakeem</span>
                        <div class="initials">GN</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <span class="eyebrow">Our Story</span>
                <h2 class="section-title">Rooted in tradition. Refined for modern wellness.</h2>
                <p class="section-lead">Haris Herbal was founded by Dr. Ghouse Nazneen with a simple mission &mdash; to
                    bring authentic, time-tested herbal medicine to families across India, supported by clinical care,
                    certified Hijama therapy and small-batch herbal products crafted in-house.</p>
                <p>With 15+ years of practice and over 8,500 patients treated, our clinic is trusted for its
                    personalised treatment plans, hygienic Hijama therapy and high-quality herbal products.</p>
                <div class="row g-3 mt-3">
                    <div class="col-sm-4">
                        <div class="hh-card text-center">
                            <div class="display-6 text-green fw-bold">15+</div><small class="text-muted">Years of
                                Practice</small>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="hh-card text-center">
                            <div class="display-6 text-green fw-bold">8.5K+</div><small class="text-muted">Patients
                                Treated</small>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="hh-card text-center">
                            <div class="display-6 text-green fw-bold">120+</div><small class="text-muted">Herbal
                                Products</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="section bg-cream">
    <div class="container">
        <div class="text-center mb-5"><span class="eyebrow d-inline-flex">Our Values</span>
            <h2 class="section-title">What we stand for</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="hh-card">
                    <div class="icon-circle"><i class="fa-solid fa-leaf"></i></div>
                    <h3 class="h6">Authenticity</h3>
                    <p class="text-muted mb-0 small">Every formula is rooted in classical Unani and herbal tradition,
                        never compromised.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="hh-card">
                    <div class="icon-circle"><i class="fa-solid fa-flask"></i></div>
                    <h3 class="h6">Purity</h3>
                    <p class="text-muted mb-0 small">Only organically sourced ingredients, small-batch production and
                        lab-verified quality.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="hh-card">
                    <div class="icon-circle"><i class="fa-solid fa-heart"></i></div>
                    <h3 class="h6">Compassion</h3>
                    <p class="text-muted mb-0 small">Personalised plans, patient education and long-term care &mdash;
                        not quick fixes.

                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="hh-card">
                    <div class="icon-circle"><i class="fa-solid fa-shield-halved"></i></div>
                    <h3 class="h6">Safety</h3>
                    <p class="text-muted mb-0 small">Sterile Hijama tools, single-use cups and strict hygiene protocols.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection