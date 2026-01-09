@extends('layouts.app')

@section('title', 'Главная - Farm Marketplace')

@section('content')
<div class="container">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="hero-section bg-success text-white p-5 rounded">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1 class="display-4 fw-bold">Свежие продукты от фермеров</h1>
                        <p class="lead">Покупайте натуральные продукты напрямую от проверенных фермеров. Качество, которое вы можете почувствовать!</p>
                        <a href="{{ route('products.index') }}" class="btn btn-light btn-lg">Смотреть продукты</a>
                    </div>
                    <div class="col-md-4 text-center">
                        <i class="fas fa-seedling" style="font-size: 8rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Products -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="text-center mb-4">Рекомендуемые продукты</h2>
            <div class="row" id="featured-products">
                <!-- Products will be loaded here via AJAX -->
            </div>
        </div>
    </div>

    <!-- Categories -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="text-center mb-4">Категории продуктов</h2>
            <div class="row" id="categories">
                <!-- Categories will be loaded here via AJAX -->
            </div>
        </div>
    </div>

    <!-- Featured Farmers -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="text-center mb-4">Наши фермеры</h2>
            <div class="row" id="featured-farmers">
                <!-- Farmers will be loaded here via AJAX -->
            </div>
        </div>
    </div>

    <!-- Features -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="text-center mb-4">Почему выбирают нас?</h2>
            <div class="row">
                <div class="col-md-4 text-center mb-4">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-leaf text-success" style="font-size: 3rem;"></i>
                    </div>
                    <h4>Натуральные продукты</h4>
                    <p>Все продукты выращиваются без использования вредных химикатов и пестицидов</p>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-truck text-primary" style="font-size: 3rem;"></i>
                    </div>
                    <h4>Быстрая доставка</h4>
                    <p>Доставляем свежие продукты прямо к вашей двери в кратчайшие сроки</p>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-shield-alt text-warning" style="font-size: 3rem;"></i>
                    </div>
                    <h4>Гарантия качества</h4>
                    <p>Все фермеры проходят проверку и имеют необходимые сертификаты</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    loadFeaturedProducts();
    loadCategories();
    loadFeaturedFarmers();
    updateCartCount();
});

function loadFeaturedProducts() {
    fetch('/api/v1/products?featured=1&per_page=4')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const container = document.getElementById('featured-products');
                container.innerHTML = data.data.data.map(product => `
                    <div class="col-md-3 mb-4">
                        <div class="card h-100">
                            <img src="${product.main_image || '/images/placeholder.jpg'}" class="card-img-top" alt="${product.name}" style="height: 200px; object-fit: cover;">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">${product.name}</h5>
                                <p class="card-text text-muted small">${product.farmer.farm_name}</p>
                                <p class="card-text">${product.description.substring(0, 100)}...</p>
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="h5 text-success">${product.formatted_price}</span>
                                        <span class="badge bg-success">${product.unit}</span>
                                    </div>
                                    <a href="/products/${product.id}" class="btn btn-success w-100 mt-2">Подробнее</a>
                                </div>
                            </div>
                        </div>
                    </div>
                `).join('');
            }
        })
        .catch(error => console.error('Error loading featured products:', error));
}

function loadCategories() {
    fetch('/api/v1/categories')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const container = document.getElementById('categories');
                container.innerHTML = data.data.map(category => `
                    <div class="col-md-3 mb-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <i class="fas fa-seedling text-success mb-3" style="font-size: 2rem;"></i>
                                <h5 class="card-title">${category.name}</h5>
                                <p class="card-text">${category.description}</p>
                                <a href="/products?category_id=${category.id}" class="btn btn-outline-success">Смотреть</a>
                            </div>
                        </div>
                    </div>
                `).join('');
            }
        })
        .catch(error => console.error('Error loading categories:', error));
}

function loadFeaturedFarmers() {
    fetch('/api/v1/farmers?per_page=3')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const container = document.getElementById('featured-farmers');
                container.innerHTML = data.data.data.map(farmer => `
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <img src="${farmer.user.avatar || '/images/farmer-placeholder.jpg'}" class="rounded-circle mb-3" width="80" height="80" style="object-fit: cover;">
                                <h5 class="card-title">${farmer.farm_name}</h5>
                                <p class="card-text">${farmer.description.substring(0, 100)}...</p>
                                <div class="mb-3">
                                    <span class="badge bg-success">★ ${farmer.rating}</span>
                                    <span class="badge bg-primary">${farmer.total_orders} заказов</span>
                                </div>
                                <a href="/farmers/${farmer.id}" class="btn btn-outline-success">Подробнее</a>
                            </div>
                        </div>
                    </div>
                `).join('');
            }
        })
        .catch(error => console.error('Error loading farmers:', error));
}

function updateCartCount() {
    @auth
    fetch('/api/v1/cart')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('cart-count').textContent = data.data.item_count;
            }
        })
        .catch(error => console.error('Error loading cart:', error));
    @endauth
}
</script>
@endpush

