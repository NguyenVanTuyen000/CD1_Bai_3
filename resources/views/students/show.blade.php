@extends('layout')
@section('title', $student->name)

@section('content')
<div class="row mb-4">
    <div class="col-lg-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">👤 Thông tin Sinh viên</h5>
            </div>
            <div class="card-body">
                <p class="mb-2"><strong>Tên:</strong></p>
                <p class="text-primary">{{ $student->name }}</p>

                <p class="mb-2"><strong>Email:</strong></p>
                <p class="text-primary">{{ $student->email }}</p>

                <p class="mb-2"><strong>Tín chỉ đã đăng ký:</strong></p>
                <p>
                    <span class="badge bg-{{ $totalCredits >= 15 ? 'warning' : 'success' }} fs-6">
                        {{ $totalCredits }}/18
                    </span>
                </p>

                <div class="d-grid gap-2">
                    <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">✏️ Sửa</a>
                    <a href="{{ route('students.index') }}" class="btn btn-secondary">← Quay lại</a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white d-flex justify-content-between">
                <h5 class="mb-0">📖 Môn học Đã đăng ký</h5>
                <a href="{{ route('enrollments.create') }}" class="btn btn-sm btn-light text-dark">➕ Thêm</a>
            </div>
            <div class="card-body">
                @if($enrollments->count())
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Môn học</th>
                                    <th>Tín chỉ</th>
                                    <th>Ngày đăng ký</th>
                                    <th>Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($enrollments as $enrollment)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $enrollment->course->name }}</td>
                                        <td><span class="badge bg-primary">{{ $enrollment->course->credits }}</span></td>
                                        <td>{{ $enrollment->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            <form method="POST" action="{{ route('enrollments.destroy', $enrollment) }}" 
                                                style="display:inline;" onsubmit="return confirm('Hủy đăng ký?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">🗑️ Hủy</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="text-center mt-3">
                        {{ $enrollments->links('pagination::bootstrap-5') }}
                    </div>
                @else
                    <p class="text-muted text-center">📭 Chưa đăng ký môn học nào</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
