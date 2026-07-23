<style>
.section {
    padding: 60px 0;
}

.section .row {
    align-items: flex-start;
}

.section .col-lg-4 {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.section .col-lg-4 .hh-card {
    margin-bottom: 0 !important;
    position: static !important;
    height: auto !important;
    min-height: auto !important;
}

.hh-footer {
    margin-top: 60px;
    clear: both;
}
</style>
@extends('layouts.app')

@section('content')

<section class="page-header">
    <div class="container">
        <h1 class="mb-0">Book an Appointment</h1>
    </div>
</section>
<section class="section">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                @if ($errors->any())
<div class="alert alert-danger">

    <ul class="mb-0">

        @foreach($errors->all() as $error)

            <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>
@endif

@if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif
                <form action="{{ route('appointment.store') }}" method="POST" class="hh-form hh-card"
                    style="padding:36px">

                    @csrf
                    <h3 class="mb-1" style="font-family:'Manrope';font-size:1.2rem">Patient Details</h3>
                    <p class="text-muted small mb-4">Fill in the form below and our team will confirm your appointment
                        within 30 minutes.</p>
                    <div class="row g-3">
                        <div class="col-md-6"><label>Full Name</label><input type="text" name="patient_name"
                                class="form-control" maxlength="100" required>
                        </div>
                        <div class="col-md-6"><label>Age</label><input type="number" name="age" class="form-control"
                                min="1" max="120" required>
                        </div>
                        <div class="col-md-6"><label>Gender</label><select class="form-select" name="gender" required>

                                <option value="Male">Male</option>

                                <option value="Female">Female</option>

                            </select></div>
                        <div class="col-md-6"><label>Phone</label><input type="tel" name="phone" class="form-control"
                                maxlength="15" minlength="10" pattern="[0-9]{10,15}" placeholder="03XXXXXXXXX" required>
                        </div>
                        <div class="col-12"><label>Email</label><input type="email" class="form-control" name="email">
                        </div>
                        <div class="col-md-6"><label>Appointment Type</label>
                            <select class="form-select" id="appointment_type" name="appointment_type">
                                <option>In-Clinic Consultation</option>
                                <option>Online Consultation</option>
                                <option>Hijama Therapy</option>
                                <option>Follow-up Visit</option>
                            </select>
                        </div>
                        <div class="col-md-6 hijama-fields" style="display:none;">
    <label>Hijama Treatment</label>

    <select class="form-select" name="hijama_treatment">

        <option value="">Select Treatment</option>

        <option>Sunnah Hijama</option>

        <option>General Wellness Hijama</option>

        <option>Back Pain Hijama</option>

        <option>Neck Pain Hijama</option>

        <option>Migraine Hijama</option>

        <option>Knee Pain Hijama</option>

        <option>Sports Recovery Hijama</option>

        <option>Women's Wellness Hijama</option>

        <option>Full Body Detox</option>

    </select>
</div>

<div class="col-md-6 hijama-fields" style="display:none;">
    <label>Body Area</label>

    <select class="form-select" name="body_area">

        <option value="">Select Body Area</option>

        <option>Head</option>

        <option>Neck</option>

        <option>Shoulders</option>

        <option>Upper Back</option>

        <option>Lower Back</option>

        <option>Legs</option>

        <option>Arms</option>

        <option>Full Body</option>

    </select>
</div>
                        <div class="col-md-6 department-field"><label>Department</label>
                            <select class="form-select" name="department">
                                <option>Herbal Medicine</option>
                                <option>Skin Care</option>
                                <option>Hijama</option>
                                <option>Womens Health</option>
                            </select>
                        </div>
                        <div class="col-md-6"><label>Preferred Date</label><input type="date" class="form-control"
                                name="appointment_date" required>
                        </div>
                        <div class="col-md-6"><label>Preferred Time</label>
                            <select class="form-select" name="appointment_time">
                                <option>10:00 AM</option>
                                <option>11:30 AM</option>
                                <option>2:00 PM</option>
                                <option>4:30 PM</option>
                                <option>6:00 PM</option>
                            </select>
                        </div>
                        <div class="col-12"><label>Health Concern / Notes</label><textarea name="problem"
                                class="form-control" rows="4" minlength="10" maxlength="1000" required></textarea>
                            </div>
                        <div class="col-12">
                            <label class="d-flex align-items-start gap-2"><input type="checkbox" class="mt-1"> <span
                                    class="small text-muted">I agree that my information will be used only for
                                    appointment confirmation and treatment, per Haris Herbals privacy
                                    policy.</span></label>
                        </div>
                        <div class="col-12"><button class="btn btn-hh btn-lg w-100"><i
                                    class="fa-solid fa-calendar-check me-2"></i>Confirm Appointment</button></div>
                    </div>
                </form>
            </div>
            <div class="col-lg-4">
                <div class="hh-card mb-3">
                    <h3 class="h6 mb-3"><i class="fa-solid fa-clock text-gold me-2"></i>Clinic Hours</h3>
                    <ul class="list-unstyled mb-0 small">
                        <li class="d-flex justify-content-between py-2 border-bottom"><span>Mon - Fri</span><strong>9 AM
                                - 8 PM</strong></li>
                        <li class="d-flex justify-content-between py-2 border-bottom"><span>Saturday</span><strong>9 AM
                                - 6 PM</strong></li>
                        <li class="d-flex justify-content-between py-2"><span>Sunday</span><strong>10 AM - 2 PM</strong>
                        </li>
                    </ul>
                </div>
                <div class="hh-card mb-3">
                    <h3 class="h6 mb-3"><i class="fa-solid fa-phone text-gold me-2"></i>Need help?</h3>
                    <p class="small text-muted">Call us directly to schedule urgent appointments.</p>
                    <a href="tel:+919876543210" class="btn btn-outline-hh w-100"><i
                            class="fa-solid fa-phone me-2"></i>+92 3049627440</a>
                </div>
                <div class="hh-card" style="background:linear-gradient(160deg,#f6fbf7,#fff)">
                    <h3 class="h6"><i class="fa-solid fa-leaf text-gold me-2"></i>Why Haris Herbal?</h3>
                    <ul class="list-unstyled small mb-0 mt-2">
                        <li class="mb-2"><i class="fa-solid fa-check text-green me-2"></i> 15+ years of practice</li>
                        <li class="mb-2"><i class="fa-solid fa-check text-green me-2"></i> 8,500+ patients treated</li>
                        <li class="mb-2"><i class="fa-solid fa-check text-green me-2"></i> Sterile Hijama therapy</li>
                        <li><i class="fa-solid fa-check text-green me-2"></i> Personalised herbal plans</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const appointmentType = document.getElementById("appointment_type");

    const hijamaFields = document.querySelectorAll(".hijama-fields");

    const department = document.querySelector('[name="department"]');

    function toggleFields() {

        if (appointmentType.value === "Hijama Therapy") {

            hijamaFields.forEach(field => {
                field.style.display = "block";
            });

            department.value = "Hijama";
            department.disabled = true;

        } else {

            hijamaFields.forEach(field => {
                field.style.display = "none";
            });

            department.disabled = false;
        }
    }

    toggleFields();

    appointmentType.addEventListener("change", toggleFields);

});
</script>

@endsection