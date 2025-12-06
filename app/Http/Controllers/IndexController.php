<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Dishes;
use App\Models\Favorites;
use App\Models\Meal_plans;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class IndexController extends Controller
{
    // =========================================================================
    // PHẦN 1: CÁC HÀM XỬ LÝ LOGIC YÊU THÍCH (AJAX)
    // =========================================================================

    /**
     * Xử lý Click thả tim (Toggle: Có rồi thì xóa, chưa có thì thêm)
     */
    public function toggleFavorite(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'login_required']);
        }

        $userId = Auth::id();
        $dishId = $request->dish_id;

        // Kiểm tra xem đã like chưa
        $existing = Favorites::where('user_id', $userId)->where('dish_id', $dishId)->first();

        if ($existing) {
            $existing->delete(); // Xóa (Unlike)
            $action = 'removed';
        } else {
            Favorites::create([ // Thêm (Like)
                'user_id' => $userId,
                'dish_id' => $dishId
            ]);
            $action = 'added';
        }

        // Đếm lại tổng số để cập nhật Header
        $count = Favorites::where('user_id', $userId)->count();

        return response()->json([
            'status' => 'success',
            'action' => $action,
            'count' => $count
        ]);
    }

    /**
     * Lấy danh sách món yêu thích cho Sidebar (Kết hợp bảng dishes để lấy ảnh/tên)
     */
    public function getFavorites()
    {
        if (!Auth::check()) return response()->json([]);

        $favorites = Favorites::join('dishes', 'favorites.dish_id', '=', 'dishes.dish_id')
            ->where('favorites.user_id', Auth::id())
            ->select(
                'favorites.favorite_id',
                'dishes.dish_id',
                'dishes.dish_name',
                'dishes.image_path',
                'dishes.category_name'
            )
            ->orderBy('favorites.created_at', 'desc')
            ->get();

        return response()->json($favorites);
    }

    /**
     * Xóa 1 món khỏi Sidebar (Nút X đỏ)
     */
    public function removeFavorite(Request $request)
    {
        if (!Auth::check()) return response()->json(['status' => 'error']);

        Favorites::where('user_id', Auth::id())
            ->where('dish_id', $request->dish_id)
            ->delete();

        $count = Favorites::where('user_id', Auth::id())->count();
        return response()->json(['status' => 'success', 'count' => $count]);
    }

    /**
     * Xóa tất cả món yêu thích
     */
    public function clearFavorites()
    {
        if (!Auth::check()) return response()->json(['status' => 'error']);

        Favorites::where('user_id', Auth::id())->delete();

        return response()->json(['status' => 'success', 'count' => 0]);
    }

    // =========================================================================
    // PHẦN 2: CÁC HÀM HIỂN THỊ TRANG (VIEW)
    // =========================================================================

    // Hàm phụ trợ: Lấy danh sách ID món đã like để tô đỏ tim khi load trang
    private function getLikedDishIds()
    {
        if (Auth::check()) {
            return Favorites::where('user_id', Auth::id())->pluck('dish_id')->toArray();
        }
        return [];
    }

    public function buoisang(Request $request)
    {
        $phobien = Dishes::where('type_name', 'LIKE', '%Buổi sáng%')
            ->where('phobien', 1)
            ->orderBy('created_at', 'desc') // Sắp xếp nếu cần
            ->get();
        // B1: Tìm ID của loại bữa ăn là "Sáng" trong bảng meal_types
        $loaiBuoiSang = DB::table('meal_types')
            ->where('type_name', 'LIKE', '%Buổi sáng%')
            ->first();

        $categories = []; // Mặc định rỗng nếu chưa định nghĩa MealType
        if ($loaiBuoiSang) {
            // B2: Lấy tất cả danh mục có mytypeid trùng với ID của buổi sáng
            $categories = DB::table('categories')
                ->where('mytypeid', $loaiBuoiSang->id)
                ->get();
        }

        // Khởi tạo query lấy món ăn có type_name chứa chữ "Sáng"
        $query = Dishes::where('type_name', 'LIKE', '%Buổi sáng%');

        // Kiểm tra: Nếu người dùng bấm chọn 1 danh mục (có cate_id trên URL)
        if ($request->has('cate_id') && $request->cate_id != null) {
            $query->where('category_id', $request->cate_id);
        }

        $buoisangDishes = $query->orderBy('created_at', 'desc')->get();
        // [MỚI] Lấy danh sách ID đã like để truyền sang View
        $likedDishIds = $this->getLikedDishIds();

        // Trả về View cùng với 2 biến: list món ăn & list danh mục
        return view('Home.Buoi_sang', compact('buoisangDishes', 'categories', 'phobien', 'likedDishIds'));
    }

    public function buoitruatoi(Request $request)
    {
        // --- PHẦN 1: XỬ LÝ MÓN MẶN (TRƯA & TỐI) ---

        // 1.1 Lấy MealType và Danh mục của Trưa/Tối
        $typeMain = DB::table('meal_types')
            ->where('type_name', 'LIKE', '%Buổi trưa và Tối%')
            ->first();

        $categoriesMain = [];
        if ($typeMain) {
            $categoriesMain = DB::table('categories')
                ->where('mytypeid', $typeMain->id)
                ->get();
        }

        // 1.2 Lấy món ăn Trưa/Tối và lọc
        $queryMain = Dishes::where('type_name', 'LIKE', '%Buổi trưa và Tối%');

        // Sử dụng tên tham số 'cate_main' để không bị trùng với món Canh
        if ($request->has('cate_main') && $request->cate_main != null) {
            $queryMain->where('category_id', $request->cate_main);
        }
        $dishesMain = $queryMain->orderBy('created_at', 'desc')->get();


        // --- PHẦN 2: XỬ LÝ MÓN CANH ---

        // 2.1 Lấy MealType và Danh mục của Canh
        // Tìm loại có chữ "Canh"
        $typeCanh = DB::table('meal_types')
            ->where('type_name', 'LIKE', '%Món Canh%')
            ->first();

        $categoriesCanh = [];
        if ($typeCanh) {
            $categoriesCanh = DB::table('categories')
                ->where('mytypeid', $typeCanh->id)
                ->get();
        }

        // 2.2 Lấy món Canh và lọc
        $queryCanh = Dishes::where('type_name', 'LIKE', '%Món Canh%');

        // Sử dụng tên tham số 'cate_canh' riêng biệt
        if ($request->has('cate_canh') && $request->cate_canh != null) {
            $queryCanh->where('category_id', $request->cate_canh);
        }
        $dishesCanh = $queryCanh->orderBy('created_at', 'desc')->get();


        // --- PHẦN 3: MÓN PHỔ BIẾN (Chung) ---
        $phobien = Dishes::where('phobien', 1)
            ->where(function ($q) {
                $q->where('type_name', 'LIKE', '%Buổi trưa và Tối%')
                    ->orWhere('type_name', 'LIKE', '%Món Canh%');
            })
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        // [MỚI] Lấy danh sách ID đã like
        $likedDishIds = $this->getLikedDishIds();

        return view('Home.Buoi_TruaToi', compact(
            'dishesMain',
            'categoriesMain',
            'dishesCanh',
            'categoriesCanh',
            'phobien',
            'likedDishIds'
        ));
    }

    // xử lý lưu lịch ăn uống (AJAX)
    // public function saveSchedule(Request $request)
    // {
    //     if (!Auth::check()) return response()->json(['status' => 'login_required']);

    //     $scheduleData = $request->schedule; // Dữ liệu gửi lên: [{date: 'Y-m-d', dish_id: 1}, ...]
    //     $userId = Auth::id();

    //     foreach ($scheduleData as $item) {
    //         // Chỉ lưu nếu người dùng có chọn món (dish_id khác rỗng)
    //         if (!empty($item['dish_id'])) {
    //             Meal_plans::updateOrCreate(
    //                 [
    //                     'user_id'   => $userId,
    //                     'plan_date' => $item['date'],
    //                     'slot_type' => 'Breakfast' // Cố định là bữa sáng cho trang này
    //                 ],
    //                 [
    //                     'dish_id'   => $item['dish_id'],
    //                     'meal_time' => $item['date'], // Lưu tạm giống ngày
    //                     'updated_at' => now()
    //                 ]
    //             );
    //         } else {
    //             // Nếu người dùng chọn "Chọn món" (value rỗng) -> Xóa lịch ngày đó
    //             Meal_plans::where('user_id', $userId)
    //                 ->where('plan_date', $item['date'])
    //                 ->where('slot_type', 'Breakfast')
    //                 ->delete();
    //         }
    //     }

    //     return response()->json(['status' => 'success']);
    // }
    public function saveSchedule(Request $request)
    {
        if (!Auth::check()) return response()->json(['status' => 'login_required']);

        $scheduleData = $request->schedule;
        $userId = Auth::id();

        DB::beginTransaction(); // Thêm transaction để đảm bảo an toàn dữ liệu
        try {
            foreach ($scheduleData as $item) {
                // Kiểm tra dish_id có giá trị và là số
                if (!empty($item['dish_id']) && is_numeric($item['dish_id'])) {
                    Meal_plans::updateOrCreate(
                        [
                            'user_id'   => $userId,
                            'plan_date' => $item['date'],
                            'slot_type' => 'Breakfast'
                        ],
                        [
                            'dish_id'   => $item['dish_id'],
                            'meal_time' => $item['date'],
                            'updated_at' => now()
                        ]
                    );
                } else {
                    // Nếu chọn "Chọn món" (value rỗng) -> Xóa
                    Meal_plans::where('user_id', $userId)
                        ->where('plan_date', $item['date'])
                        ->where('slot_type', 'Breakfast')
                        ->delete();
                }
            }
            DB::commit();
            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    // --- 2. LẤY LỊCH THEO KHOẢNG THỜI GIAN (AJAX) ---
    public function getSchedule(Request $request)
    {
        if (!Auth::check()) return response()->json([]);

        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $plans = Meal_plans::where('user_id', Auth::id())
            ->where('slot_type', 'Breakfast')
            ->whereBetween('plan_date', [$startDate, $endDate])
            ->get(['plan_date', 'dish_id']);

        return response()->json($plans);
    }

    // 1. Hàm LƯU riêng cho Trưa & Tối
    public function saveScheduleDinner(Request $request)
    {
        if (!Auth::check()) return response()->json(['status' => 'login_required']);

        $scheduleData = $request->schedule;
        $userId = Auth::id();

        DB::beginTransaction();
        try {
            foreach ($scheduleData as $item) {
                // Kiểm tra dữ liệu đầu vào
                if (!empty($item['dish_id']) && is_numeric($item['dish_id']) && !empty($item['slot_type'])) {

                    // Chỉ lưu nếu slot_type là Lunch hoặc Dinner (để an toàn)
                    if (in_array($item['slot_type'], ['Lunch', 'Lunch_Soup', 'Dinner', 'Dinner_Soup'])) {
                        Meal_plans::updateOrCreate(
                            [
                                'user_id'   => $userId,
                                'plan_date' => $item['date'],
                                'slot_type' => $item['slot_type'] // Lưu đúng loại slot
                            ],
                            [
                                'dish_id'   => $item['dish_id'],
                                'meal_time' => $item['date'],
                                'updated_at' => now()
                            ]
                        );
                    }
                } else {
                    // Xóa món nếu người dùng chọn "Chọn món" (value rỗng)
                    if (!empty($item['slot_type'])) {
                        Meal_plans::where('user_id', $userId)
                            ->where('plan_date', $item['date'])
                            ->where('slot_type', $item['slot_type'])
                            ->delete();
                    }
                }
            }
            DB::commit();
            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    // 2. Hàm LẤY dữ liệu riêng cho Trưa & Tối
    public function getScheduleDinner(Request $request)
    {
        if (!Auth::check()) return response()->json([]);

        $startDate = $request->start_date;
        $endDate = $request->end_date;

        // Chỉ lấy các bản ghi thuộc nhóm Trưa/Tối
        $plans = Meal_plans::where('user_id', Auth::id())
            ->whereBetween('plan_date', [$startDate, $endDate])
            ->whereIn('slot_type', ['Lunch', 'Lunch_Soup', 'Dinner', 'Dinner_Soup'])
            ->get(['plan_date', 'dish_id', 'slot_type']);

        return response()->json($plans);
    }
}
