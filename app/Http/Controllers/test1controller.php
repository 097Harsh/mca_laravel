<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\mca_student;
use Illuminate\Support\Facades\DB;


class test1controller extends Controller
{
    //
    public function hello()
    {
        echo "hello";
    }
    public function form_date(Request $request){
        /*
            DB::table()->;
        */
            echo "<pre>";
       //($request);
        $name = $request['name'];
        $email = $request['email'];
       //cho $name;die;
       $result = DB::table('mca_student')->insert([
            'name' => $name,
            'email' => $email,
        ]);

        //print_r($result);die;
        
    }
}
