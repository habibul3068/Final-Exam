<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('admin.service.index', compact('services'));
    }

    public function add()
    {
        return view('admin.service.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'short_description' => 'required',
            'long_description' => 'required',
            'price' => 'required|numeric',
        ]);

        $service = new Service();
        $service->title = $request->title;
        $service->short_description = $request->short_description;
        $service->long_description = $request->long_description;
        $service->price = $request->price;
        $service->status = $request->status ?? 1;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('upload/service'), $imageName);
            $service->image = 'upload/service/' . $imageName;
        }

        $service->save();

        return redirect()->route('service.index')->with('success', 'Service created successfully.');
    }

    public function edit($id)
    {
        $service = Service::findOrFail($id);
        return view('admin.service.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'short_description' => 'required',
            'long_description' => 'required',
            'price' => 'required|numeric',
        ]);

        $service = Service::findOrFail($id);
        $service->title = $request->title;
        $service->short_description = $request->short_description;
        $service->long_description = $request->long_description;
        $service->price = $request->price;
        $service->status = $request->status;

        if ($request->hasFile('image')) {
            if (File::exists(public_path($service->image))) {
                File::delete(public_path($service->image));
            }
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('upload/service'), $imageName);
            $service->image = 'upload/service/' . $imageName;
        }

        $service->save();

        return redirect()->route('service.index')->with('success', 'Service updated successfully.');
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        if (File::exists(public_path($service->image))) {
            File::delete(public_path($service->image));
        }
        $service->delete();

        return redirect()->route('service.index')->with('error', 'Service deleted successfully.');
    }
}
