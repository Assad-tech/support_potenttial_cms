<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function index()
    {
        $content = Media::where('section', 'media_banner')->first();
        return view('backend.media.media', compact('content'));
    }

    public function storeMedia(Request $request, $id = null)
    {
        // dd($request->all());
        $validated = $request->validate([
            'heading' => 'required|string',
            'description' => 'required|string',
            'side_content' => 'required|string',
            'link' => 'required|url',
            // 'link_text' => 'required|string',
        ]);

        $sectionKey = 'media_banner';

        // Find by section name
        $about = Media::where('section', $sectionKey)->first();

        if (!$about) {
            $about = new Media();
            $about->section = $sectionKey;
        }

        $about->heading = $validated['heading'];
        $about->content = $validated['description'];
        $about->side_content  = $request->input('side_content');
        $about->link = $validated['link'] ?? '';
        // $about->link_text = $validated['link_text'] ?? '';
        $about->save();

        ToastMagic::success('Media Content updated successfully.');
        return redirect()->route('admin.manage.media');
    }

    // ######### Videos ##########
    public function videoIndex()
    {
        $videos = Media::where('section', 'media_videos')->get();
        return view('backend.media.mediaVideos', compact('videos'));
    }

    public function create()
    {
        return view('backend.media.createVideo');
    }
    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'heading' => 'required|string',
            'description' => 'required|string',
            'link' => 'required|url',
        ]);

        $sectionKey = 'media_videos';

        $about = new Media();
        $about->section = $sectionKey;
        $about->heading = $validated['heading'];
        $about->content = $validated['description'];
        $about->link = $validated['link'] ?? '';
        $about->save();

        ToastMagic::success('Video added successfully.');
        return redirect()->route('admin.manage.media-videos');
    }

    public function edit($id)
    {
        $video = Media::findOrFail($id);
        return view('backend.media.editVideo', compact('video'));
    }
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'heading' => 'required|string',
            'description' => 'required|string',
            'link' => 'required|url',
        ]);

        $video = Media::findOrFail($id);
        $video->heading = $validated['heading'];
        $video->content = $validated['description'];
        $video->link = $validated['link'] ?? '';
        $video->save();

        ToastMagic::success('Video updated successfully.');
        return redirect()->route('admin.manage.media-videos');
    }

    public function destroy($id)
    {
        $video = Media::findOrFail($id);
        $video->delete();
        ToastMagic::success('Video deleted successfully.');
        return redirect()->route('admin.manage.media-videos');
    }


    // ######### FAQs ##########
    public function faqIndex()
    {
        $faqs = Media::where('section', 'media_faqs')->get();
        $covid = Media::where('section', 'covid_section')->first();
        return view('backend.media.faqs.index', compact('faqs','covid'));
    }

    public function faqCreate()
    {
        return view('backend.media.faqs.createFaqs');
    }

    public function faqStore(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
        ]);

        $newFAQ = new Media();

        $newFAQ->section = 'media_faqs';
        $newFAQ->heading = $request->question;
        $newFAQ->content = $request->answer;
        $newFAQ->save();

        // Success notification
        ToastMagic::success('FAQ created successfully!');
        return redirect()->route('admin.manage.media-faqs');
    }

    public function faqEdit($id)
    {
        $faq = Media::findOrFail($id);
        return view('backend.media.faqs.editFaqs', compact('faq'));
    }

    public function faqUpdate(Request $request, $id)
    {
        $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
        ]);

        $faq = Media::findOrFail($id);
        $faq->heading = $request->question;
        $faq->content = $request->answer;
        $faq->save();

        // Success notification
        ToastMagic::success('FAQ updated successfully!');
        return redirect()->route('admin.manage.media-faqs');
    }

    public function faqDelete($id)
    {
        $faq = Media::findOrFail($id);
        $faq->delete();
        ToastMagic::success('FAQ deleted successfully!');
        return redirect()->route('admin.manage.media-faqs');
    }

    // ######### Covid section ##########
    public function storeCovidMedia(Request $request, $id = null)
    {
        // dd($request->all());
        $validated = $request->validate([
            'heading' => 'required|string',
            'sub_heading' => 'required|string',
            'video_link' => 'required|url',
        ]);

        $sectionKey = 'covid_section';

        // Find by section name
        $section = Media::where('section', $sectionKey)->first();

        if (!$section) {
            $section = new Media();
            $section->section = $sectionKey;
        }

        $section->heading = $validated['heading'];
        $section->content = $validated['sub_heading'];
        $section->link = $validated['video_link'];
        $section->save();

        ToastMagic::success('Covid section updated successfully.');
        return redirect()->route('admin.manage.media');
    }

}
