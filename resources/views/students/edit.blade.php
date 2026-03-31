@extends('layout')
@section('title', 'Sửa Sinh viên')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">✏️ Sửa Sinh viên</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('students.update', $student) }}">
                    @csrf @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-bold">Tên sinh viên</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                            value="{{ old('name', $student->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                            value="{{ old('email', $student->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">💾 Cập nhật</button>
                        <a href="{{ route('students.index') }}" class="btn btn-secondary">❌ Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
