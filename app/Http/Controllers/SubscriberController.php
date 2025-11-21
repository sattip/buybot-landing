<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SubscriberController extends Controller
{
    /**
     * Subscribe a new email
     */
    public function subscribe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $email = strtolower(trim($request->email));

        // Check if already subscribed
        if (Subscriber::where('email', $email)->exists()) {
            return redirect()->back()
                ->with('error', __('subscribe_exists'));
        }

        // Create subscriber
        Subscriber::create([
            'email' => $email,
            'name' => $request->name,
            'locale' => app()->getLocale(),
            'subscribed_at' => now(),
        ]);

        return redirect()->back()
            ->with('success', __('subscribe_success'));
    }
}
