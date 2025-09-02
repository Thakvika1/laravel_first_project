<?php

namespace App\Http\Controllers\backends;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
    $my_info = [
        'name' => 'Tiki',
        'phone' => '0123456789',
        'age' => '20',
        'address' => 'Phnom Penh'
    ];

    $students = [
        ['name' => 'Wahh Tiki', 'age' => 20],
        ['name' => 'Urf Mom', 'age' => 22],
        ['name' => 'Char Hotoke', 'age' => 25],
        ['name' => 'John Doe', 'age' => 28],
        ['name' => 'Damn Tiki', 'age' => 30]
    ];
        return view('backends.home.index', ['my_info' => $my_info, 'students' => $students]);
    }
}
