@extends('Home.Main')
@section('title', 'Các món ăn sáng - FoodWeek')
@section('content')

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" style="padding: 1rem 3%; background: #f8f9fa">
        <a href="{{ route('index') }}">Trang chủ</a> > <span>Bữa sáng</span>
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


    <!-- 1. Giới thiệu về buổi sáng -->
    <section class="intro-section">
        <div class="intro-content">
            <h1>Ăn sáng lành mạnh – Nền tảng cho ngày mới tràn đầy năng lượng!</h1>
            <p>
                Buổi sáng là thời điểm vàng để nạp năng lượng, cải thiện sự tập trung
                và hỗ trợ giảm cân hiệu quả. Một bữa sáng cân bằng với protein, carbs
                phức tạp và vitamin sẽ giúp bạn duy trì sức khỏe tim mạch, ổn định
                đường huyết, và giảm nguy cơ béo phì. Hãy bắt đầu ngày mới với những
                lựa chọn ngon miệng từ FoodWeek!
            </p>
            <button class="explore-btn"
                onclick="document.querySelector('.main-content-area').scrollIntoView({behavior: 'smooth'})">
                Khám phá món ăn <i class="ti-arrow-down"></i>
            </button>
        </div>
    </section>

    <!-- 2. Danh sách món ăn -->
    <div class="main-content-area">
        <div class="content-left">
            <div class="recipe-suggestions">
                <h2>Danh sách món ăn sáng phổ biến <i class="ti-arrow-right"></i></h2>
                <div class="recipes-grid" id="recipesGrid">
                    <!-- Các card món ăn -->
                    @foreach ($phobien as $item)
                        <div class="recipe-card" data-meal="Bánh mì ốp la" data-category="TRUYỀN THỐNG"
                            data-image="./assets/img/an_sang/đo_an/bánh mỳ ốp la.png">
                            <div class="recipe-card-img-wrapper">
                                <img src="{{ asset('storage/' . $item->image_path) }}" alt={{ $item->dish_name }}>
                                <span
                                    class="filter-card-heart {{ in_array($item->dish_id, $likedDishIds ?? []) ? 'active' : '' }}"
                                    onclick="toggleFavorite({{ $item->dish_id }}, this)">
                                    <i class="ti-heart"></i>
                                </span>
                                {{-- <i class="ti-heart"> </i></span> --}}
                            </div>
                            <p class="recipe-category">{{ $item->category_name }}</p>
                            <h3>{{ $item->dish_name }}</h3>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Sidebar mẹo ăn sáng -->
        <div class="sidebar-breakfast">
            <h4>Mẹo ăn sáng</h4>
            <h5>
                Ăn sáng no lâu giúp bạn tập trung, giảm thèm ăn vặt và kiểm soát cân
                nặng. Tập trung vào protein, chất xơ và chất béo lành mạnh – chỉ cần
                10-15 phút chuẩn bị là xong!
            </h5>
            <div class="tips-item">
                <img src="https://images.unsplash.com/photo-1546833999-11b9a7f78e34?w=200&h=150&fit=crop&crop=entropy"
                    alt="Trứng protein" class="tip-image" />
                <div class="tip-content">
                    <h5>Chọn protein cao</h5>
                    <p>
                        Protein giúp no lâu, ổn định đường huyết.
                        <strong>Ví dụ:</strong> Thêm trứng luộc hoặc sữa chua vào bánh mì
                        (15g protein/bữa).
                    </p>
                    <small>Lợi ích: Giảm mệt mỏi, tăng năng suất.</small>
                </div>
            </div>
            <div class="tips-item">
                <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=200&h=150&fit=crop&crop=entropy"
                    alt="Salad rau củ" class="tip-image" />
                <div class="tip-content">
                    <h5>Thêm rau củ</h5>
                    <p>
                        Rau củ cung cấp chất xơ, vitamin mà không tăng calo.
                        <strong>Ví dụ:</strong> Xắt dưa leo vào bánh mì hoặc salad bên
                        cháo (100g rau đủ).
                    </p>
                    <small>Lợi ích: Tiêu hóa tốt, da đẹp, giảm bệnh tim.</small>
                </div>
            </div>
            <div class="tips-item">
                <img src="https://images.unsplash.com/photo-1579588236492-0f7f8e9c8a89?w=200&h=150&fit=crop&crop=entropy"
                    alt="Nước chanh ấm" class="tip-image" />
                <div class="tip-content">
                    <h5>Uống nước ấm</h5>
                    <p>
                        Nước ấm kích thích tiêu hóa, hydrat hóa cơ thể.
                        <strong>Ví dụ:</strong> Uống 1 ly nước ấm chanh sau thức dậy
                        (40°C).
                    </p>
                    <small>Lợi ích: Tăng trao đổi chất, giảm táo bón, tỉnh táo hơn.</small>
                </div>
            </div>
        </div>
    </div>

    <!-- TÌM KIẾM THEO CATEGORY (THAY THẾ PAGINATION) -->
    <section class="category-search-section">
        <div class="category-search-container">
            <h2>Tìm kiếm món ăn theo danh mục</h2>
            <p>Lọc nhanh các món ăn theo sở thích của bạn</p>

            <div class="category-filters">
                {{-- 1. Nút Tất cả: Link về trang gốc không có tham số cate_id --}}
                <a href="{{ route('buoisang') }}" class="category-btn {{ request('cate_id') == null ? 'active' : '' }}">
                    <i class="ti-menu-alt"></i>
                    Tất cả
                </a>
                {{-- <button class="category-btn active" data-category="all">
                    <i class="ti-menu-alt"></i>
                    Tất cả
                </button> --}}
                @foreach ($categories as $item)
                    <a href="{{ route('buoisang', ['cate_id' => $item->category_id]) }}"
                        class="category-btn {{ request('cate_id') == $item->category_id ? 'active' : '' }}">

                        {{-- Icon (Nếu muốn đổi icon theo từng loại, bạn cần thêm logic hoặc cột icon trong DB) --}}
                        <i class="ti-angle-right"></i>

                        {{-- Tên danh mục --}}
                        {{ $item->category_name }}
                    </a>
                @endforeach

            </div>

            <div class="filtered-recipes-grid">
                @foreach ($buoisangDishes as $item)
                    <div class="filter-recipe-card" style="">
                        <div class="filter-recipe-card-img">
                            <img src="{{ asset('storage/' . $item->image_path) }}" alt={{ $item->dish_name }}>
                            <span
                                class="filter-card-heart {{ in_array($item->dish_id, $likedDishIds ?? []) ? 'active' : '' }}"
                                onclick="toggleFavorite({{ $item->dish_id }}, this)">
                                <i class="ti-heart"></i>
                            </span>
                        </div>
                        <div class="filter-recipe-card-content">
                            <p class="filter-card-category">{{ $item->category_name }}</p>
                            <h3>{{ $item->dish_name }}</h3>
                        </div>
                    </div>
                @endforeach
                <!-- Các card món ăn sẽ được render bằng JavaScript -->
            </div>
        </div>
    </section>

    <!-- Bánh xe quay gợi ý ngẫu nhiên -->
    <section class="random-section">
        <h2>Gợi ý ngẫu nhiên cho bữa sáng hôm nay</h2>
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

    <!-- Lịch bữa sáng tuần -->
    <section class="schedule-section">
        <div class="schedule-container">
            <h2>Lịch bữa sáng tuần</h2>
            <p>Chọn món từ danh sách trên và sắp xếp lịch của bạn!</p>

            <!-- Chọn tuần -->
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
                        <th>Thứ</th>
                        <th>Thứ 2 <span class="date-label" id="date2"></span></th>
                        <th>Thứ 3 <span class="date-label" id="date3"></span></th>
                        <th>Thứ 4 <span class="date-label" id="date4"></span></th>
                        <th>Thứ 5 <span class="date-label" id="date5"></span></th>
                        <th>Thứ 6 <span class="date-label" id="date6"></span></th>
                        <th>Thứ 7 <span class="date-label" id="date7"></span></th>
                        <th>Chủ Nhật <span class="date-label" id="date8"></span></th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>Bữa sáng</td>
                        {{-- Lặp qua 7 ngày trong tuần (từ mon2 đến mon8/CN) --}}
                        @for ($i = 2; $i <= 8; $i++)
                            <td>
                                {{-- ID là mon2, mon3... khớp với logic JS cũ của bạn --}}
                                <select id="mon{{ $i }}" class="meal-select">
                                    <option value="">Chọn món</option>
                                    {{-- Đổ dữ liệu món ăn từ biến $buoisangDishes --}}
                                    @foreach ($buoisangDishes as $dish)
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

    <!-- JS -->
    <script src="{{ asset('assets/js/Buoi_sang.js') }}"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            initDropdowns?.();
            loadFavorites();
            initWeekSelector();
        });

        // Scroll effect header
        const header = document.querySelector(".site-header");
        window.addEventListener("scroll", function() {
            if (window.scrollY > 10) header.classList.add("scrolled");
            else header.classList.remove("scrolled");
        });


        // --- BIẾN TOÀN CỤC CHO LỊCH ---
        // Đảm bảo code chạy sau khi mọi thứ đã tải xong
        window.addEventListener("load", function() {
            // Khởi tạo lại tuần và ngày tháng
            initWeekSelector();
            // Load lịch đã lưu từ DB
            loadSchedule();
        });

        // --- BIẾN TOÀN CỤC ---
        // Lưu ý: Tháng trong JS bắt đầu từ 0 (10 là tháng 11)
        var currentWeekStart = new Date(2025, 10, 24);

        // 1. Hàm hiển thị ngày tháng và gán data-sql-date
        function updateDateLabels() {
            const endDate = new Date(currentWeekStart);
            endDate.setDate(endDate.getDate() + 6);

            const weekDisplay = document.getElementById("weekDisplay");
            if (weekDisplay) {
                weekDisplay.textContent = `Tuần ${formatDate(currentWeekStart)} - ${formatDate(endDate)}`;
            }

            // Cập nhật cho Thứ 2 (mon2) đến CN (mon8)
            for (let i = 2; i <= 8; i++) {
                const dateLabel = document.getElementById(`date${i}`);
                if (dateLabel) {
                    const date = new Date(currentWeekStart);
                    date.setDate(date.getDate() + (i - 2));
                    dateLabel.innerText = `(${date.getDate()}/${date.getMonth() + 1})`;

                    // QUAN TRỌNG: Gán ngày chuẩn SQL vào select để dùng khi Lưu
                    const select = document.getElementById(`mon${i}`);
                    if (select) {
                        select.setAttribute('data-sql-date', formatDateSQL(date));
                    }
                }
            }
        }

        // 2. Hàm Lưu Lịch
        function saveSchedule() {
            const scheduleData = [];
            let hasData = false;

            for (let i = 2; i <= 8; i++) {
                const select = document.getElementById(`mon${i}`);
                if (select) {
                    // Lấy value hiện tại (Dish ID)
                    const dishId = select.value;
                    const sqlDate = select.getAttribute('data-sql-date');

                    // Chỉ đẩy vào mảng nếu ngày hợp lệ
                    if (sqlDate) {
                        scheduleData.push({
                            date: sqlDate,
                            dish_id: dishId // Nếu rỗng nghĩa là xóa lịch ngày đó
                        });
                        if (dishId) hasData = true;
                    }
                }
            }

            // Gửi AJAX
            fetch('{{ route('schedule.save') }}', {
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
                        alert("Vui lòng đăng nhập để lưu lịch!");
                        window.location.href = '{{ route('login') }}';
                    } else if (data.status === 'success') {
                        alert("Đã lưu lịch thành công!");
                    } else {
                        alert("Có lỗi xảy ra, vui lòng thử lại.");
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert("Lỗi kết nối server!");
                });
        }


        // 3. Hàm Load Lịch
        function loadSchedule() {
            // Reset các ô chọn về rỗng trước khi load cái mới
            document.querySelectorAll('.meal-select').forEach(el => el.value = "");

            const startDate = formatDateSQL(currentWeekStart);
            const endDateObj = new Date(currentWeekStart);
            endDateObj.setDate(endDateObj.getDate() + 6);
            const endDate = formatDateSQL(endDateObj);

            fetch(`{{ route('schedule.get') }}?start_date=${startDate}&end_date=${endDate}`)
                .then(res => res.json())
                .then(data => {
                    data.forEach(plan => {
                        // Tìm thẻ select có ngày tương ứng
                        const select = document.querySelector(`select[data-sql-date="${plan.plan_date}"]`);
                        if (select) {
                            select.value = plan.dish_id;
                        }
                    });
                })
                .catch(err => console.error("Lỗi tải lịch:", err));
        }

        function changeWeek(offset) {
            currentWeekStart.setDate(currentWeekStart.getDate() + offset * 7);
            initWeekSelector();
        }

        function initWeekSelector() {
            updateDateLabels();
            loadSchedule();
        }

        function formatDate(date) {
            return `${date.getDate()}/${date.getMonth() + 1}/${date.getFullYear()}`;
        }

        function formatDateSQL(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }
    </script>
    {{-- </body> --}}

    {{-- </html> --}}
@endsection
