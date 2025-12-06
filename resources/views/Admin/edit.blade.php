@extends('Admin.main')
@section('title', 'Sửa Món Ăn')

@section('content')
    <h1 class="mb-4">Sửa Món Ăn</h1>

    <form action="{{ route('admin.update', $dish->dish_id) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="current_image" class="form-label">Ảnh hiện tại</label><br>
            <img width="200px" src="{{ asset('storage/' . $dish->image_path) }}" alt="Ảnh món ăn">
        </div>

        <div class="mb-3">
            <label for="image_path" class="form-label">Đổi ảnh mới (không bắt buộc)</label>
            <input type="file" name="image_path" id="image_path" class="form-control" accept="image/*">
            @error('image_path')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="dish_name" class="form-label">Tên món ăn</label>
            <input type="text" name="dish_name" id="dish_name" class="form-control"
                value="{{ old('dish_name', $dish->dish_name) }}" required placeholder="Ví dụ: Phở bò, Canh chua...">
            @error('dish_name')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="meal_type_select" class="form-label">Chọn Loại bữa ăn (Sáng / Trưa / Canh)</label>
            <select id="meal_type_select" class="form-select" name="meal_type_id" required>
                <option value="">-- Chọn loại bữa ăn trước --</option>
                @foreach ($meal_types as $type)
                    <option value="{{ $type->id }}"
                        {{ old('meal_type_id', $dish->type_name) == $type->id ? 'selected' : '' }}>
                        {{ $type->type_name }}
                    </option>
                @endforeach
            </select>
            @error('meal_type_id')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="category_select" class="form-label">Danh mục món ăn</label>
            <select name="category_id" id="category_select" class="form-select @error('category_id') is-invalid @enderror">
                <option value="">-- Chọn Danh mục --</option>
                @foreach ($categary as $ca)
                    <option value="{{ $ca->category_id }}" data-type-id="{{ $ca->mytypeid }}"
                        {{ old('category_id', $dish->category_id) == $ca->category_id ? 'selected' : '' }}>
                        {{ $ca->category_name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">Cập Nhật</button>
        <a href="{{ route('admin.index') }}" class="btn btn-secondary">Quay Lại</a>
    </form>

    {{-- Script xử lý logic chọn Loại -> hiện Danh mục --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const typeSelect = document.getElementById('meal_type_select');
            const categorySelect = document.getElementById('category_select');
            const categoryOptions = Array.from(categorySelect.options);

            // Lưu giá trị meal_type_id và category_id hiện tại của món ăn
            const currentMealTypeId = "{{ old('meal_type_id', $current_meal_type_id ?? '') }}";
            const currentCategoryId = "{{ old('category_id', $dish->category_id) }}";

            // Hàm lọc danh mục theo loại bữa ăn
            function filterCategories(selectedTypeId) {
                categoryOptions.forEach(option => {
                    if (option.value === "") return; // Bỏ qua option mặc định

                    const optionTypeId = option.getAttribute('data-type-id');

                    if (optionTypeId == selectedTypeId) {
                        option.style.display = 'block'; // Hiện
                    } else {
                        option.style.display = 'none'; // Ẩn
                    }
                });
            }

            // Khi trang load, tự động hiện các danh mục phù hợp với meal_type hiện tại
            if (currentMealTypeId) {
                filterCategories(currentMealTypeId);
                categorySelect.disabled = false;
            }

            // Khi thay đổi loại bữa ăn
            typeSelect.addEventListener('change', function() {
                const selectedTypeId = this.value;

                if (selectedTypeId) {
                    categorySelect.disabled = false;
                    filterCategories(selectedTypeId);

                    // Reset về mặc định nếu category hiện tại không thuộc loại mới
                    const selectedCategory = categorySelect.options[categorySelect.selectedIndex];
                    if (selectedCategory && selectedCategory.getAttribute('data-type-id') !=
                        selectedTypeId) {
                        categorySelect.value = "";
                    }
                } else {
                    categorySelect.disabled = true;
                    categorySelect.value = "";
                }
            });
        });
    </script>
@endsection
