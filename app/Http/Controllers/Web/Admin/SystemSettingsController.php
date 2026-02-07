<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class SystemSettingsController extends Controller
{
    public function index(): View
    {
        return view('settings.system.general');
    }

    public function email(): View
    {
        return view('settings.system.email');
    }

    public function notifications(): View
    {
        return view('settings.system.notifications');
    }

    public function api(): View
    {
        return view('settings.system.api');
    }

    public function update(\Illuminate\Http\Request $request): \Illuminate\Http\RedirectResponse
    {
        // Placeholder for setting storage logic (e.g. database or file)
        // $settings->update($request->all());
        
        return back()->with('success', 'System settings updated successfully.');
    }
}
