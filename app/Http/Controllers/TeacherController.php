<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::orderBy('id')->get();

        return view($this->isAdmin() ? 'admin.teachers.index' : 'teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('admin.teachers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $data['photo'] = $this->storeUpload($request, 'photo');

        Teacher::create($data);

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Teacher berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $Teacher = Teacher::findOrFail($id);

        return view('teachers.show', compact('Teacher'));
    }

    public function edit(string $id)
    {
        $Teacher = Teacher::findOrFail($id);

        return view('admin.teachers.edit', compact('Teacher'));
    }

    public function update(Request $request, string $id)
    {
        $Teacher = Teacher::findOrFail($id);
        $data = $request->validate($this->rules());

        if ($new = $this->storeUpload($request, 'photo')) {
            $this->deleteUpload($Teacher->photo);
            $data['photo'] = $new;
        }

        $Teacher->update($data);

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Teacher berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $Teacher = Teacher::findOrFail($id);
        $this->deleteUpload($Teacher->photo);
        $Teacher->delete();

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Teacher berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:2048'],
        ];
    }
}
