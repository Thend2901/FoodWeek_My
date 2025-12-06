@extends('Admin.main')
@section('title', 'Danh Sách Bài Viết')
@section('content')
    <h1 class="mb-4">Danh Sách Bài Viết</h1>
    <a href="{{ route('admin.create') }}" class="btn btn-primary mb-3">+ Thêm món ăn </a>
    <!-- hiển thị phần message -->
    @if (session('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>ảnh món ăn </th>
                <th>Tên món ăn</th>
                <th>Ngày Tạo</th>
                <th>Hành Động</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dishes as $d)
                <tr>
                    <td>{{ $d->dish_id }}</td>
                    <td>
                        <img width="150px" src="{{ asset('storage/' . $d->image_path) }}" alt="{{ $d->dish_name }}">
                    </td>
                    <td>{{ $d->dish_name }}</td>
                    <td>{{ $d->created_at }}</td>
                    <td>
                        <a href="{{ route('admin.edit', $d->dish_id) }}" class="btn btn-sm btn-warning">Sửa</a>

                        <form action="{{ route('admin.destroy', $d->dish_id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('Bạn chắc chắn muốn xóa món này?')">
                                Xoá
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center"><b>Hiện Chưa Có Dữ Liệu Xin Vui Lòng Tạo Mới Bài Viết !</b></td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
