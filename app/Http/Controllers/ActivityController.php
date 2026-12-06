<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::latest('activity_date')->paginate(10);

        return view($this->isAdmin() ? 'admin.activities.index' : 'activities.index', compact('activities'));
    }

    public function create()
    {
        return view('admin.activities.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $data['image'] = $this->storeUpload($request, 'image');

        Activity::create($data);

        return redirect()->route('admin.activities.index')
            ->with('success', 'Activity berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $Activity = Activity::findOrFail($id);

        return view('activities.show', compact('Activity'));
    }

    public function edit(string $id)
    {
        $Activity = Activity::findOrFail($id);

        return view('admin.activities.edit', compact('Activity'));
    }

    public function update(Request $request, string $id)
    {
        $Activity = Activity::findOrFail($id);
        $data = $request->validate($this->rules());

        if ($new = $this->storeUpload($request, 'image')) {
            $this->deleteUpload($Activity->image);
            $data['image'] = $new;
        }

        $Activity->update($data);

        return redirect()->route('admin.activities.index')
            ->with('success', 'Activity berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $Activity = Activity::findOrFail($id);
        $this->deleteUpload($Activity->image);
        $Activity->delete();

        return redirect()->route('admin.activities.index')
            ->with('success', 'Activity berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'activity_date' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:2048'],
        ];
    }
}
