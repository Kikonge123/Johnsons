<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{

    public function firstpage()
    {
        return view('firstpage');
    }

    public function aboutus()
    {
        return view('aboutus');
    }

    public function babytips()
    {
        return view('babytips');
    }

    public function impact()
    {
        return view('impact');
    }

    public function products()
    {
        return view('products');
    }

    public function wheretobuy()
    {
        return view('wheretobuy');
    }
    //
}
