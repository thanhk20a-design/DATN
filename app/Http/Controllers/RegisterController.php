<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class RegisterController extends Controller
    {public function index()
{
    $activePage = 'register'; // Khớp với tên active trong sidebar
    return view('register.create', compact('activePage'));
}
}
