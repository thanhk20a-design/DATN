<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TeachingAssignmentController extends Controller
{
    public function index()
{
    $activePage = 'teaching-assignment'; // Khớp với tên active trong sidebar
    return view('teaching-assignment.index', compact('activePage'));
}
}
