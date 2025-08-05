<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\SiteContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use App\Services\SiteContentService;

class SiteContentController extends Controller
{
    protected $service;

    public function __construct(SiteContentService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $contents = SiteContent::all()->pluck('content', 'type');
        return view('backend.siteContent.index', compact('contents'));
    }

    // update site content
    public function updateContent(Request $request)
    {

        $request->validate([
            'content.logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp',
            'content.footer_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp',
            'content.email' => 'nullable|string',
            'content.address' => 'nullable|string',
            'content.phone' => 'nullable|string',
            'content.description' => 'nullable|string',
            'content.copyright' => 'nullable|string',
        ]);
        
        if (!$request->has('content')) {
            ToastMagic::warning('No content to update.');
            return redirect()->back();
        }
        $this->service->updateContent($request);

        ToastMagic::success('Content updated successfully!');
        return redirect()->back();

            // foreach ($request->content as $type => $value) {
            //     $isFile = in_array($type, ['logo', 'footer_logo']);
            //     $hasFile = $request->hasFile("content.$type");

            //     if ($isFile && !$hasFile) {
            //         continue;
            //     }

            //     $siteContent = SiteContent::firstOrNew(['type' => $type]);

            //     // Handle file upload
            //     if ($isFile && $hasFile) {
            //         if ($siteContent->content && File::exists(public_path($siteContent->content))) {
            //             File::delete(public_path($siteContent->content));
            //         }

            //         $file = $request->file("content.$type");
            //         $fileName = now()->format('YmdHis') . "_" . $file->getClientOriginalName();
            //         $file->move(public_path('front/assets/images/'), $fileName);
            //         $siteContent->content = $fileName;
            //     } else {
            //         // Regular string content
            //         $siteContent->content = $value ?? '';
            //     }
            //     $siteContent->save();
            // }
            // ToastMagic::success('Content updated successfully!');
            // return redirect()->back();
    }

    // public function updateContent(Request $request)
    // {
    //     $request->validate([
    //         'content.logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp',
    //         'content.footer_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp',
    //         'content.email' => 'nullable|string',
    //         'content.address' => 'nullable|string',
    //         'content.phone' => 'nullable|string',
    //         'content.description' => 'nullable|string',
    //         'content.copyright' => 'nullable|string',
    //     ]);

    //     if (!$request->has('content')) {
    //         ToastMagic::warning('No content to update.');
    //         return redirect()->back();
    //     }

    //     $this->service->updateContent($request);

    //     ToastMagic::success('Content updated successfully!');
    //     return redirect()->back();
    // }
    // _________ Banners _______
    public function banners()
    {
        $banners = Banner::all();
        return view('backend.siteContent.banners', compact('banners'));
    }
    public function create()
    {
        return view('backend.siteContent.createBanner');
    }
    public function store(Request $request)
    {

        $request->validate([
            'greeting' => 'nullable|string',
            'site_name' => 'nullable|string',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp',
            'banner_description' => 'nullable|string',
            // 'link_on_banner' => 'nullable|url',
            // 'link_text' => 'nullable|string',
        ]);

        // dd($request);
        $home = new Banner();

        if ($request->hasFile('banner_image')) {
            $file = $request->file('banner_image');
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('front/assets/images/banners'), $fileName);
            $home->banner = $fileName;
        }
        $home->page = 'coding_reimbursement';
        $home->greeting = $request->greeting;
        $home->site_name = $request->site_name;
        $home->banner_description = $request->banner_description;
        $home->banner_link = $request->link_on_banner;
        $home->link_text = $request->link_text;
        $home->save();
        ToastMagic::success('Banner created successfully!');

        return redirect()->route('admin.banners');
    }

    public function edit($id)
    {
        $content = Banner::find($id);
        // dd($home);
        return view('backend.siteContent.editBanner', compact('content'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'greeting' => 'nullable|string',
            'site_name' => 'nullable|string',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp',
            'banner_description' => 'nullable|string',
            // 'link_on_banner' => 'nullable|url',
            // 'link_text' => 'nullable|string',
        ]);

        $home = Banner::find($id);

        if ($request->hasFile('banner_image')) {
            if ($home->banner && file_exists(public_path('front/assets/images/banners/' . $home->banner))) {
                unlink(public_path('front/assets/images/banners/' . $home->banner));
            }
            $file = $request->file('banner_image');
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('front/assets/images/banners'), $fileName);
            $home->banner = $fileName;
        }

        $home->greeting = $request->greeting;
        $home->site_name = $request->site_name;
        $home->banner_description = $request->banner_description;
        $home->banner_link = $request->link_on_banner;
        $home->link_text = $request->link_text;
        $home->save();
        ToastMagic::success('Banner updated successfully!');

        return redirect()->route('admin.banners');
    }

    public function delete($id)
    {
        $home = Banner::find($id);
        $home->delete();
        // toastr()->success('Banner deleted successfully!');
        ToastMagic::success('Banner deleted successfully!');
        return redirect()->route('admin.banners');
    }
}
