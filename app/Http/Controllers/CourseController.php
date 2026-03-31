<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $sort = $request->input('sort', 'name');
        $order = $request->input('order', 'asc');

        $query = Course::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        if (in_array($sort, ['name', 'credits', 'created_at'])) {
            $query->orderBy($sort, $order);
        } else {
            $query->orderBy('name', 'asc');
        }

        $courses = $query->paginate(10);

        return view('courses.index', compact('courses', 'search', 'sort', 'order'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:courses,name',
            'credits' => 'required|integer|min:1|max:12',
            'description' => 'nullable|string|max:500',
        ], [
            'name.required' => 'Tên môn học không được để trống',
            'name.unique' => 'Tên môn học này đã tồn tại',
            'credits.required' => 'Số tín chỉ không được để trống',
            'credits.integer' => 'Số tín chỉ phải là số nguyên',
            'credits.min' => 'Số tín chỉ tối thiểu là 1',
            'credits.max' => 'Số tín chỉ tối đa là 12',
        ]);

        Course::create($validated);
        return redirect()->route('courses.index')->with('success', '✓ Thêm môn học thành công!');
    }

    public function show(Course $course)
    {
        $enrollments = $course->enrollments()->with('student')->paginate(10);

        return view('courses.show', compact('course', 'enrollments'));
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:courses,name,' . $course->id,
            'credits' => 'required|integer|min:1|max:12',
            'description' => 'nullable|string|max:500',
        ], [
            'name.required' => 'Tên môn học không được để trống',
            'name.unique' => 'Tên môn học này đã tồn tại',
            'credits.required' => 'Số tín chỉ không được để trống',
            'credits.integer' => 'Số tín chỉ phải là số nguyên',
            'credits.min' => 'Số tín chỉ tối thiểu là 1',
            'credits.max' => 'Số tín chỉ tối đa là 12',
        ]);

        $course->update($validated);
        return redirect()->route('courses.index')->with('success', '✓ Cập nhật môn học thành công!');
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('courses.index')->with('success', '✓ Xóa môn học thành công!');
    }
}
