<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        return $request->user()->role === 'super_admin'
            ? to_route('platform.dashboard')
            : to_route('owner.dashboard');
    }
}
