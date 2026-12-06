<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::latest('id')->get();

        return view($this->isAdmin() ? 'admin.programs.index' : 'programs.index', compact('programs'));
    }

    public function create()
    {
        return view('admin.programs.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $data['image'] = $this->storeUpload($request, 'image');

        Program::create($data);

        return redirect()->route('admin.programs.index')
            ->with('success', 'Program berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $Program = Program::findOrFail($id);

        return view('programs.show', compact('Program'));
    }

    public function edit(string $id)
    {
        $Program = Program::findOrFail($id);

        return view('admin.programs.edit', compact('Program'));
    }

    public function update(Request $request, string $id)
    {
        $Program = Program::findOrFail($id);
        $data = $request->validate($this->rules());

        if ($new = $this->storeUpload($request, 'image')) {
            $this->deleteUpload($Program->image);
            $data['image'] = $new;
        }

        $Program->update($data);

        return redirect()->route('admin.programs.index')
            ->with('success', 'Program berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $Program = Program::findOrFail($id);
        $this->deleteUpload($Program->image);
        $Program->delete();

        return redirect()->route('admin.programs.index')
            ->with('success', 'Program berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20'],
            'description' => ['required', 'string'],
            'status' => ['required', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:2048'],
        ];
    }
}
