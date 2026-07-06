<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductsController extends Controller
{
    public function displaypage(){
        return view( 'products');
    }
    //
}
