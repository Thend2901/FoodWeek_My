<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="./assets/css/index1.css">
    <link rel="stylesheet" href="./assets/css/Buoi_TruaToi.css" />
    <link rel="stylesheet" href="./assets/css/buoi_sang.css" />

    <link rel="stylesheet" href="./assets/themify-icons-font/themify-icons/themify-icons.css">
    <style>
        /* --- SIDEBAR CONTAINER --- */
        .custom-sidebar {
            position: fixed;
            /* Quan trọng: Giúp nó nổi lên trên và không bị đẩy xuống footer */
            top: 0;
            right: -450px;
            /* Mặc định ẩn sang phải */
            width: 400px;
            height: 100vh;
            /* Chiều cao full màn hình */
            background-color: #ffffff;
            z-index: 9999;
            /* Luôn nằm trên cùng */
            transition: right 0.4s cubic-bezier(0.77, 0, 0.175, 1);
            /* Hiệu ứng trượt */
            display: flex;
            flex-direction: column;
            box-shadow: -5px 0 25px rgba(0, 0, 0, 0.15);
        }

        .custom-sidebar.active {
            right: 0;
            /* Khi có class active thì trượt ra */
        }

        /* Overlay (Lớp nền mờ) */
        .cart-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9998;
            display: none;
            backdrop-filter: blur(2px);
        }

        .cart-overlay.active {
            display: block;
        }

        /* Header Sidebar */
        .sidebar-header {
            background: linear-gradient(135deg, #ff7e5f, #feb47b);
            padding: 20px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .header-title {
            font-size: 1.3rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Body List */
        .sidebar-body {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            background-color: #f8f9fa;
        }

        /* Footer Sidebar */
        .sidebar-footer {
            padding: 20px;
            background: white;
            border-top: 1px solid #eee;
        }

        /* Nút Xóa tất cả */
        .clear-all-btn {
            width: 100%;
            padding: 14px;
            background-color: #ff4757;
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            text-transform: uppercase;
        }

        .clear-all-btn:hover {
            background-color: #e84118;
        }

        /* Nút đóng X */
        .close-btn {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            cursor: pointer;
        }

        /* Style cho từng món ăn trong sidebar */
        .fav-item {
            background: white;
            padding: 15px;
            border-radius: 16px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        }

        .fav-item img {
            width: 70px;
            height: 70px;
            border-radius: 12px;
            object-fit: cover;
            margin-right: 15px;
        }

        .fav-info h4 {
            margin: 0;
            font-size: 1rem;
        }

        .fav-info span {
            font-size: 0.8rem;
            color: #ff6b35;
            font-weight: bold;
        }

        /* Nút xóa món ăn trong danh sách */
        .fav-remove {
            /* 1. Đẩy nút sang sát lề phải */
            margin-left: auto;

            /* 2. Style giao diện */
            border: none;
            background: transparent;
            /* Nền trong suốt cho thoáng */
            color: #aaa;
            /* Màu xám nhạt mặc định */
            font-size: 16px;
            cursor: pointer;

            /* 3. Tạo hình tròn nhỏ để khi hover sẽ đẹp */
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        /* Hiệu ứng khi di chuột vào */
        .fav-remove:hover {
            background-color: #ffe6e6;
            /* Nền hồng nhạt */
            color: #ff4d4f;
            /* Icon chuyển đỏ */
        }
    </style>
</head>

<body>
    <header class="site-header">
        <div class="header-main">
            <!-- Logo -->
            <div class="header-logo">
                <h1><a href="{{ url('/') }}">FoodWeek</a></h1>
            </div>

            <!-- Phần Auth -->
            @guest
                <!-- Khi chưa đăng nhập -->
                <div class="auth-buttons">
                    <a href="{{ route('login') }}" class="trial">
                        <i class="ti-user"></i> Đăng nhập
                    </a>
                </div>
            @endguest

            @auth
                <!-- Khi đã đăng nhập -->
                <div class="auth-buttons">
                    <!-- Icon giỏ hàng yêu thích -->
                    <div class="cart-icon" onclick="toggleCart()">
                        <i class="ti-heart"></i>
                        <span class="cart-badge" id="cartBadge">0</span>
                    </div>

                    <!-- Dropdown user -->
                    <div class="user-dropdown">
                        <button class="user-btn" onclick="toggleUserMenu()">
                            <i class="ti-user"></i>
                            <span>{{ auth()->user()->name }}</span>
                            <i class="ti-angle-down"></i>
                        </button>

                        <!-- Menu dropdown -->
                        <div class="user-menu" id="userMenu">
                            <a href="{{ route('auth.logout') }}" class="logout-link">
                                <i class="ti-hand-point-right"></i>
                                Đăng xuất
                            </a>
                        </div>
                    </div>
                </div>
            @endauth
        </div>

        <!-- Navigation -->
        <nav class="main-nav">
            <a href="{{ route('buoisang') }}">Bữa sáng</a>
            <a href="{{ route('buoitruatoi') }}">Bữa trưa & Bữa tối</a>
            <a href="#">Liên hệ</a>
        </nav>
        {{-- <div class="cart-sidebar" id="cartSidebar">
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
        </div> --}}

    </header>

    <main>
        @yield('content')
    </main>
    <!-- Footer -->
    <footer>
        <p>© 2025 FoodWeek - Mọi quyền được bảo lưu</p>
    </footer>

    <!-- JavaScript -->
    <script src="{{ asset('assets/js/index1.js') }}"></script>
    {{-- <script>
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

        
    </script> --}}
    {{-- <script>
        // Hàm xử lý khi bấm tim ở món ăn
        function toggleFavorite(dishId, element) {
            // Ngăn hành vi mặc định (tránh load lại trang nếu nằm trong thẻ a)
            if (event) event.preventDefault();

            fetch('{{ route('favorite.toggle') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        dish_id: dishId
                    })
                })
                .then(res => res.json())
                .then(data => {
                    // 1. Nếu chưa đăng nhập
                    if (data.status === 'login_required') {
                        alert('Vui lòng đăng nhập để lưu món ăn!');
                        window.location.href = '{{ route('login') }}';
                        return;
                    }

                    // 2. Nếu thành công
                    if (data.status === 'success') {
                        // A. Đổi màu trái tim ngay lập tức
                        if (data.action === 'added') {
                            element.classList.add('active'); // Thêm class đỏ
                        } else {
                            element.classList.remove('active'); // Bỏ class đỏ
                        }

                        // B. Cập nhật số lượng trên Header
                        const badge = document.getElementById('cartBadge');
                        if (badge) badge.innerText = data.count;

                        // C. Nếu Sidebar đang mở -> Load lại danh sách Sidebar ngay lập tức
                        const sidebar = document.getElementById('favoriteSidebar');
                        if (sidebar && sidebar.classList.contains('active')) {
                            loadFavorites();
                        }
                    }
                })
                .catch(err => console.error(err));
        }
    </script> --}}
    <div class="cart-overlay" id="cartOverlay" onclick="toggleCart()"></div>

    <div class="custom-sidebar" id="favoriteSidebar">
        <div class="sidebar-header">
            <div class="header-title"><i class="ti-heart"></i> Món yêu thích</div>
            <button class="close-btn" onclick="toggleCart()"><i class="ti-close"></i></button>
        </div>
        <div class="sidebar-body" id="favoriteListBody">
            <div style="text-align:center; margin-top:50px; color:#666;">Đang tải...</div>
        </div>
        <div class="sidebar-footer">
            <button class="clear-all-btn" onclick="clearAllFavorites()">
                <i class="ti-trash"></i> Xóa tất cả
            </button>
        </div>
    </div>

    <script>
        // 1. Bật/Tắt Sidebar
        function toggleCart() {
            const sidebar = document.getElementById('favoriteSidebar');
            const overlay = document.getElementById('cartOverlay');
            if (sidebar.classList.contains('active')) {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            } else {
                sidebar.classList.add('active');
                overlay.classList.add('active');
                loadFavorites(); // Tải dữ liệu khi mở
            }
        }

        // 2. Click Tim (Thêm/Xóa)
        function toggleFavorite(dishId, element) {
            if (event) event.preventDefault(); // Chặn thẻ a

            fetch('{{ route('favorite.toggle') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        dish_id: dishId
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'login_required') {
                        alert('Vui lòng đăng nhập!');
                        window.location.href = '{{ route('login') }}';
                        return;
                    }
                    if (data.status === 'success') {
                        // Đổi màu tim ngay lập tức
                        if (data.action === 'added') element.classList.add('active');
                        else element.classList.remove('active');

                        // Cập nhật số lượng trên header
                        const badge = document.getElementById('cartBadge');
                        if (badge) badge.innerText = data.count;

                        // Nếu sidebar đang mở thì tải lại danh sách
                        const sidebar = document.getElementById('favoriteSidebar');
                        if (sidebar && sidebar.classList.contains('active')) loadFavorites();
                    }
                });
        }

        // 3. Tải danh sách Sidebar
        function loadFavorites() {
            const listBody = document.getElementById('favoriteListBody');
            fetch('{{ route('favorite.list') }}')
                .then(res => res.json())
                .then(data => {
                    if (data.length === 0) {
                        listBody.innerHTML =
                            '<div style="text-align:center; margin-top:50px;">Chưa có món yêu thích</div>';
                        return;
                    }
                    let html = '';
                    data.forEach(item => {
                        html += `
                    <div class="fav-item" id="fav-item-${item.dish_id}">
                        <img src="/storage/${item.image_path}" alt="${item.dish_name}">
                        <div class="fav-info">
                            <h4>${item.dish_name}</h4>
                            <span>${item.category_name}</span>
                        </div>
                        <button class="fav-remove" onclick="removeOneFavorite(${item.dish_id})"><i class="ti-close"></i></button>
                    </div>`;
                    });
                    listBody.innerHTML = html;
                    document.getElementById('cartBadge').innerText = data.length;
                });
        }

        // 4. Xóa 1 món
        function removeOneFavorite(dishId) {
            if (!confirm('Xóa món này?')) return;
            fetch('{{ route('favorite.remove') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        dish_id: dishId
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        document.getElementById(`fav-item-${dishId}`).remove();
                        if (data.count === 0) loadFavorites();
                        document.getElementById('cartBadge').innerText = data.count;

                        // Bỏ đỏ tim ở ngoài giao diện chính (nếu có)
                        const heartBtn = document.querySelector(`span[onclick="toggleFavorite(${dishId}, this)"]`);
                        if (heartBtn) heartBtn.classList.remove('active');
                    }
                });
        }

        // 5. Xóa tất cả
        function clearAllFavorites() {
            if (!confirm('Xóa tất cả?')) return;
            fetch('{{ route('favorite.clear') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(res => res.json())
                .then(() => {
                    loadFavorites();
                    document.getElementById('cartBadge').innerText = 0;
                    // Bỏ đỏ tất cả tim ngoài giao diện
                    document.querySelectorAll('.filter-card-heart.active').forEach(el => el.classList.remove('active'));
                });
        }
    </script>
</body>

</html>
