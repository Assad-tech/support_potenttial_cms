<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Mail\ContactUsMessageReceived;
use App\Mail\CustomerComplaintMessageReceived;
use App\Models\AboutUs;
use App\Models\Banner;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Category;
use App\Models\ContactUs;
use App\Models\CustomerComplaint;
use App\Models\FAQ;
use App\Models\Home;
use App\Models\KnowledgeHub;
use App\Models\LandingPage;
use App\Models\Media;
use App\Models\PrivacyAndTerm;
use App\Models\Product;
use App\Models\Reimbursement;
use App\Models\Service;
use App\Models\SiteContent;
use App\Models\Testimonial;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class HomeController extends Controller
{
    // landing page
    public function index()
    {
        // $heading = LandingPage::where('type', 'heading')->first();
        // $desc = LandingPage::where('type', 'page_description')->first();
        // $sideHeading1 = LandingPage::where('type', 'side_heading_1')->first();
        // $sideHeading2 = LandingPage::where('type', 'side_heading_2')->first();
        // $sideHeading3 = LandingPage::where('type', 'side_heading_3')->first();
        // return view('frontend.index', compact('heading', 'desc', 'sideHeading1', 'sideHeading2', 'sideHeading3'));

        $homeBanner = Home::where('section', 'home_banner')->first();
        $timeToCall = Home::where('section', 'time_to_call')->first();
        $humanError = Home::where('section', 'human_error')->first();
        $testimonials = Testimonial::get();
        return view('frontend.home', compact('homeBanner', 'timeToCall', 'humanError', 'testimonials'));
    }

    // Home Page
    public function home()
    {
        $homeBanner = Home::where('section', 'home_banner')->first();
        $timeToCall = Home::where('section', 'time_to_call')->first();
        $humanError = Home::where('section', 'human_error')->first();
        $testimonials = Testimonial::get();
        $testHeading = SiteContent::where('type', 'testimonial_heading')->first();
        $testDesc = SiteContent::where('type', 'testimonial_description')->first();

        $services = Service::get();
        $serviceHeading = SiteContent::where('type', 'service_heading')->first();
        $serviceDesc = SiteContent::where('type', 'service_description')->first();

        $painPointsDesc = AboutUs::where('section', 'Pain Points We Solve')->where('more_content', '!=', null)->first();
        $painPoints = AboutUs::where('section', 'Pain Points We Solve')->where('more_content', null)->get();

        return view('frontend.home', compact('homeBanner', 'timeToCall', 'humanError', 'testimonials', 'services', 'testHeading', 'testDesc', 'serviceHeading', 'serviceDesc', 'painPointsDesc', 'painPoints'));
    }

    // About 
    public function about()
    {
        $about = AboutUs::where('section', 'About Us')->first();
        $meetOurTeam = AboutUs::where('section', 'Meet Our Team Members')->get();
        $whoWeAre = AboutUs::where('section', 'Who are we?')->first();
        $painPointsDesc = AboutUs::where('section', 'Pain Points We Solve')->where('more_content', '!=', null)->first();
        $painPoints = AboutUs::where('section', 'Pain Points We Solve')->where('more_content', null)->get();
        $whyWeAreImage = AboutUs::where('section', 'Why are we?')->where('image', '!=', null)->first();
        $whyWeAre = AboutUs::where('section', 'Why are we?')->where('image', null)->get();

        return view('frontend.about_us', compact('about', 'meetOurTeam', 'whoWeAre', 'whyWeAreImage', 'whyWeAre', 'painPointsDesc', 'painPoints'));
    }

    // Blogs
    public function blogs()
    {
        $blogs = Blog::with('category')->latest()->get();
        return view('frontend.blogs', compact('blogs'));
    }

    // view BLog
    public function blogDetails($slug)
    {
        $blog = Blog::with('category')->where('slug', $slug)->first();
        $relatedBlogs = Blog::with('category')
            ->where('blog_category_id', $blog->blog_category_id)
            ->where('id', '!=', $blog->id) // exclude the current blog
            ->latest()
            ->limit(3)
            ->get();
        return view('frontend.blog_details', compact('blog', 'relatedBlogs'));
    }

    // View Blogs Categories
    public function blogCategories($slug)
    {
        $category = BlogCategory::where('slug', $slug)->first();
        $blogs = Blog::with('category')->where('blog_category_id', $category->id)->latest()->get();
        return view('frontend.categoryWiseBlogs', compact('blogs', 'category'));
    }

    // Media
    public function media()
    {
        $media_banner = Media::where('section', 'media_banner')->first();
        $videos = Media::where('section', 'media_videos')->get();
        $faqs = Media::where('section', 'media_faqs')->get();
        $covid = Media::where('section', 'covid_section')->first();
        return view('frontend.media', compact('media_banner', 'videos', 'faqs', 'covid'));
    }

    // Services
    public function services()
    {
        $services = Service::get();
        return view('frontend.services', compact('services'));
    }

    // Service Details
    public function serviceDetails($slug)
    {
        $service = Service::where('slug', $slug)->first();
        return view('frontend.serviceView', compact('service'));
    }

    // Knowledge Hub
    public function knowledgeHub($slug)
    {
        $info = KnowledgeHub::where('slug', $slug)->first();
        return view('frontend.knowledgeHubView', compact('info'));
    }

    // Contact
    public function contact()
    {
        // $banner = Banner::where('page', 'about_us')->first();
        return view('frontend.contact');
    }

    // Store Contact US Message and Email
    public function storeContactUs(Request $request)
    {
        $data =  $request->validate([
            'customer_name' => 'required|string',
            'email' => 'required|email',
            'phone_number' => 'nullable|numeric',
            'message' => 'required|string',
        ]);

        $contact = new ContactUs();
        $contact->name = $request->customer_name;
        $contact->email = $request->email;
        $contact->phone = $request->phone_number;
        $contact->message = $request->message;
        $contact->status = 1;
        $contact->save();

        Mail::to('erricmartin3@gmail.com')->send(new ContactUsMessageReceived($data));
        ToastMagic::success('Message sent successfully.');
        return redirect()->route('contact');
    }

    // Privacy Policy
    public function privacyPolicy()
    {
        $privacy = PrivacyAndTerm::where('type', 'privacy_policy')->first();
        return view('frontend.privacy', compact('privacy'));
    }

    // Terms & Conditions
    public function termsAndConditions()
    {
        $terms = PrivacyAndTerm::where('type', 'terms_and_conditions')->first();
        return view('frontend.terms_conditions', compact('terms'));
    }


    // calendly
    public function calendly()
    {
        return view('frontend.calendly');
    }

    // score app
    public function scoreApp()
    {
        return view('frontend.scoreApp');
    }
}
