<?php

namespace App\Http\Controllers;

use App\Models\ContactRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\Admin;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AdminPanelNotification;

class ContactRequestController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $requests = ContactRequest::with('femaleUser')
            ->where('male_user_id', $user->id)
            ->get();

        return view('contact_requests.index', compact('requests'));
    }

    public function store(Request $request)
{
    $user = Auth::user();

    $request->validate([
        'female_user_id' => 'required|exists:users,id',
    ]);

    // Ø§Ù„ØªØ­Ù‚Ù‚ Ù…Ù† ÙˆØ¬ÙˆØ¯ Ø·Ù„Ø¨ Ø³Ø§Ø¨Ù‚
    $existing = ContactRequest::where('male_user_id', $user->id)
        ->where('female_user_id', $request->female_user_id)
        ->first();

    if ($existing) {
        return back()->with('error', 'ØªÙ… Ø¥Ø±Ø³Ø§Ù„ Ø·Ù„Ø¨ Ù…Ø³Ø¨Ù‚ Ù„Ù‡Ø°Ù‡ Ø§Ù„Ù…Ø³ØªØ®Ø¯Ù…Ù‡');
    }

    $femaleUser = User::find($request->female_user_id);

    // Ø¥Ù†Ø´Ø§Ø¡ Ø·Ù„Ø¨ Ø§Ù„ØªÙˆØ§ØµÙ„
    $contactRequest = ContactRequest::create([
        'male_user_id' => $user->id,
        'female_user_id' => $request->female_user_id,
        'via_mediator' => $femaleUser->mediator_id ? true : false,
        'mediator_id' => $femaleUser->mediator_id,
        'status' => 'pending',
    ]);

    $admins = Admin::superAdmins();
    Notification::send($admins, new AdminPanelNotification(
        'Ø·Ù„Ø¨ ØªÙˆØ§ØµÙ„ Ø¬Ø¯ÙŠØ¯',
        'ØªÙ… Ø¥Ø±Ø³Ø§Ù„ Ø·Ù„Ø¨ ØªÙˆØ§ØµÙ„ Ø¬Ø¯ÙŠØ¯.',
        route('admin.contact_requests.index'),
        ['male_user_id' => $user->id, 'female_user_id' => $femaleUser->id],
        true
    ));

    return back()->with('success', 'ØªÙ… Ø¥Ø±Ø³Ø§Ù„ Ø·Ù„Ø¨ Ø§Ù„ØªÙˆØ§ØµÙ„ Ø¨Ù†Ø¬Ø§Ø­');
}

    public function mediatorRequests()
    {
        $user = Auth::user();
        $requests = ContactRequest::with('femaleUser')
            ->where('mediator_id', $user->id)
            ->get();

        return view('contact_requests.mediator', compact('requests'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $contactRequest = ContactRequest::findOrFail($id);
        $contactRequest->status = $request->status;
        $contactRequest->save();

        $admins = Admin::superAdmins();
        Notification::send($admins, new AdminPanelNotification(
            'تحديث حالة طلب تواصل',
            'تم تحديث حالة طلب التواصل.',
            route('admin.contact_requests.index'),
            ['request_id' => $contactRequest->id, 'status' => $contactRequest->status],
            true
        ));

        return back()->with('success', 'ØªÙ… ØªØ­Ø¯ÙŠØ« Ø­Ø§Ù„Ø© Ø§Ù„Ø·Ù„Ø¨');
    }


    /////////////////////////send email////////////////////////
      public function sendContactForm(Request $request)
    {
        $type = $request->input('type', 'contact'); // contact Ø£Ùˆ suggestion

        if ($type === 'suggestion') {
            // ÙÙˆØ±Ù… "Ø£Ø¶Ù Ø§Ù‚ØªØ±Ø§Ø­"
            $validated = $request->validate([
                'name'            => 'nullable|string|max:255',
                'email'           => 'nullable|email',
                'suggestion_type' => 'required|string',
                'message'         => 'required|string',
            ]);

            $subject = 'Ø§Ù‚ØªØ±Ø§Ø­ Ø¬Ø¯ÙŠØ¯ Ù…Ù† Ù…Ù†ØµØ© Ø¨Ø¹Ø±Ø³Ùƒ';
        } else {
            // ÙÙˆØ±Ù… "Ø§ØªØµÙ„ Ø¨Ù†Ø§"
            $validated = $request->validate([
                'name'       => 'required|string|max:255',
                'email'      => 'required|email',
                'phone'      => 'nullable|string|max:50',
                'message'    => 'required|string',
                'attachment' => 'nullable|file|max:4096', // Ù¤ Ù…ÙŠØ¬Ø§
            ]);

            $subject = 'Ø±Ø³Ø§Ù„Ø© ØªÙˆØ§ØµÙ„ Ø¬Ø¯ÙŠØ¯Ø© Ù…Ù† Ù…Ù†ØµØ© Ø¨Ø¹Ø±Ø³Ùƒ';
        }

        // Ø§Ù„Ø¥ÙŠÙ…ÙŠÙ„ Ø§Ù„Ù„ÙŠ Ù‡ÙŠÙˆØµÙ„Ù‡ Ø§Ù„Ø±Ø³Ø§Ø¦Ù„
        $toEmail = 'info@b3rsk.com';  
        


        Mail::send('emails.contact', [
            'type' => $type,
            'data' => $validated,
        ], function ($message) use ($toEmail, $subject, $request) {
            $message->to($toEmail)->subject($subject);

            // Ù…Ø±ÙÙ‚ Ù„Ùˆ Ù…ÙˆØ¬ÙˆØ¯ ÙÙŠ "Ø§ØªØµÙ„ Ø¨Ù†Ø§"
            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $message->attach($file->getRealPath(), [
                    'as'   => $file->getClientOriginalName(),
                    'mime' => $file->getClientMimeType(),
                ]);
            }
        });

        return back()->with('success', 'ØªÙ… Ø¥Ø±Ø³Ø§Ù„ Ø±Ø³Ø§Ù„ØªÙƒ Ø¨Ù†Ø¬Ø§Ø­ØŒ ÙˆØ³Ù†Ù‚ÙˆÙ… Ø¨Ø§Ù„Ø±Ø¯ Ø¹Ù„ÙŠÙƒ ÙÙŠ Ø£Ù‚Ø±Ø¨ ÙˆÙ‚Øª Ù…Ù…ÙƒÙ†.');
    }
}
