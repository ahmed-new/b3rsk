<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class OTPController extends Controller
{
    public function showVerifyForm()
    {
        return view('auth.verify-otp');
    }

   public function verify(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'otp' => 'required|digits:6',
    ]);

    $user = User::where('email', $request->email)
                ->where('otp', $request->otp)
                ->first();

    if (!$user) {
        return back()->withErrors(['otp' => 'كود التحقق غير صحيح']);
    }

    $user->update([
        'otp_verified' => true,
        'otp' => null,
    ]);

    auth()->login($user);

return redirect()->route('dashboard')->with('success', 'تم التحقق بنجاح');
}

}
