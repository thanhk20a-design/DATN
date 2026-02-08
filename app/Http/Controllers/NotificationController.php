<?php

namespace App\Http\Controllers;

class NotificationController extends Controller
{
    public function index()
    {
        $activePage = 'notification'; // Khớp với tên active trong sidebar

        return view('pages.notifications', compact('activePage'));
    }
}
