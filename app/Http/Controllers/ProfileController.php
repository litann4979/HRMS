<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Storage;

class ProfileController extends Controller
{


    public function create()
{
    return view('profile.create');
}



public function store(Request $request)
{
   $request->validate([
        'phone' => 'required',
        'address' => 'required',
        'designation' => 'required',
        'dob' => 'required|date',
        'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $user = Auth::user();

    $data = $request->only('phone', 'address', 'designation', 'dob');

    if ($request->hasFile('photo')) {
        $filename = time() . '_' . $request->photo->getClientOriginalName();
       $request->photo->storeAs('profile_photos', $filename, 'public');
        $data['photo'] = $filename;
    }

    $user->profile()->create($data);

    return redirect()->route('dashboard')->with('success', 'Profile created successfully.');
}
    /**
     * Display the user's profile form.
     */
     public function show(): View|RedirectResponse
    {
        $user = Auth::user();
        $profile = $user->profile;

        // If the user doesn't have a profile yet, redirect to the create page
        if (!$profile) {
            return redirect()->route('profile.create')->with('info', 'Please create your profile first.');
        }

        // Pass both user and profile data to the view
        return view('profile.show', compact('user', 'profile'));
    }
  public function edit() // No Profile $profile parameter needed
{
    $user = Auth::user();
    $profile = $user->profile; // Get the authenticated user's profile

    // Handle case where user might not have a profile yet (though you have a create route)
    if (!$profile) {
        // Optionally redirect to create profile or show an error
        return redirect()->route('profile.create')->with('info', 'Please create your profile first.');
    }

    return view('profile.customedit', compact('user','profile'));
}
    /**
     * Update the user's profile information.
     */
   public function update(Request $request)
{
    $user = auth()->user();

    $validated = $request->validate([
        'phone' => 'required|string',
        'address' => 'required|string',
        'designation' => 'required|string',
        'dob' => 'required|date',
        'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $profile = $user->profile;

    if ($request->hasFile('photo')) {
        // Delete old photo if exists
        if ($profile->photo && Storage::exists('public/profile_photos/' . $profile->photo)) {
            Storage::delete('public/profile_photos/' . $profile->photo);
        }

        // Store new photo
        $filename = time() . '_' . $request->photo->getClientOriginalName();
        $request->photo->storeAs('profile_photos', $filename, 'public');

        $profile->photo = $filename;
    }

    // Update other profile fields
    $profile->phone = $validated['phone'];
    $profile->address = $validated['address'];
    $profile->designation = $validated['designation'];
    $profile->dob = $validated['dob'];
    $profile->photo=$validated['photo'];
    $profile->save();

    return redirect()->back()->with('success', 'Profile updated successfully.');
}


    /**
     * Delete the user's account.
     */


public function destroy(Request $request): RedirectResponse
{
    $request->validateWithBag('userDeletion', [
        'password' => ['required', 'current_password'],
    ]);

    $user = $request->user();

    // Log the user out
    Auth::logout();

    // Delete the user account
    $user->delete();

    // Invalidate and regenerate session
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // Redirect to homepage (or login page)
    return redirect('/')->with('success', 'Your account has been deleted successfully.');
}

}
