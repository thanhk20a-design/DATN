<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GradeEntryController extends Controller
{
    public function index()
{
    $activePage = 'grade-entry'; // Khớp với tên active trong sidebar
    return view('grade-entry.index', compact('activePage'));
}
}
