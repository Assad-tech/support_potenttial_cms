<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PrivacyAndTerm;
use App\Services\PrivacyTermsService;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;

class PrivacyAndTermsController extends Controller
{
    protected $service;

    public function __construct(PrivacyTermsService $service)
    {
        $this->service = $service;
    }

    public function viewTerms()
    {
        // $content = PrivacyAndTerm::where('type', 'terms_and_conditions')->first();
        $content = $this->service->getContentByType('terms_and_conditions');

        return view('backend.privacyTerms.termsAndCondition', compact('content'));
    }


    // Privacy Policy
    public function viewPrivacy()
    {
        // $content = PrivacyAndTerm::where('type', 'privacy_policy')->first();
        $content = $this->service->getContentByType('privacy_policy');
        return view('backend.privacyTerms.privacyPolicy', compact('content'));
    }
    public function update(Request $request)
    {
        $message = $this->service->updateContent($request);
        ToastMagic::success($message);
        return redirect()->back();
        
        // // Validate the request
        // $validated = $request->validate([
        //     'type' => 'required|string|in:terms_and_conditions,privacy_policy',
        //     'heading' => 'required|string|max:255',
        //     'description' => 'required|string',
        // ]);

        // // Find or create the correct entry
        // $entry = PrivacyAndTerm::firstOrCreate(
        //     ['type' => $validated['type']],
        //     ['heading' => '', 'content' => '']
        // );

        // // Update with mapped values
        // $entry->heading = $validated['heading'];
        // $entry->content = $validated['description'];
        // $entry->save();
        // ToastMagic::success(ucwords(str_replace('_', ' ', $validated['type'])) . ' updated successfully!');
    }
}
