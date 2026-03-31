@extends('layout')
@section('title', 'Sửa Môn học')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">✏️ Sửa Môn học</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('courses.update', $course) }}">
                    @csrf @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-bold">Tên môn học</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                            value="{{ old('name', $course->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Số tín chỉ</label>
                        <input type="number" name="credits" class="form-control @error('credits') is-invalid @enderror" 
                            value="{{ old('credits', $course->credits) }}" min="1" max="12" required>
                        @error('credits')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Mô tả (tùy chọn)</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                            rows="3">{{ old('description', $course->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">💾 Cập nhật</button>
                        <a href="{{ route('courses.index') }}" class="btn btn-secondary">❌ Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
