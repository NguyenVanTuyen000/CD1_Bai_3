<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $sort = $request->input('sort', 'name');
        $order = $request->input('order', 'asc');

        $query = Student::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
        }

        if (in_array($sort, ['name', 'email', 'created_at'])) {
            $query->orderBy($sort, $order);
        } else {
            $query->orderBy('name', 'asc');
        }

        $students = $query->paginate(10);

        return view('students.index', compact('students', 'search', 'sort', 'order'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
        ], [
            'name.required' => 'Tên sinh viên không được để trống',
            'name.string' => 'Tên sinh viên phải là chuỗi',
            'name.max' => 'Tên sinh viên không được vượt quá 255 ký tự',
            'email.required' => 'Email không được để trống',
            'email.email' => 'Email không hợp lệ',
            'email.unique' => 'Email này đã được đăng ký',
        ]);

        Student::create($validated);
        return redirect()->route('students.index')->with('success', '✓ Thêm sinh viên thành công!');
    }

    public function show(Student $student)
    {
        $enrollments = $student->enrollments()->with('course')->paginate(10);
        $totalCredits = $student->getTotalCredits();

        return view('students.show', compact('student', 'enrollments', 'totalCredits'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
        ], [
            'name.required' => 'Tên sinh viên không được để trống',
            'email.required' => 'Email không được để trống',
            'email.email' => 'Email không hợp lệ',
            'email.unique' => 'Email này đã được đăng ký',
        ]);

        $student->update($validated);
        return redirect()->route('students.index')->with('success', '✓ Cập nhật sinh viên thành công!');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', '✓ Xóa sinh viên thành công!');
    }
}

