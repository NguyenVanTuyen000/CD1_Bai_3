@extends('layout')
@section('title', $course->name)

@section('content')
<div class="row mb-4">
    <div class="col-lg-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">📖 Thông tin Môn học</h5>
            </div>
            <div class="card-body">
                <p class="mb-2"><strong>Tên:</strong></p>
                <p class="text-primary">{{ $course->name }}</p>

                <p class="mb-2"><strong>Tín chỉ:</strong></p>
                <p>
                    <span class="badge bg-primary fs-6">{{ $course->credits }}</span>
                </p>

                @if($course->description)
                    <p class="mb-2"><strong>Mô tả:</strong></p>
                    <p>{{ $course->description }}</p>
                @endif

                <div class="d-grid gap-2">
                    <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning">✏️ Sửa</a>
                    <a href="{{ route('courses.index') }}" class="btn btn-secondary">← Quay lại</a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">👥 Sinh viên Đã đăng ký ({{ $enrollments->count() }})</h5>
            </div>
            <div class="card-body">
                @if($enrollments->count())
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Tên sinh viên</th>
                                    <th>Email</th>
                                    <th>Ngày đăng ký</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($enrollments as $enrollment)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <a href="{{ route('students.show', $enrollment->student) }}">
                                                {{ $enrollment->student->name }}
                                            </a>
                                        </td>
                                        <td>{{ $enrollment->student->email }}</td>
                                        <td>{{ $enrollment->created_at->format('d/m/Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="text-center mt-3">
                        {{ $enrollments->links('pagination::bootstrap-5') }}
                    </div>
                @else
                    <p class="text-muted text-center">📭 Chưa có sinh viên đăng ký</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
