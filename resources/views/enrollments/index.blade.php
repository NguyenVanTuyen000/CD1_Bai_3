@extends('layout')
@section('title', 'Quản lý Đăng ký Môn học')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2>📝 Danh sách Đăng ký</h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('enrollments.create') }}" class="btn btn-primary btn-lg">➕ Đăng ký Môn</a>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('enrollments.index') }}" class="row g-3">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Tìm theo tên sinh viên..." 
                    value="{{ $search }}">
            </div>
            <div class="col-md-3">
                <select name="sort" class="form-select">
                    <option value="created_at" {{ $sort == 'created_at' ? 'selected' : '' }}>Ngày</option>
                    <option value="student_id" {{ $sort == 'student_id' ? 'selected' : '' }}>Sinh viên</option>
                    <option value="course_id" {{ $sort == 'course_id' ? 'selected' : '' }}>Môn học</option>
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

@if($enrollments->count())
    <div class="table-responsive">
        <table class="table table-hover table-striped">
            <thead class="table-primary">
                <tr>
                    <th>#</th>
                    <th>Tên sinh viên</th>
                    <th>Môn học</th>
                    <th>Tín chỉ</th>
                    <th>Ngày đăng ký</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($enrollments as $enrollment)
                    <tr>
                        <td><strong>{{ ($enrollments->currentPage() - 1) * $enrollments->perPage() + $loop->iteration }}</strong></td>
                        <td>
                            <a href="{{ route('students.show', $enrollment->student) }}">
                                {{ $enrollment->student->name }}
                            </a>
                        </td>
                        <td>
                            <a href="{{ route('courses.show', $enrollment->course) }}">
                                {{ $enrollment->course->name }}
                            </a>
                        </td>
                        <td><span class="badge bg-primary">{{ $enrollment->course->credits }}</span></td>
                        <td>{{ $enrollment->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <form method="POST" action="{{ route('enrollments.destroy', $enrollment) }}" style="display:inline;" 
                                onsubmit="return confirm('Hủy đăng ký này?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">🗑️ Hủy</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $enrollments->appends(request()->query())->links('pagination::bootstrap-5') }}
    </div>
@else
    <div class="alert alert-info text-center">
        <h5>📭 Chưa có đăng ký</h5>
        <a href="{{ route('enrollments.create') }}" class="btn btn-primary">Đăng ký môn học mới</a>
    </div>
@endif
@endsection
