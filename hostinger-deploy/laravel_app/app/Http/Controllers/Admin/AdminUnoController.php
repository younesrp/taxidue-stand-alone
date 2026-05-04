<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminUnoController extends Controller
{
    public function index()
    {
        // Page d'administration Uno - pour développement futur
        return view('admin.uno');
    }
}
