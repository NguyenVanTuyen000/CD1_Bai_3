@extends('layout')
@section('title', 'Quản lý Môn học')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2>📖 Danh sách Môn học</h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('courses.create') }}" class="btn btn-primary btn-lg">➕ Thêm Môn học</a>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('courses.index') }}" class="row g-3">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Tìm theo tên môn..." 
                    value="{{ $search }}">
            </div>
            <div class="col-md-3">
                <select name="sort" class="form-select">
                    <option value="name" {{ $sort == 'name' ? 'selected' : '' }}>Tên</option>
                    <option value="credits" {{ $sort == 'credits' ? 'selected' : '' }}>Tín chỉ</option>
                    <option value="created_at" {{ $sort == 'created_at' ? 'selected' : '' }}>Ngày tạo</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="order" class="form-select">
                    <option value="asc" {{ $order == 'asc' ? 'selected' : '' }}>↑ Tăng</option>
                    <option value="desc" {{ $order == 'desc' ? 'selected' : '' }}>↓ Giảm</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-info w-100">🔍 Tìm</button>
            </div>
        </form>
    </div>
</div>

@if($courses->count())
    <div class="table-responsive">
        <table class="table table-hover table-striped">
            <thead class="table-primary">
                <tr>
                    <th>#</th>
                    <th>Tên môn học</th>
                    <th>Tín chỉ</th>
                    <th>SV đăng ký</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($courses as $course)
                    <tr>
                        <td><strong>{{ ($courses->currentPage() - 1) * $courses->perPage() + $loop->iteration }}</strong></td>
                        <td>{{ $course->name }}</td>
                        <td><span class="badge bg-primary">{{ $course->credits }}</span></td>
                        <td>{{ $course->getEnrolledCount() }} sinh viên</td>
                        <td>
                            <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-info">👁️ Xem</a>
                            <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-warning">✏️ Sửa</a>
                            <form method="POST" action="{{ route('courses.destroy', $course) }}" style="display:inline;" 
                                onsubmit="return confirm('Xóa môn học này?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">🗑️ Xóa</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $courses->appends(request()->query())->links('pagination::bootstrap-5') }}
    </div>
@else
    <div class="alert alert-info text-center">
        <h5>📭 Chưa có môn học</h5>
        <a href="{{ route('courses.create') }}" class="btn btn-primary">Thêm môn học mới</a>
    </div>
@endif
@endsection
