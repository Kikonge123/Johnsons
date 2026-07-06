<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BabytipsController extends Controller
{
    
    public function displaypage(){
        return view( 'babytips');
    }
    //
}
