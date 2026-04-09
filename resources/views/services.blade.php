@extends('layouts.app')

@section('content')

<!-- Main Content -->
<main class="flex-grow-1 py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h1 class="display-5 fw-bold text-dark">Our Packages</h1>
            <p class="lead text-muted">Choose the perfect photobooth package for your special moment</p>
        </div>
        
        <div class="row g-4 justify-content-center">
            <!-- Package 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm transition-transform">
                    <div class="card-header bg-secondary text-white text-center py-3">
                        <h4 class="my-0 fw-normal">Basic Snap</h4>
                    </div>
                    <div class="card-body bg-white text-center d-flex flex-column">
                        <h1 class="card-title pricing-card-title h3">Rp 1.500.000<small class="text-muted fw-light">/2 hours</small></h1>
                        <ul class="list-unstyled mt-3 mb-4 text-start">
                            <li class="py-2 border-bottom text-muted">✔️ Unlimited Prints (2x6)</li>
                            <li class="py-2 border-bottom text-muted">✔️ Standard Backdrop</li>
                            <li class="py-2 border-bottom text-muted">✔️ Fun Props Set</li>
                            <li class="py-2 text-muted">✔️ Online Gallery</li>
                        </ul>
                        <button type="button" class="w-100 btn btn-lg btn-outline-dark mt-auto">Choose Basic</button>
                    </div>
                </div>
            </div>

            <!-- Package 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-warning shadow border-2">
                    <div class="card-header bg-warning text-dark text-center py-3 position-relative">
                        <span class="position-absolute top-0 start-50 translate-middle badge rounded-pill bg-dark text-warning border border-warning px-3 py-2 shadow-sm">Most Popular</span>
                        <h4 class="my-0 fw-bold mt-2">Premium Joy</h4>
                    </div>
                    <div class="card-body bg-white text-center d-flex flex-column">
                        <h1 class="card-title pricing-card-title h3">Rp 2.500.000<small class="text-muted fw-light">/4 hours</small></h1>
                        <ul class="list-unstyled mt-3 mb-4 text-start">
                            <li class="py-2 border-bottom text-dark fw-medium">✔️ Unlimited Premium Prints (4x6)</li>
                            <li class="py-2 border-bottom text-dark fw-medium">✔️ Custom Premium Backdrop</li>
                            <li class="py-2 border-bottom text-dark fw-medium">✔️ Themed High-End Props</li>
                            <li class="py-2 border-bottom text-dark fw-medium">✔️ Boomerang & GIF Creation</li>
                            <li class="py-2 text-dark fw-medium">✔️ Scrapbook Station</li>
                        </ul>
                        <button type="button" class="w-100 btn btn-lg btn-warning text-dark fw-bold mt-auto shadow-sm">Choose Premium</button>
                    </div>
                </div>
            </div>

            <!-- Package 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-header bg-dark text-warning text-center py-3">
                        <h4 class="my-0 fw-normal">Wedding VIP</h4>
                    </div>
                    <div class="card-body bg-white text-center d-flex flex-column">
                        <h1 class="card-title pricing-card-title h3">Rp 4.000.000<small class="text-muted fw-light">/6 hours</small></h1>
                        <ul class="list-unstyled mt-3 mb-4 text-start">
                            <li class="py-2 border-bottom text-muted">✔️ Everything in Premium</li>
                            <li class="py-2 border-bottom text-muted">✔️ 360 Video Booth Included</li>
                            <li class="py-2 border-bottom text-muted">✔️ Custom Photo Template Design</li>
                            <li class="py-2 border-bottom text-muted">✔️ Instant Social Media Sharing Kiosk</li>
                            <li class="py-2 text-muted">✔️ Idle Time (1 hour free)</li>
                        </ul>
                        <button type="button" class="w-100 btn btn-lg btn-outline-dark mt-auto">Choose VIP</button>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</main>

@endsection