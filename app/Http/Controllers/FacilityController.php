<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index()
    {
        $facilities = Facility::latest('id')->paginate(10);

        return view($this->isAdmin() ? 'admin.facilities.index' : 'facilities.index', compact('facilities'));
    }

    public function create()
    {
        return view('admin.facilities.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $data['image'] = $this->storeUpload($request, 'image');

        Facility::create($data);

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Facility berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $Facility = Facility::findOrFail($id);

        return view('facilities.show', compact('Facility'));
    }

    public function edit(string $id)
    {
        $Facility = Facility::findOrFail($id);

        return view('admin.facilities.edit', compact('Facility'));
    }

    public function update(Request $request, string $id)
    {
        $Facility = Facility::findOrFail($id);
        $data = $request->validate($this->rules());

        if ($new = $this->storeUpload($request, 'image')) {
            $this->deleteUpload($Facility->image);
            $data['image'] = $new;
        }

        $Facility->update($data);

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Facility berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $Facility = Facility::findOrFail($id);
        $this->deleteUpload($Facility->image);
        $Facility->delete();

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Facility berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:2048'],
        ];
    }
}
