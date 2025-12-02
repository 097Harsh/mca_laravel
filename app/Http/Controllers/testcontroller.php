<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class testcontroller extends Controller
{
    //method for hello world
    public function hello(){
        return view('demo.demo');
    }
}
