<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function edit(Request $request)
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     *
     * @param  \App\Http\Requests\ProfileUpdateRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore(Auth::user())],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'ktp_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'], // Validasi KTP
        ]);

        $user = Auth::user();
        $data = $request->except('ktp_image');

        // Handle KTP Image Upload
        if ($request->hasFile('ktp_image')) {
            // Delete old KTP image if exists
            if ($user->ktp_image) {
                Storage::disk('public')->delete('ktp/' . $user->ktp_image);
            }

            $ktpImage = $request->file('ktp_image');
            $ktpFileName = time() . '_ktp_' . $user->id . '.' . $ktpImage->getClientOriginalExtension();
            $ktpImage->storeAs('ktp', $ktpFileName, 'public');
            
            $data['ktp_image'] = $ktpFileName;
            // Reset verification status when a new KTP is uploaded
            $data['ktp_verified'] = false;
        }

        $user->update($data);

        return redirect()->route('profile.edit')->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Delete the user's account.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request)
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Delete KTP image if exists
        if ($user->ktp_image) {
            Storage::disk('public')->delete('ktp/' . $user->ktp_image);
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}