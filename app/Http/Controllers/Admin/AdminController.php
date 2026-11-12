<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.admin-dashboard');   
    }

    public function menu()
    {
        return view('admin.admin-menu');   
    }

    public function orders()
    {
        return view('admin.admin-orders');   
    }

    public function calender()
    {
        return view('admin.admin-calender');   
    }

    public function cashflow()
    {
        return view('admin.admin-cashflow');   
    }

    public function inquiries()
    {
        return view('admin.admin-inquiries');   
    }

}
