@extends('layout')
@section('title', 'Đăng ký Môn học')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">➕ Đăng ký Sinh viên Môn học</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('enrollments.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-bold">Chọn Sinh viên</label>
                        <select name="student_id" id="student_id" class="form-select @error('student_id') is-invalid @enderror" 
                            onchange="updateCredits()" required>
                            <option value="">-- Chọn sinh viên --</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" data-credits="{{ $student->getTotalCredits() }}"
                                    {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                    {{ $student->name }} ({{ $student->getTotalCredits() }}/18 tín)
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Chọn Môn học</label>
                        <select name="course_id" id="course_id" class="form-select @error('course_id') is-invalid @enderror" 
                            onchange="updateCredits()" required>
                            <option value="">-- Chọn môn học --</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" data-credits="{{ $course->credits }}"
                                    {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                    {{ $course->name }} ({{ $course->credits }} tín chỉ)
                                </option>
                            @endforeach
                        </select>
                        @error('course_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="alert alert-light border" id="credit-alert">
                        <small id="credit-text">Vui lòng chọn sinh viên và môn học</small>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">✓ Đăng ký</button>
                        <a href="{{ route('enrollments.index') }}" class="btn btn-secondary">❌ Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function updateCredits() {
    const studentSelect = document.getElementById('student_id');
    const courseSelect = document.getElementById('course_id');
    const creditText = document.getElementById('credit-text');
    const creditAlert = document.getElementById('credit-alert');
    
    if (!studentSelect.value || !courseSelect.value) {
        creditText.textContent = 'Vui lòng chọn sinh viên và môn học';
        creditAlert.className = 'alert alert-light border';
        return;
    }
    
    const studentOption = studentSelect.options[studentSelect.selectedIndex];
    const courseOption = courseSelect.options[courseSelect.selectedIndex];
    
    const currentCredits = parseInt(studentOption.dataset.credits) || 0;
    const courseCredits = parseInt(courseOption.dataset.credits) || 0;
    const totalCredits = currentCredits + courseCredits;
    const remaining = 18 - currentCredits;
    
    if (totalCredits > 18) {
        creditText.innerHTML = `⚠️ <strong>CẢNH BÁO:</strong> Tổng tín chỉ sẽ là ${totalCredits} - Vượt quá 18!`;
        creditAlert.className = 'alert alert-danger';
    } else if (totalCredits == 18) {
        creditText.innerHTML = `✓ <strong>ĐỦNG ĐẮP:</strong> Tổng tín chỉ sẽ là 18/18`;
        creditAlert.className = 'alert alert-warning';
    } else {
        creditText.innerHTML = `✓ <strong>HỢP LỆ:</strong> Tổng tín chỉ sẽ là ${totalCredits}/18 (Còn lại: ${18 - totalCredits})`;
        creditAlert.className = 'alert alert-success';
    }
}
</script>
@endsection
