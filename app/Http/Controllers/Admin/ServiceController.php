<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('backend.service.service', compact('services'));
    }

    public function create()
    {
        return view('backend.service.createService');
    }

    // Upload Image by AjAx
    public function ServiceImageUpload(Request $request)
    {
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $extension = $file->getClientOriginalExtension();

            $newName = 'blog_' . time() . '_' . uniqid() . '.' . $extension;
            $destinationPath = public_path('front/assets/images/blogs');
            $file->move($destinationPath, $newName);

            $url = asset('front/assets/images/blogs/' . $newName);
            return response()->json($url);
        }

        return response()->json(['error' => 'No file uploaded'], 400);
    }
    public function store(Request $request)
    {
        $request->validate([
            'banner_heading' => 'required|string',
            'heading' => 'required|string',
            'icon_image' => 'required|image|mimes:jpeg,png,jpg,gif,webp',
            'content' => 'required|string',
            'link' => 'nullable|url',
            'link_text' => 'nullable|string',
        ]);

        $service = new Service();

        if ($request->hasFile('icon_image')) {
            $icon = $request->file('icon_image');
            $name = uniqid() . '_icon.' . $icon->getClientOriginalExtension();
            $icon->move(public_path('front/assets/images/services'), $name);
            $service->icon = $name;
        }

        $service->banner_heading = $request->banner_heading;
        $service->heading = $request->heading;

        $slug = Str::slug($request->heading);
        $originalSlug = $slug;
        $count = 1;
        while (Service::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }
        $service->slug = $slug;

        $service->description = $request->content;
        $service->link = $request->link;
        $service->link_text = $request->link_text;
        $service->save();

        ToastMagic::success('Service added successfully.');
        return redirect()->route('admin.manage.services');
    }

    public function edit($id)
    {
        $service = Service::find($id);
        return view('backend.service.editService', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'banner_heading' => 'required|string',
            'heading' => 'required|string',
            'icon_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp',
            'content' => 'required|string',
            'link' => 'nullable|url',
            'link_text' => 'nullable|string',
        ]);

        $service = Service::findOrFail($id);

        if ($request->hasFile('icon_image')) {
            $icon = $request->file('icon_image');
            $name = uniqid() . '_icon.' . $icon->getClientOriginalExtension();
            $icon->move(public_path('front/assets/images/services'), $name);

            // Optionally remove the old icon image
            if ($service->icon && file_exists(public_path('front/assets/images/services/' . $service->icon))) {
                unlink(public_path('front/assets/images/services/' . $service->icon));
            }

            $service->icon = $name;
        }

        $service->banner_heading = $request->banner_heading;
        $service->heading = $request->heading;

        // Generate unique slug (excluding current record)
        $baseSlug = Str::slug($request->heading);
        $slug = $baseSlug;
        $count = 1;
        while (Service::where('slug', $slug)->where('id', '!=', $service->id)->exists()) {
            $slug = $baseSlug . '-' . $count++;
        }
        $service->slug = $slug;

        $service->description = $request->content;
        $service->link = $request->link;
        $service->link_text = $request->link_text;

        $service->save();

        ToastMagic::success('Service updated successfully.');
        return redirect()->route('admin.manage.services');
    }

    public function destroy($id)
    {
        $service = Service::find($id);
        $service->delete();
        ToastMagic::success('Service deleted successfully.');
        return redirect()->route('admin.manage.services');
    }
}
