@extends("clerk.master")

@section("content")
<div class="container-fluid">

    <!-- Welcome Section -->
    <div class="text-center mb-5">
        <h2 class="fw-bold text-dark">
            Welcome,
            <span class="text-primary">{{ Auth::user()->name }}</span>
        </h2>
        <p class="text-muted fs-6">
            University of Gondar Inventory Management System
        </p>
        <hr class="w-50 mx-auto">
    </div>

    <!-- Dashboard Stats -->
    <div class="row justify-content-center g-4">

        <!-- Total Items -->
        <div class="col-lg-4 col-md-6 col-sm-10">
            <div class="info-box shadow-lg rounded-3 border-0">
                <span class="info-box-icon bg-primary rounded-start">
                    <i class="fas fa-pallet fa-2x text-white"></i>
                </span>

                <div class="info-box-content">
                    <span class="info-box-text fw-bold text-uppercase">
                        አጠቃላይ እቃዎች
                    </span>
                    <small class="text-muted">
                        Total Items in Inventory
                    </small>

                    <span class="info-box-number fs-1 fw-bold text-primary">
                        {{ $item }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Total Categories -->
        <div class="col-lg-4 col-md-6 col-sm-10">
            <div class="info-box shadow-lg rounded-3 border-0">
                <span class="info-box-icon bg-success rounded-start">
                    <i class="fas fa-layer-group fa-2x text-white"></i>
                </span>

                <div class="info-box-content">
                    <span class="info-box-text fw-bold text-uppercase">
                        አጠቃላይ ምድቦች
                    </span>
                    <small class="text-muted">
                        Total Categories
                    </small>

                    <span class="info-box-number fs-1 fw-bold text-success">
                        {{ $categories }}
                    </span>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
