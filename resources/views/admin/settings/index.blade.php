@extends('admin.layout')

@section('title', 'Website Settings')

@section('content')

<div class="ad-content">

    <div class="ad-page-head">
        <div>
            <h2>Website Settings</h2>
            <small>Manage website contact information.</small>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row g-3">

        <div class="col-lg-3">

            <div class="ad-card p-2">

                <a href="#"
                    class="d-flex align-items-center gap-2 px-3 py-2 rounded text-green fw-bold"
                    style="background:#eef7f0">

                    <i class="fa-solid fa-building"></i>

                    Contact Information

                </a>

            </div>

        </div>

        <div class="col-lg-9">

            <div class="ad-card">

                <h5 style="font-family:'Manrope';font-weight:700">
                    Contact Information
                </h5>

                <p class="text-muted small">
                    Update phone number, email and business address.
                </p>

                <form action="{{ route('admin.settings.update',1) }}"
                    method="POST"
                    class="ad-form row g-3 mt-2">

                    @csrf
                    @method('PUT')

                    <div class="col-md-6">

                        <label>Phone Number</label>

                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            value="{{ old('phone',$setting->phone ?? '') }}">

                    </div>

                    <div class="col-md-6">

                        <label>Email Address</label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email',$setting->email ?? '') }}">

                    </div>

                    <div class="col-md-6">
    <label>Facebook (Herbal)</label>
    <input  type="url" name="facebook" class="form-control"
        value="{{ old('facebook',$setting->facebook ?? '') }}">
</div>

<div class="col-md-6">
    <label>Facebook (Hijama)</label>
    <input type="url" name="facebook2" class="form-control"
        value="{{ old('facebook2',$setting->facebook2 ?? '') }}">
</div>

<div class="col-md-6">
    <label>Instagram</label>
    <input type="url" name="instagram" class="form-control"
        value="{{ old('instagram',$setting->instagram ?? '') }}">
</div>

<div class="col-md-6">
    <label>TikTok (Herbal)</label>
    <input type="url" name="tiktok" class="form-control"
        value="{{ old('tiktok',$setting->tiktok ?? '') }}">
</div>

<div class="col-md-6">
    <label>TikTok (Hijama)</label>
    <input type="url" name="tiktok2" class="form-control"
        value="{{ old('tiktok2',$setting->tiktok2 ?? '') }}">
</div>

                    <div class="col-12">

                        <label>Business Address</label>

                        <textarea
                            name="address"
                            rows="3"
                            class="form-control">{{ old('address',$setting->address ?? '') }}</textarea>

                    </div>

                    <div class="col-12">

                        <button class="ad-btn primary">

                            Update Settings

                        </button>

                    </div>

                    

                </form>

            </div>

        </div>

    </div>

</div>

@endsection