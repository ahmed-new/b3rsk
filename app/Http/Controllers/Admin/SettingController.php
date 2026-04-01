<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\QuestionnaireQuestion;
use App\Models\Admin;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AdminPanelNotification;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();

        // ✅ Get questions grouped and ordered properly
        $questions = QuestionnaireQuestion::orderBy('type')
            ->orderBy('order_index')
            ->get();

        return view('admin.settings.index', compact('questions', 'settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:255',
            'maintenance_mode' => 'nullable|boolean',
            'show_phone_number' => 'nullable|boolean',
            'show_city' => 'nullable|boolean',
            'otp_email_enabled' => 'nullable|boolean',
            'otp_whatsapp_enabled' => 'nullable|boolean',
        ]);

        // Update site name
        Setting::updateOrCreate(
            ['key' => 'site_name'],
            ['value' => $request->site_name]
        );

        // Update maintenance mode
        Setting::updateOrCreate(
            ['key' => 'maintenance_mode'],
            ['value' => $request->has('maintenance_mode') ? 1 : 0]
        );

        // Update show phone number
        Setting::updateOrCreate(
            ['key' => 'show_phone_number'],
            ['value' => $request->has('show_phone_number') ? 1 : 0]
        );

        // Update show city
        Setting::updateOrCreate(
            ['key' => 'show_city'],
            ['value' => $request->has('show_city') ? 1 : 0]
        );

        // ✅ OTP Settings (Email / WhatsApp)
        Setting::updateOrCreate(
            ['key' => 'otp_email_enabled'],
            ['value' => $request->has('otp_email_enabled') ? 1 : 0]
        );

        Setting::updateOrCreate(
            ['key' => 'otp_whatsapp_enabled'],
            ['value' => $request->has('otp_whatsapp_enabled') ? 1 : 0]
        );

        // ✅ Notify Super Admins (DATABASE ONLY) — avoid SMTP errors
        try {
            $superAdmins = Admin::where('role', 'Super Admin')->get();

            // مهم: متبعتش Mail هنا نهائي
            Notification::send($superAdmins, new AdminPanelNotification(
                'تم تحديث الإعدادات',
                'قام أحد المدراء بتحديث إعدادات النظام.',
                route('admin.settings.index'),
                false // sendMail = false
            ));
        } catch (\Throwable $e) {
            // ما نوقعش حفظ الإعدادات بسبب mailer
            Log::error('Settings updated but notification failed', [
                'error' => $e->getMessage(),
            ]);
        }

        return back()->with('success', 'تم حفظ الإعدادات بنجاح ✅');
    }
}