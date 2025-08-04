<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class generalControllor extends Controller
{
    public function generals(){

        return view('general');

    }
}
