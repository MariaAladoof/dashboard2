<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class cardsControllor extends Controller
{
    public function card(){

        return view('cards');

    }
}
