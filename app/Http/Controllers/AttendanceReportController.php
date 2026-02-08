<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AttendanceReportController extends Controller
{
    public function index()
{
    $activePage = 'attendance-report'; // Khớp với tên active trong sidebar
    return view('attendance-report.index', compact('activePage'));
}
}
