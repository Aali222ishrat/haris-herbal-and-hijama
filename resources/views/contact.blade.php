@extends('layouts.app')

@section('content')

<section class="page-header">
  <div class="container">
    <nav><ol class="breadcrumb mb-2"><li class="breadcrumb-item"><a href="index.html">Home</a></li><li class="breadcrumb-item active">Contact</li></ol></nav>
    <h1 class="mb-0">Contact Us</h1>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="row g-4 mb-5">
      <div class="col-md-3"><div class="hh-card text-center"><div class="icon-circle mx-auto"><i class="fa-solid fa-location-dot"></i></div><h3 class="h6">Visit</h3><p class="text-muted small mb-0">123 Herbal Avenue,<br>Hyderabad 500002</p></div></div>
      <div class="col-md-3"><div class="hh-card text-center"><div class="icon-circle mx-auto"><i class="fa-solid fa-phone"></i></div><h3 class="h6">Call</h3><p class="text-muted small mb-0">+91 98765 43210<br>Mon-Sat 9am-8pm</p></div></div>
      <div class="col-md-3"><div class="hh-card text-center"><div class="icon-circle mx-auto"><i class="fa-solid fa-envelope"></i></div><h3 class="h6">Email</h3><p class="text-muted small mb-0">care@harisherbal.com<br>info@harisherbal.com</p></div></div>
      <div class="col-md-3"><div class="hh-card text-center"><div class="icon-circle mx-auto"><i class="fa-brands fa-whatsapp"></i></div><h3 class="h6">WhatsApp</h3><p class="text-muted small mb-0">Chat with us<br>24/7 support</p></div></div>
    </div>
    <div class="row g-5">
      <div class="col-lg-6">
        <form class="hh-form hh-card" style="padding:32px">
          <h3 class="mb-3" style="font-family:'Manrope';font-size:1.2rem">Send us a message</h3>
          <div class="row g-3">
            <div class="col-md-6"><label>Full Name</label><input class="form-control"></div>
            <div class="col-md-6"><label>Phone</label><input class="form-control"></div>
            <div class="col-12"><label>Email</label><input class="form-control" type="email"></div>
            <div class="col-12"><label>Subject</label><input class="form-control"></div>
            <div class="col-12"><label>Message</label><textarea class="form-control" rows="5"></textarea></div>
            <div class="col-12"><button class="btn btn-hh w-100">Send Message <i class="fa-solid fa-paper-plane ms-1"></i></button></div>
          </div>
        </form>
      </div>
      <div class="col-lg-6">
        <div class="hh-card p-0 overflow-hidden" style="height:100%;min-height:480px;background:linear-gradient(135deg,var(--hh-green-700),var(--hh-green-900));position:relative">
          <div style="position:absolute;inset:0;display:grid;place-items:center;color:rgba(255,255,255,.4);font-size:120px"><i class="fa-solid fa-map-location-dot"></i></div>
          <div style="position:absolute;bottom:24px;left:24px;right:24px;background:#fff;padding:18px;border-radius:14px"><strong>Haris Herbal Clinic</strong><div class="small text-muted">123 Herbal Avenue, Charminar Road, Hyderabad 500002</div></div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection