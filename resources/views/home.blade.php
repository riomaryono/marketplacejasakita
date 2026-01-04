@extends('layouts.app')

@section('content')
    <!-- Hero Section (Sama seperti HTML sebelumnya) -->
    <section class="hero"> ... </section>

    <!-- Categories -->
    <section class="categories">
        <div class="container">
            <div class="category-grid">
                @foreach($categories as $category)
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="{{ $category->icon }}"></i>
                        </div>
                        <h3>{{ $category->name }}</h3>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Services -->
    <section class="services">
        <div class="container">
            <div class="service-grid">
                @foreach($services as $service)
                    <div class="service-card">
                        <div class="service-image">
                            <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}">
                        </div>
                        <div class="service-content">
                            <!-- Menampilkan data user (freelancer) -->
                            <div class="seller-info">
                                <img src="{{ $service->user->avatar ?? asset('images/default-avatar.png') }}" class="seller-avatar">
                                <div>
                                    <div class="seller-name">{{ $service->user->name }}</div>
                                </div>
                            </div>
                            
                            <h3 class="service-title">
                                <a href="#">{{ $service->title }}</a>
                            </h3>
                            
                            <div class="service-footer">
                                <div>
                                    <div class="price-label">Mulai dari</div>
                                    <div class="price-value">Rp {{ number_format($service->price, 0, ',', '.') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection