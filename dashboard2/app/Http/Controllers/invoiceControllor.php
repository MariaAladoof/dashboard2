<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class invoiceControllor extends Controller
{
    public function invoice(){

        return view('invoice');

    }
}
