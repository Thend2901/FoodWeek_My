@extends('Home.Main')
@section('title', 'FoodWeek - Gợi ý đồ ăn')
@section('content')


    <section class="family-banner" style="background-image: url('{{ asset('assets/img/Home/anh_gd.png') }}');">
        <div class="hero-text2">
            <h2>Dành thời gian cho gia đình, không phải cho việc bếp núc.</h2>
            <p>
                Kế hoạch của chúng tôi giúp bạn giảm stress khi lên thực đơn và đi chợ,
                để bạn có nhiều khoảnh khắc quý giá hơn bên những người thân yêu.
            </p>
        </div>
    </section>

    <!-- Hero Section 1 -->
    <section class="hero">
        <div class="hero-text">
            <h2>FoodWeek – Gợi ý món ăn ngon cho mỗi ngày trong tuần!</h2>
            <p>
                FoodWeek giúp bạn lên thực đơn dễ dàng hơn với những gợi ý món ăn phong phú, cân bằng và đầy cảm hứng.
                Dù là bữa sáng nhanh gọn, bữa trưa năng lượng hay bữa tối ấm cúng, chúng tôi luôn mang đến ý tưởng mới
                cho từng ngày trong tuần.
            </p>
        </div>
        <div class="pizza-side">
            <img src="{{ asset('assets/img/Home/anh3.png') }}" alt="pic1">
        </div>
        <div class="hero-img">
            <img src="{{ asset('assets/img/Home/anh_1.png') }}" alt="Delicious food">
        </div>
    </section>

    <!-- Hero Section 2 -->
    <section class="hero">
        <div class="hero-img">
            <img src="{{ asset('assets/img/Home/anh_2.png') }}" alt="Delicious food">
        </div>
        <div class="hero-text">
            <h2>Không cần đau đầu nghĩ hôm nay ăn gì!</h2>
            <p>
                FoodWeek tự động gợi ý thực đơn cả tuần dựa trên sở thích, giúp bạn tiết kiệm thời gian mà vẫn đảm bảo
                bữa ăn phong phú, ngon miệng và dinh dưỡng.
            </p>
        </div>
    </section>

    <!-- Featured Banner -->
    <section class="featured-article-banner-html">
        <img src="{{ asset('assets/img/Home/anh bìa 3.png') }}" alt="Bí quyết tổ chức Giáng Sinh">
        <div class="banner-overlay"></div>
        <div class="banner-content">
            <p class="banner-category">MÓN ĂN NỔI BẬT</p>
            <h2>Trọn bộ món 'hit': Sáng, Trưa, Tối</h2>
            <p class="banner-description">
                Bạn đang tìm cảm hứng? Đây là danh sách các món ăn "quốc dân"
                cho bữa sáng, trưa, và tối mà ai cũng mê,
                được cộng đồng FoodWeek bình chọn nhiều nhất.
            </p>
            <a href="#" class="read-more-btn">Đọc thêm <i class="ti-arrow-right"></i></a>
        </div>
    </section>

    <!-- Bữa Sáng -->

    <section class="recipe-suggestions">
        <div class="recipe-cards-container">
            @foreach ($breakfastDishes as $item)
                <a href="#" class="recipe-card">
                    <div class="recipe-card-img-wrapper">
                        <img src="{{ asset('storage/' . $item->image_path) }}" alt={{ $item->dish_name }}>
                        <span class="heart-icon"><i class="ti-heart"></i></span>
                    </div>
                    <p class="recipe-category">{{ $item->category_name }}</p>
                    <h3>{{ $item->dish_name }}</h3>
                </a>
            @endforeach
        </div>

    </section>

    <!-- Bữa Trưa & Tối -->
    <section class="recipe-suggestions">
        <div class="recipe-cards-container">
            @foreach ($mainDishes as $item)
                <a href="#" class="recipe-card">
                    <div class="recipe-card-img-wrapper">
                        <img src="{{ asset('storage/' . $item->image_path) }}" alt={{ $item->dish_name }}>
                        <span class="heart-icon"><i class="ti-heart"></i></span>
                    </div>
                    <p class="recipe-category">{{ $item->category_name }}</p>
                    <h3>{{ $item->dish_name }}</h3>
                </a>
            @endforeach
        </div>

    </section>

    <section class="recipe-suggestions">
        <div class="recipe-cards-container">
            @foreach ($BuoiToi as $item)
                <a href="#" class="recipe-card">
                    <div class="recipe-card-img-wrapper">
                        <img src="{{ asset('storage/' . $item->image_path) }}" alt={{ $item->dish_name }}>
                        <span class="heart-icon"><i class="ti-heart"></i></span>
                    </div>
                    <p class="recipe-category">{{ $item->category_name }}</p>
                    <h3>{{ $item->dish_name }}</h3>
                </a>
            @endforeach
        </div>

    </section>



    <!-- JavaScript -->
    <script src="{{ asset('assets/js/index1.js') }}"></script>
    <script>
        // Header scroll effect
        document.addEventListener("DOMContentLoaded", function() {
            const header = document.querySelector(".site-header");

            window.addEventListener("scroll", function() {
                if (window.scrollY > 10) {
                    header.classList.add("scrolled");
                } else {
                    header.classList.remove("scrolled");
                }
            });
        });

        // Toggle user menu dropdown
        function toggleUserMenu() {
            const userMenu = document.getElementById('userMenu');
            userMenu.classList.toggle('active');
        }

        // Toggle cart sidebar (nếu có)
        function toggleCart() {
            alert('Chức năng giỏ hàng yêu thích đang được phát triển!');
            // Sau này bạn có thể thêm logic hiển thị sidebar tại đây
        }

        // Đóng menu khi click bên ngoài
        document.addEventListener('click', function(event) {
            const userDropdown = document.querySelector('.user-dropdown');
            const userMenu = document.getElementById('userMenu');

            if (userMenu && userDropdown && !userDropdown.contains(event.target)) {
                userMenu.classList.remove('active');
            }
        });
    </script>
@endsection
