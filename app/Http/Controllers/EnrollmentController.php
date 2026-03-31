<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $sort = $request->input('sort', 'created_at');
        $order = $request->input('order', 'desc');

        $query = Enrollment::with(['student', 'course']);

        if ($search) {
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if (in_array($sort, ['student_id', 'course_id', 'created_at'])) {
            $query->orderBy($sort, $order);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $enrollments = $query->paginate(10);

        return view('enrollments.index', compact('enrollments', 'search', 'sort', 'order'));
    }

    public function create()
    {
        $students = Student::orderBy('name')->get();
        $courses = Course::orderBy('name')->get();

        return view('enrollments.create', compact('students', 'courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
        ], [
            'student_id.required' => 'Vui lòng chọn sinh viên',
            'student_id.exists' => 'Sinh viên không tồn tại',
            'course_id.required' => 'Vui lòng chọn môn học',
            'course_id.exists' => 'Môn học không tồn tại',
        ]);

        $student = Student::findOrFail($validated['student_id']);
        $course = Course::findOrFail($validated['course_id']);

        // Check if already enrolled
        if ($student->isEnrolled($course)) {
            return redirect()->back()->with('error', '❌ Sinh viên này đã đăng ký môn học này rồi!');
        }

        // Check credit limit
        if (!$student->canEnroll($course)) {
            $remaining = 18 - $student->getTotalCredits();
            return redirect()->back()->with('error', "❌ Vượt quá giới hạn tín chỉ! Còn lại: {$remaining} tín chỉ");
        }

        Enrollment::create($validated);
        return redirect()->route('enrollments.index')->with('success', '✓ Đăng ký môn học thành công!');
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();
        return redirect()->route('enrollments.index')->with('success', '✓ Hủy đăng ký thành công!');
    }
}
