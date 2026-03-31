@extends('layout')
@section('title', 'Quản lý Sinh viên')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2>👥 Danh sách Sinh viên</h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('students.create') }}" class="btn btn-primary btn-lg">➕ Thêm Sinh viên</a>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('students.index') }}" class="row g-3">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Tìm theo tên hoặc email..." 
                    value="{{ $search }}">
            </div>
            <div class="col-md-3">
                <select name="sort" class="form-select">
                    <option value="name" {{ $sort == 'name' ? 'selected' : '' }}>Tên</option>
                    <option value="email" {{ $sort == 'email' ? 'selected' : '' }}>Email</option>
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

@if($students->count())
    <div class="table-responsive">
        <table class="table table-hover table-striped">
            <thead class="table-primary">
                <tr>
                    <th>#</th>
                    <th>Tên</th>
                    <th>Email</th>
                    <th>Tín chỉ</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $index => $student)
                    <tr>
                        <td><strong>{{ ($students->currentPage() - 1) * $students->perPage() + $loop->iteration }}</strong></td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>
                            <span class="badge bg-{{ $student->getTotalCredits() >= 15 ? 'warning' : 'info' }}">
                                {{ $student->getTotalCredits() }}/18
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-info">👁️ Xem</a>
                            <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-warning">✏️ Sửa</a>
                            <form method="POST" action="{{ route('students.destroy', $student) }}" style="display:inline;" 
                                onsubmit="return confirm('Xóa sinh viên này?');">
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
        {{ $students->appends(request()->query())->links('pagination::bootstrap-5') }}
    </div>
@else
    <div class="alert alert-info text-center">
        <h5>📭 Chưa có sinh viên</h5>
        <a href="{{ route('students.create') }}" class="btn btn-primary">Thêm sinh viên mới</a>
    </div>
@endif
@endsection
