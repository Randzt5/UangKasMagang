<?php

namespace App\Http\Controllers;

use App\Support\Kas;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        return view('dashboard', array_merge(Kas::dashboard(), [
            'user' => $request->user(),
        ]));
    }
}
