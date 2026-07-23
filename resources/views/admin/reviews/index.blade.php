<style>
    .review-stat-card{

display:flex;

align-items:center;

gap:18px;

background:#fff;

padding:22px;

border-radius:16px;

box-shadow:0 10px 25px rgba(0,0,0,.05);

transition:.3s;

height:100%;

}

.review-stat-card:hover{

transform:translateY(-4px);

}

.review-icon{

width:60px;

height:60px;

border-radius:50%;

display:flex;

align-items:center;

justify-content:center;

color:#fff;

font-size:22px;

}

.review-stat-card h2{

margin:0;

font-size:30px;

font-weight:700;

}

.review-stat-card p{

margin:0;

color:#777;

font-size:15px;

}

.review-table-card{

background:#fff;

border-radius:18px;

padding:20px;

box-shadow:0 15px 35px rgba(0,0,0,.05);

}

.review-message{

background:#f8f9fa;

padding:18px;

border-left:5px solid #28a745;

border-radius:10px;

font-size:15px;

line-height:28px;

}

.review-actions{

display:flex;

gap:10px;

flex-wrap:wrap;

}

.review-actions .btn{

border-radius:30px;

padding:7px 16px;

font-size:13px;

font-weight:600;

}

.ad-table tbody tr{

transition:.25s;

}

.ad-table tbody tr:hover{

background:#f8fff8;

}

.ad-table td{

vertical-align:middle;

}

.badge{

padding:8px 14px;

font-size:12px;

border-radius:20px;

}

.fa-star{

font-size:15px;

margin-right:2px;

}
</style>
@extends('admin.layout')

@section('title','Customer Reviews')

@section('content')

@if(session('success'))

<div class="alert alert-success alert-dismissible fade show">

    {{ session('success') }}

    <button class="btn-close" data-bs-dismiss="alert"></button>

</div>

@endif

<div class="ad-page-head">

    <div>

        <h2>Customer Reviews</h2>

        <p>

            Manage customer product reviews.

        </p>

    </div>

</div>
<div class="row g-4 mb-4">

    <div class="col-lg-3 col-md-6">
        <div class="review-stat-card">
            <div class="review-icon bg-primary">
                <i class="fas fa-comments"></i>
            </div>

            <div>
                <h2>{{ $reviews->total() }}</h2>
                <p>Total Reviews</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="review-stat-card">
            <div class="review-icon bg-warning">
                <i class="fas fa-clock"></i>
            </div>

            <div>
                <h2>{{ $reviews->where('approved',0)->count() }}</h2>
                <p>Pending Reviews</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="review-stat-card">
            <div class="review-icon bg-success">
                <i class="fas fa-check-circle"></i>
            </div>

            <div>
                <h2>{{ $reviews->where('approved',1)->count() }}</h2>
                <p>Approved</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="review-stat-card">
            <div class="review-icon bg-info">
                <i class="fas fa-star"></i>
            </div>

            <div>
                <h2>{{ number_format($reviews->avg('rating') ?? 0,1) }}</h2>
                <p>Average Rating</p>
            </div>
        </div>
    </div>

</div>

<div class="review-table-card">

    <div class="ad-card-header">

        <h4>

            Customer Reviews

        </h4>

    </div>

    <div class="table-responsive">

        <table class="table ad-table align-middle">

            <thead>

                <tr>

                    <th>#</th>

                    <th>Product</th>

                    <th>Customer</th>

                    <th>Rating</th>

                    <th>Status</th>

                    <th>Date</th>

                    <th width="240">Actions</th>

                </tr>

            </thead>

            <tbody>
                @forelse($reviews as $review)

                <tr>

                    <td>

                        {{ $loop->iteration }}

                    </td>

                    <td>

                        <div class="fw-semibold">

                            {{ $review->product->name ?? '-' }}

                        </div>

                        <small class="text-muted">

                            #{{ $review->product_id }}

                        </small>

                    </td>

                    <td>

                        <div class="fw-semibold">

                            {{ $review->name }}

                        </div>

                        <small class="text-muted">

                            {{ $review->email ?: 'No Email' }}

                        </small>

                    </td>

                    <td>

                        @for($i = 1; $i <= 5; $i++) @if($i <=$review->rating)

                            <i class="fas fa-star text-warning"></i>

                            @else

                            <i class="far fa-star text-muted"></i>

                            @endif

                            @endfor

                            <div>

                                <small>{{ $review->rating }}/5</small>

                            </div>

                    </td>

                    <td>

                        @if($review->approved)

                        <span class="badge bg-success">

                            Approved

                        </span>

                        @else

                        <span class="badge bg-warning text-dark">

                            Pending

                        </span>

                        @endif

                    </td>

                    <td>

                        {{ $review->created_at->format('d M Y') }}

                        <br>

                        <small class="text-muted">

                            {{ $review->created_at->format('h:i A') }}

                        </small>

                    </td>

                    <td>

                        <div class="review-actions">

                            @if(!$review->approved)

                            <form action="{{ route('admin.reviews.approve',$review) }}" method="POST">

                                @csrf
                                @method('PATCH')

                                <button class="btn btn-success">

                                    <i class="fas fa-check"></i>

                                    Approve

                                </button>

                            </form>

                            @else

                            <form action="{{ route('admin.reviews.reject',$review) }}" method="POST">

                                @csrf
                                @method('PATCH')

                                <button class="btn btn-warning">

                                    <i class="fas fa-ban"></i>

                                    Reject

                                </button>

                            </form>

                            @endif

                            <form action="{{ route('admin.reviews.destroy',$review) }}" method="POST"
                                onsubmit="return confirm('Delete review?')">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger">

                                    <i class="fas fa-trash"></i>

                                    Delete

                                </button>

                            </form>

                        </div>
                    </td>

                </tr>

                <tr>

                    <td></td>

                    <td colspan="6">

                        <div class="review-message">

                            <i class="fas fa-quote-left text-success me-2"></i>

                            {{ $review->review }}

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="7" class="text-center py-5">

                        <i class="fas fa-comments fa-3x text-muted mb-3"></i>

                        <h5>No Reviews Found</h5>

                        <p class="text-muted mb-0">

                            No customer reviews have been submitted yet.

                        </p>

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<div class="mt-4">

    {{ $reviews->links() }}

</div>

@endsection