{{-- <!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Các món ăn trưa & tối - FoodWeek</title>
    <link rel="stylesheet" href="./assets/css/Buoi_TruaToi.css" />
    <link rel="stylesheet" href="./assets/themify-icons-font/themify-icons/themify-icons.css" />
</head> --}}
@extends('Home.Main')
@section('title', 'Các món ăn trưa & tối - FoodWeek')
@section('content')

    {{-- <body> --}}
    <!-- ==================== HEADER ==================== -->
    {{-- <header class="site-header">
        <div class="header-main">
            <div class="header-logo">
                <h1><a href="{{ route('index') }}">FoodWeek</a></h1>
            </div>

            <div class="auth-buttons">
                @guest
                    <div class="auth-buttons">
                        <a href="{{ route('login') }}" class="trial">
                            <i class="ti-user"></i> Đăng nhập
                        </a>
                    </div>
                @endguest

                @auth
                    <div class="user-info">
                        <div class="cart-icon" onclick="toggleCart()">
                            <i class="ti-heart"></i>
                            <span class="cart-badge" id="cartBadge">0</span>
                        </div>
                        <div class="user-dropdown">
                            <button class="user-btn" onclick="toggleUserMenu()">
                                <i class="ti-user"></i>
                                <span id="userName">{{ auth()->user()->name }}</span>
                                <i class="ti-angle-down"></i>
                            </button>
                            <div class="user-menu" id="userMenu">
                                <a href="#"><i class="ti-user"></i> Tài khoản của tôi</a>
                                <a href="#"><i class="ti-settings"></i> Cài đặt</a>
                                <a href="#"><i class="ti-heart"></i> Món yêu thích</a>
                                <a href="{{ route('auth.logout') }}"><i class="ti-power-off"></i> Đăng xuất</a>
                            </div>
                        </div>
                    </div>
                @endauth
            </div>
        </div>

        <nav class="main-nav">
            <a href="{{ route('index') }}">Trang chủ</a>
            <a href="{{ route('buoisang') }}">Bữa sáng</a>
            <a href="{{ route('buoitruatoi') }}" class="active">Bữa trưa & tối</a>
            <a href="#">Liên hệ</a>
        </nav>
    </header> --}}

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" style="padding: 1rem 3%; background: #f8f9fa">
        <a href="{{ route('index') }}">Trang chủ</a> > <span>Bữa trưa & tối</span>
    </nav>

    <!-- Giỏ hàng yêu thích (Sidebar) -->
    <div class="cart-sidebar" id="cartSidebar">
        <div class="cart-header">
            <h3><i class="ti-heart"></i> Món yêu thích</h3>
            <button class="close-cart" onclick="toggleCart()">
                <i class="ti-close"></i>
            </button>
        </div>
        <div class="cart-content" id="cartContent">
            <div class="empty-cart">
                <i class="ti-heart-broken"></i>
                <p>Chưa có món yêu thích nào</p>
            </div>
        </div>
        <div class="cart-footer">
            <button class="clear-cart-btn" onclick="clearCart()">
                <i class="ti-trash"></i> Xóa tất cả
            </button>
        </div>
    </div>

    <!-- Overlay -->
    <div class="cart-overlay" id="cartOverlay" onclick="toggleCart()"></div>

    <!-- Breadcrumb -->
    {{-- <nav aria-label="breadcrumb" style="padding: 1rem 3%; background: #f8f9fa">
        <a href="index.html">Trang chủ</a> > <span>Bữa trưa & tối</span>
    </nav> --}}

    <!-- Giới thiệu -->
    <section class="intro-section">
        <div class="intro-content">
            <h1>Bữa trưa & tối đầy đủ dinh dưỡng – Năng lượng cho cả ngày!</h1>
            <p>
                Bữa trưa và bữa tối là những bữa ăn chính quan trọng, cung cấp năng
                lượng và dưỡng chất thiết yếu cho cơ thể. Một thực đơn cân bằng với
                protein, rau củ, tinh bột và canh soup sẽ giúp bạn duy trì sức khỏe
                tốt, tăng cường sức đề kháng và cảm thấy no lâu. Khám phá những món ăn
                ngon miệng từ FoodWeek!
            </p>
            <button class="explore-btn"
                onclick="document.querySelector('.recipe-suggestions').scrollIntoView({behavior: 'smooth'})">
                Khám phá món ăn <i class="ti-arrow-down"></i>
            </button>
        </div>
    </section>

    <!-- Danh sách món ăn gợi ý -->
    <div class="main-content-area">
        <div class="content-full">
            <div class="recipe-suggestions">
                <h2>Món ăn phổ biến <i class="ti-arrow-right"></i></h2>
                <div class="recipes-grid" id="mainDishesGrid">
                    <!-- Các card món ăn chính -->
                    @foreach ($phobien as $item)
                        <div class="recipe-card" data-meal="Cơm sườn nướng" data-category="PHỔ BIẾN"
                            data-image="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400">'
                            <div class="recipe-card-img-wrapper">
                                <img src="{{ asset('storage/' . $item->image_path) }}" alt={{ $item->dish_name }}>
                                <span
                                    class="filter-card-heart {{ in_array($item->dish_id, $likedDishIds ?? []) ? 'active' : '' }}"
                                    onclick="toggleFavorite({{ $item->dish_id }}, this)">
                                    <i class="ti-heart"></i>
                                </span>
                                {{-- <span class="heart-icon"><i class="ti-heart"></i></span> --}}
                            </div>
                            <p class="recipe-category">{{ $item->category_name }}</p>
                            <h3>{{ $item->dish_name }}</h3>
                        </div>
                    @endforeach
                    {{-- <div class="recipe-card" data-meal="Cơm sườn nướng" data-category="PHỔ BIẾN"
                    data-image="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400">
                    <div class="recipe-card-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400"
                            alt="Cơm sườn nướng" />
                        <span class="heart-icon" onclick="toggleFavorite(this, event)"><i class="ti-heart"></i></span>
                    </div>
                    <p class="recipe-category">PHỔ BIẾN</p>
                    <h3>Cơm sườn nướng</h3>
                </div>

                <div class="recipe-card" data-meal="Cơm gà xối mỡ" data-category="TRUYỀN THỐNG"
                    data-image="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=400">
                    <div class="recipe-card-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=400"
                            alt="Cơm gà xối mỡ" />
                        <span class="heart-icon" onclick="toggleFavorite(this, event)"><i
                                class="ti-heart"></i></span>
                    </div>
                    <p class="recipe-category">TRUYỀN THỐNG</p>
                    <h3>Cơm gà xối mỡ</h3>
                </div>

                <div class="recipe-card" data-meal="Cá kho tộ" data-category="ĐẶC SẢN"
                    data-image="https://images.unsplash.com/photo-1563379091339-03b847259839?w=400">
                    <div class="recipe-card-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1563379091339-03b847259839?w=400"
                            alt="Cá kho tộ" />
                        <span class="heart-icon" onclick="toggleFavorite(this, event)"><i
                                class="ti-heart"></i></span>
                    </div>
                    <p class="recipe-category">ĐẶC SẢN</p>
                    <h3>Cá kho tộ</h3>
                </div>

                <div class="recipe-card" data-meal="Bò lúc lắc" data-category="CAO CẤP"
                    data-image="https://images.unsplash.com/photo-1559847844-5315695dadae?w=400">
                    <div class="recipe-card-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1559847844-5315695dadae?w=400" alt="Bò lúc lắc" />
                        <span class="heart-icon" onclick="toggleFavorite(this, event)"><i
                                class="ti-heart"></i></span>
                    </div>
                    <p class="recipe-category">CAO CẤP</p>
                    <h3>Bò lúc lắc</h3>
                </div>

                <div class="recipe-card" data-meal="Thịt kho tàu" data-category="TRUYỀN THỐNG"
                    data-image="https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400">
                    <div class="recipe-card-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400"
                            alt="Thịt kho tàu" />
                        <span class="heart-icon" onclick="toggleFavorite(this, event)"><i
                                class="ti-heart"></i></span>
                    </div>
                    <p class="recipe-category">TRUYỀN THỐNG</p>
                    <h3>Thịt kho tàu</h3>
                </div>

                <div class="recipe-card" data-meal="Gà chiên nước mắm" data-category="PHỔ BIẾN"
                    data-image="https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?w=400">
                    <div class="recipe-card-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?w=400"
                            alt="Gà chiên nước mắm" />
                        <span class="heart-icon" onclick="toggleFavorite(this, event)"><i
                                class="ti-heart"></i></span>
                    </div>
                    <p class="recipe-category">PHỔ BIẾN</p>
                    <h3>Gà chiên nước mắm</h3>
                </div> --}}
                </div>
            </div>

            {{-- <!-- Món canh -->
        <div class="recipe-suggestions soup-section">
            <h2>Món canh phổ biến <i class="ti-arrow-right"></i></h2>
            <div class="recipes-grid" id="soupGrid">
                <!-- Các card món canh -->
                <div class="recipe-card" data-meal="Canh chua cá" data-category="MIỀN NAM"
                    data-image="https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400">
                    <div class="recipe-card-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400"
                            alt="Canh chua cá" />
                        <span class="heart-icon" onclick="toggleFavorite(this, event)"><i
                                class="ti-heart"></i></span>
                    </div>
                    <p class="recipe-category">MIỀN NAM</p>
                    <h3>Canh chua cá</h3>
                </div>

                <div class="recipe-card" data-meal="Canh rau mồng tơi" data-category="THANH MÁT"
                    data-image="https://images.unsplash.com/photo-1551248429-40975aa4de74?w=400">
                    <div class="recipe-card-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1551248429-40975aa4de74?w=400"
                            alt="Canh rau mồng tơi" />
                        <span class="heart-icon" onclick="toggleFavorite(this, event)"><i
                                class="ti-heart"></i></span>
                    </div>
                    <p class="recipe-category">THANH MÁT</p>
                    <h3>Canh rau mồng tơi</h3>
                </div>

                <div class="recipe-card" data-meal="Canh khổ qua" data-category="GIẢI NHIỆT"
                    data-image="https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400">
                    <div class="recipe-card-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400"
                            alt="Canh khổ qua" />
                        <span class="heart-icon" onclick="toggleFavorite(this, event)"><i
                                class="ti-heart"></i></span>
                    </div>
                    <p class="recipe-category">GIẢI NHIỆT</p>
                    <h3>Canh khổ qua</h3>
                </div>

                <div class="recipe-card" data-meal="Canh bí đỏ" data-category="BỔ DƯỠNG"
                    data-image="https://images.unsplash.com/photo-1547592180-85f173990554?w=400">
                    <div class="recipe-card-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1547592180-85f173990554?w=400" alt="Canh bí đỏ" />
                        <span class="heart-icon" onclick="toggleFavorite(this, event)"><i
                                class="ti-heart"></i></span>
                    </div>
                    <p class="recipe-category">BỔ DƯỠNG</p>
                    <h3>Canh bí đỏ</h3>
                </div>

                <div class="recipe-card" data-meal="Canh cải thìa" data-category="ĐƠN GIẢN"
                    data-image="https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400">
                    <div class="recipe-card-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400"
                            alt="Canh cải thìa" />
                        <span class="heart-icon" onclick="toggleFavorite(this, event)"><i
                                class="ti-heart"></i></span>
                    </div>
                    <p class="recipe-category">ĐƠN GIẢN</p>
                    <h3>Canh cải thìa</h3>
                </div>

                <div class="recipe-card" data-meal="Canh ngao" data-category="HẢI SẢN"
                    data-image="https://images.unsplash.com/photo-1551248429-40975aa4de74?w=400">
                    <div class="recipe-card-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1551248429-40975aa4de74?w=400" alt="Canh ngao" />
                        <span class="heart-icon" onclick="toggleFavorite(this, event)"><i
                                class="ti-heart"></i></span>
                    </div>
                    <p class="recipe-category">HẢI SẢN</p>
                    <h3>Canh ngao</h3>
                </div>
            </div>
        </div> --}}
        </div>
    </div>

    <!-- TÌM KIẾM THEO CATEGORY MÓN ĂN CHÍNH -->
    <section class="category-search-section">
        <div class="category-search-container">
            <h2>Tìm kiếm món ăn theo danh mục</h2>
            <p>Lọc nhanh các món ăn chính theo sở thích của bạn</p>

            <div class="category-filters">
                <a style="text-decoration: none" href="{{ request()->fullUrlWithQuery(['cate_main' => null]) }}"
                    class="category-btn {{ request('cate_main') == null ? 'active' : '' }}">
                    <i class="ti-menu-alt" style="text-decoration: none"></i>
                    Tất cả
                </a>
                @foreach ($categoriesMain as $item)
                    <a href="{{ request()->fullUrlWithQuery(['cate_main' => $item->category_id]) }}"
                        class="category-btn {{ request('cate_main') == $item->category_id ? 'active' : '' }}">
                        <i class="ti-star"></i>
                        {{ $item->category_name }}
                    </a>
                @endforeach
                {{-- <button class="category-btn" data-category="PHỔ BIẾN" data-type="main">
                    <i class="ti-star"></i>
                    Phổ biến
                </button>
                <button class="category-btn" data-category="TRUYỀN THỐNG" data-type="main">
                    <i class="ti-home"></i>
                    Truyền thống
                </button>
                <button class="category-btn" data-category="ĐẶC SẢN" data-type="main">
                    <i class="ti-flag"></i>
                    Đặc sản
                </button>
                <button class="category-btn" data-category="CAO CẤP" data-type="main">
                    <i class="ti-crown"></i>
                    Cao cấp
                </button>
                <button class="category-btn" data-category="HẢI SẢN" data-type="main">
                    <i class="ti-location-arrow"></i>
                    Hải sản
                </button>
                <button class="category-btn" data-category="ĐƠN GIẢN" data-type="main">
                    <i class="ti-bolt"></i>
                    Đơn giản
                </button>
                <button class="category-btn" data-category="CHAY" data-type="main">
                    <i class="ti-heart"></i>
                    Chay
                </button> --}}
            </div>

            {{-- <div class="search-results-info">
                <span id="resultCountMain">Hiển thị 30 món</span>
            </div> --}}

            {{-- <div class="filtered-recipes-grid" id="filteredMainGrid">
                    <!-- Các card món ăn chính sẽ được render bằng JavaScript -->
                </div --}}

            <div class="filtered-recipes-grid">
                @forelse ($dishesMain as $item)
                    <div class="filter-recipe-card" style="">
                        <div class="filter-recipe-card-img">
                            <img src="{{ asset('storage/' . $item->image_path) }}" alt={{ $item->dish_name }}>
                            <span
                                class="filter-card-heart {{ in_array($item->dish_id, $likedDishIds ?? []) ? 'active' : '' }}"
                                onclick="toggleFavorite({{ $item->dish_id }}, this)">
                                <i class="ti-heart"></i>
                            </span>
                            {{-- <span class="filter-card-heart ${heartClass}">
                                <i class="ti-heart"></i>
                            </span> --}}
                        </div>
                        <div class="filter-recipe-card-content">
                            <p class="filter-card-category">{{ $item->category_name }}</p>
                            <h3>{{ $item->dish_name }}</h3>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center w-100 py-4">
                        <p class="text-muted">Không tìm thấy món mặn nào thuộc danh mục này.</p>
                    </div>
                @endforelse
                <!-- Các card món ăn sẽ được render bằng JavaScript -->
            </div>
    </section>

    <!-- TÌM KIẾM THEO CATEGORY MÓN CANH -->
    <section class="category-search-section soup-category-section">
        <div class="category-search-container">
            <h2>Tìm kiếm món canh theo danh mục</h2>
            <p>Lọc nhanh các món canh theo sở thích của bạn</p>

            <div class="category-filters">
                <a style="text-decoration: none" href="{{ request()->fullUrlWithQuery(['cate_canh' => null]) }}"
                    class="category-btn-soup {{ request('cate_canh') == null ? 'active' : '' }}">
                    <i class="ti-menu-alt"></i>
                    Tất cả
                </a>

                @foreach ($categoriesCanh as $item)
                    <a href="{{ request()->fullUrlWithQuery(['cate_canh' => $item->category_id]) }}"
                        class="category-btn-soup {{ request('cate_canh') == $item->category_id ? 'active' : '' }}">
                        <i class="ti-map-alt"></i>
                        {{ $item->category_name }}
                    </a>
                @endforeach

                {{-- <button class="category-btn-soup" data-category="MIỀN NAM" data-type="soup">
                    <i class="ti-map-alt"></i>
                    Miền Nam
                </button>
                <button class="category-btn-soup" data-category="THANH MÁT" data-type="soup">
                    <i class="ti-heart"></i>
                    Thanh mát
                </button>
                <button class="category-btn-soup" data-category="GIẢI NHIỆT" data-type="soup">
                    <i class="ti-dropbox"></i>
                    Giải nhiệt
                </button>
                <button class="category-btn-soup" data-category="BỔ DƯỠNG" data-type="soup">
                    <i class="ti-star"></i>
                    Bổ dưỡng
                </button>
                <button class="category-btn-soup" data-category="HẢI SẢN" data-type="soup">
                    <i class="ti-location-arrow"></i>
                    Hải sản
                </button>
                <button class="category-btn-soup" data-category="ĐƠN GIẢN" data-type="soup">
                    <i class="ti-bolt"></i>
                    Đơn giản
                </button>
                <button class="category-btn-soup" data-category="CHAY" data-type="soup">
                    <i class="ti-heart"></i>
                    Chay
                </button> --}}
            </div>

            {{-- <div class="search-results-info">
                <span id="resultCountSoup">Hiển thị 20 món</span>
            </div> --}}

            {{-- <div class="filtered-recipes-grid" id="filteredSoupGrid">
                <!-- Các card món canh sẽ được render bằng JavaScript -->
            </div> --}}
            <div class="filtered-recipes-grid">
                @forelse ($dishesCanh as $item)
                    <div class="filter-recipe-card" style="">
                        <div class="filter-recipe-card-img">
                            <img src="{{ asset('storage/' . $item->image_path) }}" alt={{ $item->dish_name }}>
                            <span
                                class="filter-card-heart {{ in_array($item->dish_id, $likedDishIds ?? []) ? 'active' : '' }}"
                                onclick="toggleFavorite({{ $item->dish_id }}, this)">
                                <i class="ti-heart"></i>
                            </span>
                            {{-- <span class="filter-card-heart ${heartClass}">
                                <i class="ti-heart"></i>
                            </span> --}}
                        </div>
                        <div class="filter-recipe-card-content">
                            <p class="filter-card-category">{{ $item->category_name }}</p>
                            <h3>{{ $item->dish_name }}</h3>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center w-100 py-4">
                        <p class="text-muted">Không tìm thấy món canh nào thuộc danh mục này.</p>
                    </div>
                @endforelse
                <!-- Các card món ăn sẽ được render bằng JavaScript -->
            </div>
        </div>
    </section>

    <!-- Bánh xe quay gợi ý -->
    <section class="random-section">
        <h2>Gợi ý ngẫu nhiên cho bữa trưa/tối hôm nay</h2>
        <p>Quay bánh xe để nhận ý tưởng món ăn bất ngờ!</p>

        <div class="wheel-container">
            <div class="pointer"></div>
            <div id="wheel"></div>
            <button class="spin-btn" id="spinBtn">
                Quay <i class="ti-control-skip-forward"></i>
            </button>
        </div>

        <div id="randomResult" class="random-result">
            Nhấn nút Quay để bắt đầu!
        </div>
    </section>

    <!-- Lịch tối tuần -->
    <section class="schedule-section">
        <div class="schedule-container">
            <h2>Lịch bữa trưa & tối tuần</h2>
            <p>Chọn món từ danh sách trên và sắp xếp lịch của bạn!</p>
            <div class="week-selector">
                <button class="week-nav-btn" onclick="changeWeek(-1)">
                    <i class="ti-angle-left"></i>
                </button>
                <div class="week-display">
                    <i class="ti-calendar"></i>
                    <span id="weekDisplay">Tuần 24/11 - 30/11/2025</span>
                </div>
                <button class="week-nav-btn" onclick="changeWeek(1)">
                    <i class="ti-angle-right"></i>
                </button>
            </div>
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th rowspan="2">Bữa</th>
                        <th>THỨ 2<br /><small id="date2">24/11</small></th>
                        <th>THỨ 3<br /><small id="date3">25/11</small></th>
                        <th>THỨ 4<br /><small id="date4">26/11</small></th>
                        <th>THỨ 5<br /><small id="date5">27/11</small></th>
                        <th>THỨ 6<br /><small id="date6">28/11</small></th>
                        <th>THỨ 7<br /><small id="date7">29/11</small></th>
                        <th>CHỦ NHẬT<br /><small id="date8">30/11</small></th>
                    </tr>
                </thead>
                <tbody>
                    {{-- HÀNG BỮA TRƯA --}}
                    <tr class="meal-row">
                        <td rowspan="2" class="meal-label">Bữa trưa</td>
                        @for ($i = 2; $i <= 8; $i++)
                            <td>
                                {{-- data-slot="Lunch" --}}
                                <select id="lunch_main_{{ $i }}" class="meal-select" data-slot="Lunch">
                                    <option value="">Chọn món</option>
                                    @foreach ($dishesMain as $dish)
                                        <option value="{{ $dish->dish_id }}">{{ $dish->dish_name }}</option>
                                    @endforeach
                                </select>
                            </td>
                        @endfor
                    </tr>
                    {{-- HÀNG CANH TRƯA --}}
                    <tr class="soup-row">
                        @for ($i = 2; $i <= 8; $i++)
                            <td>
                                {{-- data-slot="Lunch_Soup" --}}
                                <select id="lunch_soup_{{ $i }}" class="soup-select" data-slot="Lunch_Soup">
                                    <option value="">Chọn canh</option>
                                    @foreach ($dishesCanh as $dish)
                                        <option value="{{ $dish->dish_id }}">{{ $dish->dish_name }}</option>
                                    @endforeach
                                </select>
                            </td>
                        @endfor
                    </tr>

                    {{-- HÀNG BỮA TỐI --}}
                    <tr class="meal-row">
                        <td rowspan="2" class="meal-label">Bữa tối</td>
                        @for ($i = 2; $i <= 8; $i++)
                            <td>
                                {{-- data-slot="Dinner" --}}
                                <select id="dinner_main_{{ $i }}" class="meal-select" data-slot="Dinner">
                                    <option value="">Chọn món</option>
                                    @foreach ($dishesMain as $dish)
                                        <option value="{{ $dish->dish_id }}">{{ $dish->dish_name }}</option>
                                    @endforeach
                                </select>
                            </td>
                        @endfor
                    </tr>
                    {{-- HÀNG CANH TỐI --}}
                    <tr class="soup-row">
                        @for ($i = 2; $i <= 8; $i++)
                            <td>
                                {{-- data-slot="Dinner_Soup" --}}
                                <select id="dinner_soup_{{ $i }}" class="soup-select"
                                    data-slot="Dinner_Soup">
                                    <option value="">Chọn canh</option>
                                    @foreach ($dishesCanh as $dish)
                                        <option value="{{ $dish->dish_id }}">{{ $dish->dish_name }}</option>
                                    @endforeach
                                </select>
                            </td>
                        @endfor
                    </tr>
                </tbody>
            </table>
            <div class="btn-group">
                <button class="save-btn" onclick="saveSchedule()">
                    <i class="ti-save"></i> Lưu lịch tuần
                </button>

            </div>
        </div>
    </section>

    <!-- Footer -->
    {{-- <footer>
            <p>© 2025 FoodWeek - Mọi quyền được bảo lưu</p>
        </footer> --}}

    <!-- JS -->
    <script src="{{ asset('assets/js/Buoi_TruaToi.js') }}"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            loadFavorites();

            // Scroll effect header
            const header = document.querySelector(".site-header");
            window.addEventListener("scroll", function() {
                if (window.scrollY > 10) header.classList.add("scrolled");
                else header.classList.remove("scrolled");
            });
        });

        // --- CẤU HÌNH CHO TRANG BỮA TRƯA & TỐI ---
        var currentWeekStart = new Date(2025, 10, 24); // 24/11/2025

        document.addEventListener("DOMContentLoaded", function() {
            initWeekSelector();

            // Lưu ý: Nhớ vào file Buoi_TruaToi.js và comment dòng initDropdowns() 
            // để tránh code cũ xung đột với code mới này.
        });

        // 1. Hàm hiển thị ngày tháng
        function updateDateLabels() {
            const endDate = new Date(currentWeekStart);
            endDate.setDate(endDate.getDate() + 6);

            const weekDisplay = document.getElementById("weekDisplay");
            if (weekDisplay) weekDisplay.textContent =
                `Tuần ${formatDateDisplay(currentWeekStart)} - ${formatDateDisplay(endDate)}`;

            for (let i = 2; i <= 8; i++) {
                const date = new Date(currentWeekStart);
                date.setDate(date.getDate() + (i - 2));

                // Cập nhật header ngày
                const dateLabel = document.getElementById(`date${i}`);
                if (dateLabel) dateLabel.innerText = `${date.getDate()}/${date.getMonth() + 1}`;

                // Gán ngày chuẩn SQL cho TẤT CẢ các ô select (Trưa mặn, Trưa canh, Tối mặn, Tối canh)
                const sqlDate = formatDateSQL(date);
                const selectors = [
                    `lunch_main_${i}`, `lunch_soup_${i}`,
                    `dinner_main_${i}`, `dinner_soup_${i}`
                ];

                selectors.forEach(id => {
                    const el = document.getElementById(id);
                    if (el) el.setAttribute('data-sql-date', sqlDate);
                });
            }
        }

        // 2. Hàm LƯU LỊCH (Gọi route saveDinner)
        function saveSchedule() {
            const scheduleData = [];

            // Lấy tất cả các ô chọn món trên trang này
            const allSelects = document.querySelectorAll('.meal-select, .soup-select');

            allSelects.forEach(select => {
                const date = select.getAttribute('data-sql-date');
                const slotType = select.getAttribute('data-slot'); // Lấy loại slot từ HTML
                const dishId = select.value;

                if (date && slotType) {
                    scheduleData.push({
                        date: date,
                        slot_type: slotType,
                        dish_id: dishId
                    });
                }
            });

            // Gửi AJAX đến ROUTE RIÊNG
            fetch('{{ route('schedule.saveDinner') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        schedule: scheduleData
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'login_required') {
                        alert("Vui lòng đăng nhập!");
                        window.location.href = '{{ route('login') }}';
                    } else if (data.status === 'success') {
                        alert("Đã lưu lịch Trưa & Tối thành công!");
                    } else {
                        alert("Lỗi: " + data.message);
                    }
                })
                .catch(err => console.error(err));
        }

        // 3. Hàm LOAD LỊCH (Gọi route getDinner)
        function loadSchedule() {
            document.querySelectorAll('select').forEach(el => el.value = ""); // Reset

            const startDate = formatDateSQL(currentWeekStart);
            const endDateObj = new Date(currentWeekStart);
            endDateObj.setDate(endDateObj.getDate() + 6);
            const endDate = formatDateSQL(endDateObj);

            fetch(`{{ route('schedule.getDinner') }}?start_date=${startDate}&end_date=${endDate}`)
                .then(res => res.json())
                .then(data => {
                    data.forEach(plan => {
                        // Tìm ô select khớp ngày VÀ khớp loại slot
                        const select = document.querySelector(
                            `select[data-sql-date="${plan.plan_date}"][data-slot="${plan.slot_type}"]`);
                        if (select) {
                            select.value = plan.dish_id;
                        }
                    });
                })
                .catch(err => console.error(err));
        }

        // Các hàm phụ trợ
        function changeWeek(offset) {
            currentWeekStart.setDate(currentWeekStart.getDate() + offset * 7);
            initWeekSelector();
        }

        function initWeekSelector() {
            updateDateLabels();
            loadSchedule();
        }

        function formatDateDisplay(date) {
            return `${date.getDate()}/${date.getMonth() + 1}`;
        }

        function formatDateSQL(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }
    </script>
    {{-- </body>

    </html> --}}
@endsection
