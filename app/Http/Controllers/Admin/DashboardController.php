<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\ContactUs;
use App\Models\FAQ;
use App\Models\Home;
use Illuminate\Http\Request;
use App\Models\LandingPage;
use App\Models\Media;
use App\Models\Service;
use App\Models\Testimonial;
use Devrabiul\ToastMagic\Facades\ToastMagic;

class DashboardController extends Controller
{
    public function index()
    {
        $messages = ContactUs::count();
        $services = Service::count();
        $blogs = Blog::count();
        $faqs = Media::where('section', 'media_faqs')->count();
        // dd($faqs);
        return view('backend.home.index',compact('messages','services','blogs','faqs'));
    }

    public function viewHome()
    {
        $content = Home::where('section', 'home_banner')->first();
        // dd($content);
        return view('backend.home.home', compact('content'));
    }

    public function updateHome(Request $request, $id = null)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'more_description' => 'nullable|string',
            'link' => 'required|url',
            'link_text' => 'required|string',
        ]);

        $sectionKey = 'home_banner';

        // Find by section name
        $about = Home::where('section', $sectionKey)->first();

        if (!$about) {
            $about = new Home();
            $about->section = $sectionKey;
        }

        $about->title = $validated['title'];
        $about->content = $validated['description'];
        $about->more_content  = $request->input('more_description');
        $about->link = $validated['link'] ?? '';
        $about->link_text = $validated['link_text'] ?? '';
        $about->save();

        ToastMagic::success('Home page updated successfully.');
        return redirect()->route('admin.home');
    }

    // Time to call view
    function viewTimeToCall()
    {

        $content = Home::where('section', 'time_to_call')->first();
        return view('backend.home.homeTimeToCall', compact('content'));
    }
    function updateTimeToCall(Request $request, $id = null)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'side_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
        ]);

        $sectionKey = 'time_to_call';

        // Find by section name
        $timeToCall = Home::where('section', $sectionKey)->first();

        if (!$timeToCall) {
            $timeToCall = new Home();
            $timeToCall->section = $sectionKey;
        }

        if ($request->hasFile('side_image')) {
            $file = $request->file('side_image');
            $fileName = time() . '_home_side_image.' . $file->getClientOriginalExtension();
            $destination = public_path('front/assets/images/');

            if (!empty($timeToCall->image) && file_exists($destination . $timeToCall->image)) {
                unlink($destination . $timeToCall->image);
            }

            $file->move($destination, $fileName);
            $timeToCall->image = $fileName;
        }

        $timeToCall->title = $validated['title'];
        $timeToCall->content = $validated['description'];
        $timeToCall->save();

        ToastMagic::success('Home page updated successfully.');
        return redirect()->route('admin.time-to-call');
    }

    // Human Error View
    function viewHumanError()
    {
        $content = Home::where('section', 'human_error')->first();
        return view('backend.home.homeHumanError', compact('content'));
    }

    function updateHumanError(Request $request, $id = null)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'link' => 'required|url',
            'link_text' => 'required|string',
        ]);

        $sectionKey = 'human_error';

        // Find by section name
        $humanError = Home::where('section', $sectionKey)->first();

        if (!$humanError) {
            $humanError = new Home();
            $humanError->section = $sectionKey;
        }

        $humanError->title = $validated['title'];
        $humanError->content = $validated['description'];
        $humanError->link = $validated['link'] ?? '';
        $humanError->link_text = $validated['link_text'] ?? '';
        $humanError->save();

        ToastMagic::success('Home page updated successfully.');
        return redirect()->route('admin.human-error');
    }

    public function viewLandingPage()
    {
        $heading = LandingPage::where('type', 'heading')->first();
        $desc = LandingPage::where('type', 'page_description')->first();
        $sideHeading1 = LandingPage::where('type', 'side_heading_1')->first();
        $sideHeading2 = LandingPage::where('type', 'side_heading_2')->first();
        $sideHeading3 = LandingPage::where('type', 'side_heading_3')->first();
        return view('backend.home.createHome', compact('heading', 'desc', 'sideHeading1', 'sideHeading2', 'sideHeading3'));
    }

    public function updateLandingPage(Request $request)
    {
        // dd($request->all());
        $data = $request->validate([
            'heading'          => ['required', 'string', 'max:255'],
            'page_description' => ['required', 'string'],
            'side_heading_1'   => ['nullable', 'string', 'max:255'],
            'side_heading_2'   => ['nullable', 'string', 'max:255'],
            'side_heading_3'   => ['nullable', 'string', 'max:255'],
        ]);
        foreach ($data as $field => $value) {
            LandingPage::updateOrCreate(
                ['type' => $field],
                [
                    'title' => ucfirst(str_replace('_', ' ', $field)),
                    'content' => $value ?? ''
                ]   // store empty string instead of null
            );
        }

        ToastMagic::success('Landing page updated successfully.');
        return redirect()->route('admin.landing-page');
    }


    // ############ Testimonial Section ############
    public function viewTestimonials()
    {

        $feedbacks = Testimonial::get();
        return view('backend.home.homeTestimonials', compact("feedbacks"));
    }

    public function createTestimonial()
    {
        return view('backend.home.createTestimonial');
    }

    public function storeTestimonial(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name' => 'required|string',
            'designation' => 'required|string',
            'feedback' => 'required|string',
        ]);

        $testimonial = new Testimonial();
        $testimonial->name = $request->name;
        $testimonial->designation = $request->designation;
        $testimonial->feedback = $request->feedback;
        $testimonial->save();

        ToastMagic::success('Testimonial added successfully.');
        return redirect()->route('admin.manage.testimonials');
    }

    public function editTestimonial($id)
    {
        $feedback = Testimonial::find($id);
        return view('backend.home.editTestimonial', compact('feedback'));
    }

    public function updateTestimonial(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
            'designation' => 'required|string',
            'feedback' => 'required|string',
        ]);

        $feedback = Testimonial::find($id);
        $feedback->name = $request->name;
        $feedback->designation = $request->designation;
        $feedback->feedback = $request->feedback;
        $feedback->save();

        ToastMagic::success('Testimonial updated successfully.');
        return redirect()->route('admin.manage.testimonials');
    }

    public function deleteTestimonial($id)
    {
        $feedback = Testimonial::find($id);
        $feedback->delete();
        ToastMagic::success('Testimonial deleted successfully.');
        return redirect()->route('admin.manage.testimonials');
    }

   
}
