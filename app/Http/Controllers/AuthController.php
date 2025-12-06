<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\Dishes;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function index()
    {
        // 1. Lấy 3 món ăn thuộc loại "Sáng" mới nhất
        // Sử dụng like %Sáng% để bao quát các trường hợp ghi là "Bữa Sáng", "Ăn Sáng"...
        $breakfastDishes = Dishes::where('type_name', 'LIKE', '%Buổi sáng%')
            ->orderBy('created_at', 'desc') // Món mới nhất lên đầu
            ->take(3) // Chỉ lấy 3 bản ghi
            ->get();

        // 2. Lấy 3 món ăn thuộc loại "Trưa" hoặc "Tối" (Món chính)
        $mainDishes = Dishes::where(function ($query) {
            $query->where('type_name', 'LIKE', '%Buổi trưa và Tối%');
        })
            ->orderBy('created_at', 'desc') // desc để lấy món mới nhất
            ->take(3)
            ->get();

        $BuoiToi = Dishes::where(function ($query) {
            $query->where('type_name', 'LIKE', '%Buổi trưa và Tối%');
        })
            ->orderBy('created_at', 'asc') // asc để lấy món cũ hơn
            ->take(3)
            ->get();
        // Trả về view với 2 biến riêng biệt
        return view('Home.index', compact('breakfastDishes', 'mainDishes', 'BuoiToi'));
    }

    public function login()
    {
        return view('Auth.login');
    }

    public function register()
    {
        return view('Auth.register'); // trang dang ky 
    }

    public function postLogin(LoginRequest $register)
    {
        $login = $register->only('email', 'password');
        if (Auth::attempt($login)) {
            // luu trong session
            $register->session()->regenerate();
            // laays thong tin nguoi dung dang nhap
            $user = Auth::user();
            if ($user->roles->contains('role_name', 'admin')) {
                return redirect()->route('admin.index');
            }
            return redirect()->route('index');
        }

        return back()->withErrors([
            'password' => 'mật khẩu không đúng '
        ]);
    }
    // hàm đăng ký
    public function postRegister(RegisterRequest $register)
    {
        $user = User::create([
            'name' => $register->get('name'),
            'email' => $register->get('email'),
            'password' => Hash::make($register->get('password'))
        ]);
        // chira dinh role cho user moi dang ky
        UserRole::create([
            'user_id' => $user->user_id,
            'role_id' => 2 // role user
        ]);
        Auth::login($user);
        return redirect()->route('index');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('index');
    }
}
