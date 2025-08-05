<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KnowledgeHub;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KnowledgeHubController extends Controller
{
    public function index()
    {
        $infos = KnowledgeHub::all();
        return view('backend.knowledgeHub.service',compact('infos'));
    }

    public function create()
    {
        return view('backend.knowledgeHub.createService');
    }

    public function store(Request $request)
    {
        $request->validate([
            'banner_heading' => 'required|string',
            'heading' => 'required|string',
            'content' => 'required|string',
        ]);


        $info = new KnowledgeHub();

        // if ($request->hasFile('icon_image')) {
        //     $icon = $request->file('icon_image');
        //     $name = time() . '_icon' . '.' . $icon->getClientOriginalExtension();
        //     $icon->move(public_path('front/assets/images/services'), $name);
        //     $info->icon = $name;
        // }

        $info->banner_heading = $request->banner_heading;
        $info->heading = $request->heading;
        $info->slug = Str::slug($request->heading);
        $info->description = $request->content;
        $info->save();

        ToastMagic::success('Content added successfully.');
        return redirect()->route('admin.manage.knowledge-hub');
    }

    public function edit($id)
    {
        $info = KnowledgeHub::find($id);
        return view('backend.knowledgeHub.editService',compact('info'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'banner_heading' => 'required|string',
            'heading' => 'required|string',
            'content' => 'required|string',
        ]);

        $info = KnowledgeHub::find($id);
        // if ($request->hasFile('icon_image')) {
        //     $icon = $request->file('icon_image');
        //     $name = time() . '_icon' . '.' . $icon->getClientOriginalExtension();
        //     $icon->move(public_path('front/assets/images/services'), $name);
        //     $info->icon = $name;
        // }

        $info->banner_heading = $request->banner_heading;
        $info->heading = $request->heading;
        $info->slug = Str::slug($request->heading);
        $info->description = $request->content;
        $info->save();

        ToastMagic::success('Content updated successfully.');
        return redirect()->route('admin.manage.knowledge-hub');
    }

    public function destroy($id)
    {
        $info = KnowledgeHub::find($id);
        $info->delete();
        ToastMagic::success('Content deleted successfully.');
        return redirect()->route('admin.manage.knowledge-hub');
    }
}
