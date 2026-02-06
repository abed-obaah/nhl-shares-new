<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function authenticity()
    {
        return view('authenticity');
    }

    public function faq()
    {
        return view('faq');
    }

    public function support()
    {
        return view('support');
    }
}
