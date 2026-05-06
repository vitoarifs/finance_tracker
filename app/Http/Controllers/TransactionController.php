<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TransactionController extends Controller
{
    protected function index()
    {
        return view('dashboard');
    }
}
