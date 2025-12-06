<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - FoodWeek</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "primary": "#ff6b35",
                        "primary-dark": "#f7931e",
                        "background": "#ffe5cf",
                        "text-primary": "#2c3e50",
                        "text-secondary": "#7f8c8d",
                    },
                    fontFamily: {
                        "display": ["Be Vietnam Pro", "sans-serif"]
                    },
                },
            },
        }
    </script>

    <style>
        body {
            font-family: 'Be Vietnam Pro', sans-serif;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-[#ffe5cf] to-[#ffd4a3] min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-6xl grid grid-cols-1 md:grid-cols-2 bg-white rounded-3xl shadow-2xl overflow-hidden">

        <!-- Left Side - Brand Info -->
        <div
            class="bg-gradient-to-br from-primary to-primary-dark p-12 flex flex-col justify-center items-center text-white relative overflow-hidden">

            <!-- Decorative circles -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2">
            </div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full translate-y-1/2 -translate-x-1/2">
            </div>

            <div class="relative z-10 text-center">
                <!-- Logo -->
                <div class="mb-8">
                    <h1 class="text-5xl font-black mb-2">🍽️ FoodWeek</h1>
                    <div class="w-20 h-1 bg-white/50 mx-auto rounded-full"></div>
                </div>

                <!-- Welcome Text -->
                <h2 class="text-3xl font-bold mb-4 leading-tight">
                    Gợi ý món ăn ngon<br>cho mỗi ngày!
                </h2>

                <p class="text-lg opacity-90 mb-8 leading-relaxed">
                    Lên thực đơn dễ dàng, tiết kiệm thời gian,<br>
                    bữa ăn phong phú và đầy dinh dưỡng.
                </p>
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="p-12 flex flex-col justify-center">

            <!-- Header -->
            <div class="mb-8">
                <h1
                    class="text-4xl font-black text-text-primary mb-2 bg-gradient-to-r from-primary to-primary-dark bg-clip-text text-transparent">
                    Chào mừng trở lại!
                </h1>
                <p class="text-text-secondary text-base">
                    Đăng nhập để tiếp tục trải nghiệm FoodWeek
                </p>
            </div>

            {{-- đăng nhập --}}
            <form action="{{ route('auth.postLogin') }}" method="POST" class="space-y-6">
                {{--  @csrf chống tấn công csrf --}}
                @csrf

                {{-- trường email --}}
                <div>
                    <label for="email" class="block text-sm font-semibold text-text-primary mb-2">
                        Email
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        placeholder="Nhập email của bạn" required autofocus
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-4 focus:ring-primary/20 focus:border-primary transition-all duration-300 text-base">
                    @error('email')
                        <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                            <span></span>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                {{-- trường password --}}
                <div>
                    <label for="password" class="block text-sm font-semibold text-text-primary mb-2">
                        Mật khẩu
                    </label>
                    <input type="password" id="password" name="password" placeholder="Nhập mật khẩu" required
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-4 focus:ring-primary/20 focus:border-primary transition-all duration-300 text-base">
                    @error('password')
                        <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                            <span></span>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>


                {{-- Button đăng nhập --}}
                <button type="submit"
                    class="w-full bg-gradient-to-r from-primary to-primary-dark text-white font-bold py-3.5 rounded-xl hover:shadow-lg hover:scale-[1.02] active:scale-[0.98] transition-all duration-300 text-lg">
                    Đăng nhập ngay
                </button>

                {{--  Link đăng kí --}}
                <p class="text-center text-text-secondary text-sm">
                    Bạn chưa có tài khoản?
                    <a href="{{ route('auth.register') }}"
                        class="text-primary hover:text-primary-dark font-bold hover:underline transition-colors">
                        Đăng ký ngay
                    </a>
                </p>
            </form>
        </div>

    </div>
</body>

</html>
