<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Blog')</title>

    {{-- Bootstrap CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body>

    {{-- Header --}}
    <header style="background:#24abf3; padding: 15px; text-align:left; justify-content: space-between; display: flex;">
        <h2>Trang quản lí
        </h2> {{-- Ctegory (Danh Mục) --}}
        @auth {{-- khi ở trạng thái login thì mới hiển thị --}}
            <div>
                <span class="text-white">{{ auth()->User()->name }}, </span>{{-- hiển thị tên đăng nhập --}}
                {{-- auth()->User()->name: trong auth gọi model user và lấy tên ra --}}
                <a href="{{ route('auth.logout') }}" class="text-white">logout</a>
            </div>

        @endauth

    </header>

    <main class="container mt-4">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer style="background:#f2f2f2; padding: 10px; text-align:center; margin-top:20px;">
        <p>&copy; {{ date('Y') }} - Copyright by Me</p>
    </footer>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
