@extends('admin.layout')

@section('title','Dashboard')

@section('content')


<main class="ad-main">

    <div class="ad-content">
        <div class="ad-page-head">
            <div>
                <h2>Dashboard</h2><small>Welcome back, Dr. Ghouse &mdash; here&apos;s what&apos;s happening
                    today.</small>
            </div>
            <div class="d-flex gap-2"><button class="ad-btn ghost"><i class="fa-regular fa-calendar"></i>
                    Today</button><button class="ad-btn gold"><i class="fa-solid fa-download"></i>
                    Export</button></div>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-md-6 col-xl-3">
                <div class="ad-stat">
                    <div class="icon green"><i class="fa-solid fa-indian-rupee-sign"></i></div>
                    <div class="label">Total Business Revenue</div>
                    <div class="value">RS:{{ number_format($totalBusinessRevenue, 2) }}</div>
                    <div class="trend up"><i class="fa-solid fa-chart-line"></i> 12.4% from last month</div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="ad-stat">
                    <div class="icon gold"><i class="fa-solid fa-cart-shopping"></i></div>
                    <div class="label">Ecommerce Revenue</div>
                    <div class="value">RS:{{ number_format($ecommerceRevenue, 2) }}</div>
                    <div class="trend up">
                        <i class="fa-solid fa-cart-shopping"></i> Live Revenue
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="ad-stat">
                    <div class="icon blue"><i class="fa-solid fa-calendar-check"></i></div>
                    <div class="label">Clinic Revenue</div>
                    <div class="value">RS:{{ number_format($clinicRevenue, 2) }}</div>
                    <div class="trend up">
                        <i class="fa-solid fa-hospital"></i> Clinic Income
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="ad-stat">
                    <div class="icon rose"><i class="fa-solid fa-user-injured"></i></div>
                    <div class="label">Today's Revenue</div>
                    <div class="value">RS:{{ number_format($todayRevenue, 2) }}</div>
                    <div class="trend up">
                        <i class="fa-solid fa-wallet"></i> Today's Collection
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-xl-8">
                <div class="ad-card">
                    <div class="ad-card-head">
                        <h5>Revenue Overview</h5><select class="form-select" style="max-width:140px;font-size:.85rem">
                            <option>2026</option>
                            <option>2025</option>
                        </select>
                    </div>
                    <div style="height:300px"><canvas id="revenueChart"></canvas></div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="ad-card">
                    <div class="ad-card-head">
                        <h5>Sales by Category</h5>
                    </div>
                    <div style="height:300px"><canvas id="categoryChart"></canvas></div>
                </div>
            </div>
        </div>

       


    </div>
</main>

@endsection
@push('scripts')
<script>
window.dashboardData = {

    monthlyRevenue: @json($monthlyRevenue),

    monthlyClinicRevenue: @json($monthlyClinicRevenue),

    monthlyTotalRevenue: @json($monthlyTotalRevenue),

    revenueDistribution: @json($revenueDistribution)

};
</script>

@endpush