<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use Illuminate\Http\Request;
use Devrabiul\ToastMagic\Facades\ToastMagic;

class AboutUsController extends Controller
{
    public function index()
    {
        $about = AboutUs::where('section', 'About Us')->first();
        // dd($about);
        return view('backend.aboutUs.index', compact('about'));
    }

    public function updateAboutUs(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'more_description' => 'nullable|string',
            // 'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $sectionKey = 'About Us';

        // Find by section name
        $about = AboutUs::where('section', $sectionKey)->first();

        if (!$about) {
            $about = new AboutUs();
            $about->section = $sectionKey;
        }

        // Handle Image
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_about_us.' . $file->getClientOriginalExtension();
            $destination = public_path('front/assets/images/');

            if (!empty($about->image) && file_exists($destination . $about->image)) {
                unlink($destination . $about->image);
            }

            $file->move($destination, $fileName);
            $about->image = $fileName;
        }

        $about->title = $validated['title'];
        $about->content = $validated['description'];
        $about->more_content  = $request->input('more_description');
        $about->save();

        ToastMagic::success('About Us details updated successfully!');
        return redirect()->route('admin.manage.about-us');
    }

    // ############ Meet Our Team ############
    public function meetOurTeam()
    {
        $members = AboutUs::where('section', 'Meet Our Team Members')->get();
        // dd($members);
        return view('backend.aboutUs.meetOurTeam', compact('members'));
    }

    public function meetOurTeamCreate()
    {
        return view('backend.aboutUs.meetOurTeamCreate');
    }

    public function meetOurTeamStore(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'more_description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp',
        ]);

        $about = new AboutUs();

        // Handle Image Upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_about_us.' . $file->getClientOriginalExtension();
            $destination = public_path('front/assets/images/');
            // Move new file
            $file->move($destination, $fileName);
            $about->image = $fileName;
        }

        // Assign validated and raw fields
        $about->section = 'Meet Our Team Members';
        $about->title = $validated['title'];
        $about->content = $validated['description'];
        $about->more_content  = $request->input('more_description'); // nullable
        $about->save();

        ToastMagic::success('New member added successfully!');
        return redirect()->route('admin.manage.meet-our-team');
    }

    public function meetOurTeamEdit($id)
    {
        $about = AboutUs::find($id);
        // dd($about);
        return view('backend.aboutUs.meetOurTeamEdit', compact('about'));
    }

    public function meetOurTeamUpdate(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'more_description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp',
        ]);

        $about = AboutUs::find($id);

        // Handle Image Upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_about_us.' . $file->getClientOriginalExtension();
            $destination = public_path('front/assets/images/');
            // Delete old image if it exists
            if (!empty($about->image) && file_exists($destination . $about->image)) {
                unlink($destination . $about->image);
            }
            // Move new file
            $file->move($destination, $fileName);
            $about->image = $fileName;
        }

        // Assign validated and raw fields
        $about->title = $validated['title'];
        $about->content = $validated['description'];
        $about->save();

        ToastMagic::success('Member details updated successfully!');
        return redirect()->route('admin.manage.meet-our-team');
    }

    public function meetOurTeamDelete($id)
    {
        $about = AboutUs::find($id);
        $destination = public_path('front/assets/images/');
        // Delete old image if it exists
        if (!empty($about->image) && file_exists($destination . $about->image)) {
            unlink($destination . $about->image);
        }
        $about->delete();
        ToastMagic::success('Member deleted successfully!');
        return redirect()->route('admin.manage.meet-our-team');
    }


    // ############ Who We Are ############
    public function whoWeAre()
    {
        $whoWeAre = AboutUs::where('section', 'Who are we?')->first();
        return view('backend.aboutUs.whoWeAre', compact('whoWeAre'));
    }

    public function whoWeAreUpdate(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'more_description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp',
        ]);

        $sectionKey = 'Who are we?';

        // Find by section name
        $about = AboutUs::where('section', $sectionKey)->first();

        if (!$about) {
            $about = new AboutUs();
            $about->section = $sectionKey;
        }

        // Handle Image
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_who_we_are.' . $file->getClientOriginalExtension();
            $destination = public_path('front/assets/images/');

            if (!empty($about->image) && file_exists($destination . $about->image)) {
                unlink($destination . $about->image);
            }

            $file->move($destination, $fileName);
            $about->image = $fileName;
        }

        $about->title = $validated['title'];
        $about->content = $validated['description'];
        $about->more_content  = $request->input('more_description');
        $about->save();

        ToastMagic::success('Who we are updated successfully!');
        return redirect()->route('admin.manage.who-we-are');
    }


    // ############ Pain Points ############
    public function painPoints()
    {
        $description = AboutUs::where('section', 'Pain Points We Solve')->where('more_content', '!=', null)->first();
        $painPoints = AboutUs::where('section', 'Pain Points We Solve')->where('more_content', null)->get();
        return view('backend.aboutUs.painPoints', compact('description', 'painPoints'));
    }

    public function painPointsUpdateDesc(Request $request)
    {
        // Validate
        $validated = $request->validate([
            'type' => 'required|string|in:pain_points_desc',
            'more_description' => 'required|string',
        ], [
            'more_description.required' => 'description is required.',
            'type.in' => 'Invalid request type.',
        ]);

        $sectionKey = 'Pain Points We Solve';

        // Find or create section by section name
        $about = AboutUs::where('section', $sectionKey)->first();

        if (!$about) {
            $about = new AboutUs();
            $about->section = $sectionKey;
        }

        $about->more_content = $validated['more_description'];
        $about->save();

        ToastMagic::success('Description updated successfully!');
        return redirect()->route('admin.manage.pain-points');
    }

    public function painPointsCreate()
    {
        return view('backend.aboutUs.painPointsCreate');
    }

    public function painPointsStore(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $about = new AboutUs();
        $about->section = 'Pain Points We Solve';
        $about->title = $validated['title'];
        $about->content = $validated['description'];
        $about->save();

        ToastMagic::success('Pain Point created successfully!');
        return redirect()->route('admin.manage.pain-points');
    }

    public function painPointsEdit($id)
    {
        $about = AboutUs::findOrFail($id);
        return view('backend.aboutUs.painPointsEdit', compact('about'));
    }

    public function painPointsUpdate(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $about = AboutUs::findOrFail($id);
        $about->title = $validated['title'];
        $about->content = $validated['description'];
        $about->save();

        ToastMagic::success('Pain Point updated successfully!');
        return redirect()->route('admin.manage.pain-points');
    }

    public function painPointsDelete($id)
    {
        $about = AboutUs::findOrFail($id);
        $about->delete();
        ToastMagic::success('Pain Point deleted successfully!');
        return redirect()->route('admin.manage.pain-points');
    }

    // ############ Why We Are ############
    public function whyWeAre()
    {
        $image = AboutUs::where('section', 'Why are we?')->where('image', '!=', null)->first();
        $whyWeAre = AboutUs::where('section', 'Why are we?')->where('image', null)->get();
        return view('backend.aboutUs.whyWeAre', compact('image', 'whyWeAre'));
    }

    public function whyWeAreUpdateImage(Request $request, $id = null)
    {
        // Check type to ensure this is the right request
        if ($request->input('type') !== 'why_we_are_image') {
            abort(400, 'Invalid request type.');
        }

        $validated = $request->validate([
            'type' => 'required|string|in:why_we_are_image',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp',
        ],[
            'type.in' => 'Invalid request type.',
        ]);
        $sectionKey = 'Why are we?';

        // Find or create section by section name
        $about = AboutUs::where('section', $sectionKey)->first();

        if (!$about) {
            $about = new AboutUs();
            $about->section = $sectionKey;
        }

        // Handle Image
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_why_we_are.' . $file->getClientOriginalExtension();
            $destination = public_path('front/assets/images/');
            $file->move($destination, $fileName);
            $about->image = $fileName;
        }

        $about->save();

        ToastMagic::success('Image updated successfully!');
        return redirect()->route('admin.manage.why-we-are');
    }

    public function whyWeAreCreate()
    {
        return view('backend.aboutUs.whyWeAreCreate');
    }

    public function whyWeAreStore(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
        ]);

        $about = new AboutUs();
        $about->section = 'Why are we?';
        $about->title = $validated['title'];
        $about->content = $validated['description'];
        $about->save();

        ToastMagic::success('Why We Are created successfully!');
        return redirect()->route('admin.manage.why-we-are');
    }

    public function whyWeAreEdit($id)
    {
        $about = AboutUs::findOrFail($id);
        return view('backend.aboutUs.whyWeAreEdit', compact('about'));
    }

    public function whyWeAreUpdate(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
        ]);

        $about = AboutUs::findOrFail($id);
        $about->title = $validated['title'];
        $about->content = $validated['description'];
        $about->save();

        ToastMagic::success('Why We Are updated successfully!');
        return redirect()->route('admin.manage.why-we-are');
    }

    public function whyWeAreDelete($id)
    {
        $about = AboutUs::findOrFail($id);
        $about->delete();
        ToastMagic::success('Why We Are deleted successfully!');
        return redirect()->route('admin.manage.why-we-are');
    }

}
