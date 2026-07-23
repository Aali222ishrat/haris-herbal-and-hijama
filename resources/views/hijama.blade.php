@extends('layouts.app')

@section('content')

<section class="page-header">
  <div class="container">
    <nav><ol class="breadcrumb mb-2"><li class="breadcrumb-item"><a href="index.html">Home</a></li><li class="breadcrumb-item active">Hijama</li></ol></nav>
    <h1 class="mb-0">Hijama Therapy Center</h1>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <span class="eyebrow">Authentic Sunnah Therapy</span>
        <h2 class="section-title">Sterile, certified Hijama by trained practitioners.</h2>
        <p class="section-lead">Hijama (cupping therapy) is a powerful natural remedy practised for centuries. At Haris Herbal we follow strict hygiene standards with single-use sterile cups, private treatment rooms and personalised after-care plans.</p>
        <div class="row g-3 mt-3">
          <div class="col-6"><div class="hh-card text-center"><i class="fa-solid fa-shield-halved fa-2x text-green mb-2"></i><div class="fw-bold">Sterile Tools</div><small class="text-muted">Single-use cups</small></div></div>
          <div class="col-6"><div class="hh-card text-center"><i class="fa-solid fa-user-doctor fa-2x text-green mb-2"></i><div class="fw-bold">Certified</div><small class="text-muted">Trained therapists</small></div></div>
        </div>
      </div>
      <div class="col-lg-6"><div class="hijama-hero" style="padding:48px"><h2 style="color:#fff" class="mb-3">From ₹999 per session</h2><p style="color:rgba(255,255,255,.85)">Private sessions for men and women. Sunnah points, wet cupping, dry cupping &amp; fire cupping available.</p><a href="appointment.html" class="btn btn-gold mt-2">Book a Session</a></div></div>
    </div>
  </div>
</section>
<section class="section bg-cream">
  <div class="container">
    <div class="text-center mb-5"><span class="eyebrow d-inline-flex">Our Services</span><h2 class="section-title">Hijama treatment packages</h2></div>
    <div class="row g-4">

      <div class="col-md-6 col-lg-3">
        <div class="service-card text-center">
          <div class="num">₹999</div>
          <h3 class="h5 mt-2">Sunnah Hijama</h3>
          <p class="text-muted small">Classical wet cupping on sunnah points</p>
          <ul class="list-unstyled text-start small mt-3 mb-4"><li class="mb-2"><i class="fa-solid fa-check text-green me-2"></i>3 cups included</li><li class="mb-2"><i class="fa-solid fa-check text-green me-2"></i>Aftercare oil</li><li class="mb-2"><i class="fa-solid fa-check text-green me-2"></i>30 min session</li></ul>
          <a href="appointment.html" class="btn btn-outline-hh w-100">Book Now</a>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="service-card text-center">
          <div class="num">₹1,799</div>
          <h3 class="h5 mt-2">Full Body Wet Hijama</h3>
          <p class="text-muted small">Comprehensive wet hijama therapy</p>
          <ul class="list-unstyled text-start small mt-3 mb-4"><li class="mb-2"><i class="fa-solid fa-check text-green me-2"></i>8-10 cups</li><li class="mb-2"><i class="fa-solid fa-check text-green me-2"></i>Pre-consultation</li><li class="mb-2"><i class="fa-solid fa-check text-green me-2"></i>60 min session</li><li class="mb-2"><i class="fa-solid fa-check text-green me-2"></i>Herbal tea</li></ul>
          <a href="appointment.html" class="btn btn-outline-hh w-100">Book Now</a>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="service-card text-center">
          <div class="num">₹1,299</div>
          <h3 class="h5 mt-2">Pain Relief Cupping</h3>
          <p class="text-muted small">Targeted dry &amp; fire cupping for joint and back pain</p>
          <ul class="list-unstyled text-start small mt-3 mb-4"><li class="mb-2"><i class="fa-solid fa-check text-green me-2"></i>Targeted points</li><li class="mb-2"><i class="fa-solid fa-check text-green me-2"></i>Heat therapy</li><li class="mb-2"><i class="fa-solid fa-check text-green me-2"></i>45 min session</li></ul>
          <a href="appointment.html" class="btn btn-outline-hh w-100">Book Now</a>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="service-card text-center">
          <div class="num">₹1,499</div>
          <h3 class="h5 mt-2">Womens Wellness Hijama</h3>
          <p class="text-muted small">Specialised wet cupping for womens health</p>
          <ul class="list-unstyled text-start small mt-3 mb-4"><li class="mb-2"><i class="fa-solid fa-check text-green me-2"></i>Female therapist</li><li class="mb-2"><i class="fa-solid fa-check text-green me-2"></i>Private room</li><li class="mb-2"><i class="fa-solid fa-check text-green me-2"></i>45 min session</li></ul>
          <a href="appointment.html" class="btn btn-outline-hh w-100">Book Now</a>
        </div>
      </div></div></div>
    </section>
    @endsection