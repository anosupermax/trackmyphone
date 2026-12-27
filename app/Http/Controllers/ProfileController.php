<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $request->user()->forceFill([
            'full_name' => $data['full_name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
        ])->save();

        return redirect()->route('profile.edit')->with('status', 'Your profile details have been updated.');
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $request->user()->forceFill([
            'password' => $request->validated('password'),
        ])->save();

        $request->session()->regenerate();

        return redirect()->route('profile.edit')->with('status', 'Your password has been changed successfully.');
    }
}
