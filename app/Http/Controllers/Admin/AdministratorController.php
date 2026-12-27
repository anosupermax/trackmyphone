<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdministratorController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.administrators.index', [
            'administrators' => AdminUser::query()->orderBy('name')->get(),
            'currentAdminId' => $request->user('admin')?->id,
        ]);
    }

    public function destroy(Request $request, AdminUser $admin): RedirectResponse
    {
        $currentAdmin = $request->user('admin');

        if ($currentAdmin !== null && $currentAdmin->is($admin)) {
            return back()->with('error', 'You cannot delete the administrator account you are currently signed in with.');
        }

        if (AdminUser::count() <= 1) {
            return back()->with('error', 'At least one administrator account must remain.');
        }

        $name = $admin->name;
        $admin->delete();

        return redirect()->route('admin.administrators.index')
            ->with('status', "Administrator account {$name} was permanently deleted.");
    }
}
