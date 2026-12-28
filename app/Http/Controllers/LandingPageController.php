<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Menampilkan landing page publik Duta Media Digital / PrintCraft (PC-003).
 */
class LandingPageController extends Controller
{
    public function index(): View
    {
        return view('landing');
    }
}
