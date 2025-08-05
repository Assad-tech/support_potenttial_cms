<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactUs;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;

class ContactUsController extends Controller
{
    public function index()
    {
        $messages = ContactUs::where('status', 1)->get();
        return view('backend.contact.index', compact( 'messages'));
    }

    function destroy($id)
    {
        $contact = ContactUs::find($id);
        $contact->delete();
        ToastMagic::success('Message deleted successfully!');
        return redirect()->route('admin.manage.contact-us');
    }
}
