<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\DishesRequest;
use App\Models\Category;
use App\Models\Dishes;
use App\Models\MealType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Nette\Utils\Type;

class AdminController extends Controller
{
    public function index()
    {
        $Dishes = Dishes::all();

        return view('Admin.index', ['dishes' => $Dishes]);
    }
    public function create()
    {
        // Lấy danh sách danh mục
        $category = Category::all();

        // Lấy danh sách loại (Sáng, Trưa, Canh...) để hiển thị ở dropdown đầu tiên
        $meal_types = MealType::all();

        return view('Admin.create', compact('category', 'meal_types'));
    }

    public function postdish(DishesRequest $request)
    {
        if ($request->hasFile('image_path')) { //$request->hasFile('thumbnail'): nếu có file từ thumbnail gửi lên
            $file = $request->file('image_path'); //$request->file('thumbnail'): lấy nội dung từ thumbnail
            // xử lí tên file để lưu tránh trường hợp tên trùng nhau thì nối tên file với thời gian
            $fileName = time() . "-" . $file->getClientOriginalName(); //$file->getClientOriginalName() : lấy tên file gốc
            // xử lí lưu file
            $path = $file->storeAs('images', $fileName, 'public'); //'images', $fileName: tạo thư mục là images và lưu tên file vào
            //mặc đỊnh ảnh sẽ được lưu trong "storage/app/private/(tên thư mục lưu ảnh)"

        }
        // 2. Lấy thông tin phụ (category_name, type_name)
        // Vì bảng dishes của bạn yêu cầu lưu cả tên, ta phải query để lấy ra.
        $category = DB::table('categories')->where('category_id', $request->category_id)->first();

        // Lấy thông tin Meal Type dựa trên mytypeid trong category
        $mealType = DB::table('meal_types')->where('id', $category->mytypeid)->first();

        // 3. Thêm vào cơ sở dữ liệu
        DB::table('dishes')->insert([
            'dish_name'     => $request->dish_name,
            'image_path'    => $path,
            'category_id'   => $request->category_id,
            // Lưu tên danh mục lấy từ DB
            'category_name' => $category->category_name,
            // Lưu tên loại bữa ăn (nếu không tìm thấy thì để chuỗi rỗng để tránh lỗi)
            'type_name'     => $mealType ? $mealType->type_name : 'Khác',
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        return redirect()->route('admin.index')->with('success', 'Thêm món ăn thành công');
    }

    public function edit($id)
    {
        $dish = DB::table('dishes')->where('dish_id', $id)->first();
        $categary = Category::all();
        $meal_types = MealType::all(); // ← Lấy tất cả meal types
        // ← THÊM: Lấy meal_type_id từ category của món ăn này
        $current_meal_type_id = null;
        if ($dish->category_id) {
            $category = DB::table('categories')
                ->where('category_id', $dish->category_id)
                ->first();
            if ($category) {
                $current_meal_type_id = $category->mytypeid;
            }
        }

        return view('Admin.edit', compact('dish', 'categary', 'meal_types'));
    }

    public function update(DishesRequest $request, $id)
    {
        $oldPath = DB::table('dishes')->where('dish_id', $id)->value('image_path');

        if ($request->hasFile('image_path')) {
            // Xóa ảnh cũ
            if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
            $file = $request->file('image_path');
            $fileName = time() . "-" . $file->getClientOriginalName();
            $path = $file->storeAs('images', $fileName, 'public');
        } else {
            $path = $oldPath;
        }

        DB::table('dishes')->where('dish_id', $id)->update([
            'dish_name'   => $request->get('dish_name'),
            'category_id' => $request->get('category_id'),
            'image_path'  => $path,
            'updated_at'  => now(),
        ]);

        return redirect()->route('admin.index')->with('success', 'Sửa món ăn thành công!');
    }

    public function destroy($id)
    {
        $dish = DB::table('dishes')->where('dish_id', $id)->first();

        if ($dish && $dish->image_path) {
            Storage::disk('public')->delete($dish->image_path);
        }

        DB::table('dishes')->where('dish_id', $id)->delete();

        return redirect()->route('admin.index')->with('success', 'Xóa món ăn thành công!');
    }
}
