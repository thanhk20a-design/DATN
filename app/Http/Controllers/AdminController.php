<?php

namespace App\Http\Controllers;

class AdminController extends Controller
{
    /**
     * Hiển thị dashboard admin công khai
     */
    public function dashboard()
    {
        $activePage = 'dashboard';
        return view('admin.index', compact('activePage'));
    }

    /**
     * Hiển thị trang quản lý người dùng
     */
    public function index()
    {
        $activePage = 'admin';
        return view('pages.laravel-examples.user-management', compact('activePage'));
    }
}
