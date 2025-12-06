@extends('Admin.main')
@section('title', 'Thêm Bài Viết')

@section('content')
    <h1 class="mb-4">Tạo Mới Món Ăn</h1>

    <form action="{{ route('admin.postdish') }}" method="post" novalidate enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="image_path" class="form-label">Ảnh món ăn</label><br>
            <input type="file" name="image_path" id="image_path" class="form-control" accept="image/*">
            @error('image_path')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="dish_name" class="form-label">Tên món ăn</label>
            <input type="text" name="dish_name" id="dish_name" class="form-control" value="{{ old('dish_name') }}"
                required placeholder="Ví dụ: Phở bò, Canh chua...">
            @error('dish_name')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="meal_type_select" class="form-label">Chọn Loại bữa ăn (Sáng / Trưa / Canh)</label>
            <select id="meal_type_select" class="form-select" name="meal_type_id" required>
                <option value="">-- Chọn loại bữa ăn trước --</option>
                {{-- Biến $meal_types được truyền từ Controller --}}
                {{-- foreach hiển thị  --}}
                @foreach ($meal_types as $type)
                    <option value="{{ $type->id }}">{{ $type->type_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="category_select" class="form-label">Danh mục món ăn</label>
            <select name="category_id" id="category_select" class="form-select @error('category_id') is-invalid @enderror"
                disabled>
                <option value="">-- Chọn Danh mục --</option>
                @foreach ($category as $ca)
                    {{-- Thêm thuộc tính data-type-id để JS nhận biết danh mục này thuộc loại nào --}}
                    <option value="{{ $ca->category_id }}" data-type-id="{{ $ca->mytypeid }}"
                        {{ old('category_id') == $ca->category_id ? 'selected' : '' }}>
                        {{ $ca->category_name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">Lưu Món Ăn</button>
        <a href="{{ route('admin.postdish') }}" class="btn btn-secondary">Quay lại</a>
    </form>

    {{-- Script xử lý logic chọn Loại -> hiện Danh mục --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const typeSelect = document.getElementById('meal_type_select');
            const categorySelect = document.getElementById('category_select');
            const categoryOptions = Array.from(categorySelect.options); // Lấy tất cả options ban đầu

            typeSelect.addEventListener('change', function() {
                const selectedTypeId = this.value;

                // Reset danh mục về mặc định
                categorySelect.value = "";

                if (selectedTypeId) {
                    categorySelect.disabled = false; // Bật ô chọn danh mục

                    // Lọc: Ẩn các danh mục không khớp, hiện các danh mục khớp
                    categoryOptions.forEach(option => {
                        if (option.value === "") return; // Bỏ qua option mặc định

                        const optionTypeId = option.getAttribute('data-type-id');

                        if (optionTypeId == selectedTypeId) {
                            option.style.display = 'block'; // Hiện
                        } else {
                            option.style.display = 'none'; // Ẩn
                        }
                    });
                } else {
                    categorySelect.disabled = true; // Khóa lại nếu chưa chọn loại
                }
            });
        });
    </script>
@endsection
