<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
{
    $activePage = 'attendance'; // Khớp với tên active trong sidebar
    return view('attendance.index', compact('activePage'));
}
}
