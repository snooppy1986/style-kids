<?php

namespace App\Http\Controllers;

class OrderController extends Controller
{
    public function complete()
    {
        return view('order.complete');
    }
}
