<?php

namespace App\Http\Controllers\backends;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {

        // DD(request()->routeIs('home'));
        return view('backends.home.index');
    }
    
}
