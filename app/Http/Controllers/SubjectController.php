<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;

class SubjectController extends Controller
{
    public function index()
    {
        $activePage = 'subject'; // Khớp với tên active trong sidebar
        $monHocs = Subject::paginate(10);
        return view('pages.laravel-examples.subject', compact('activePage', 'monHocs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ten_mon' => 'required|string|max:255',
            'ma_mon' => 'required|string|max:50|unique:subjects,code',
            'mo_ta' => 'nullable|string',
        ]);

        Subject::create([
            'name' => $validated['ten_mon'],
            'code' => $validated['ma_mon'],
            'description' => $validated['mo_ta'] ?? null,
        ]);

        return redirect()->route('subject')->with('success', 'Môn học đã được thêm thành công');
    }

    public function update(Request $request, Subject $monHoc)
    {
        $validated = $request->validate([
            'ten_mon' => 'required|string|max:255',
            'ma_mon' => 'required|string|max:50|unique:subjects,code,' . $monHoc->id,
            'mo_ta' => 'nullable|string',
        ]);

        $monHoc->update([
            'name' => $validated['ten_mon'],
            'code' => $validated['ma_mon'],
            'description' => $validated['mo_ta'] ?? null,
        ]);

        return redirect()->route('subject')->with('success', 'Môn học đã được cập nhật thành công');
    }

    public function destroy(Subject $monHoc)
    {
        $monHoc->delete();
        return redirect()->route('subject')->with('success', 'Môn học đã được xóa thành công');
    }
}
