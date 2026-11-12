<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return view('user.user-menu');
    }

    public function orders()
    {
        return view('user.user-orders');
    }

    public function checkout()
    {
        return view('user.user-checkout');
    }
}