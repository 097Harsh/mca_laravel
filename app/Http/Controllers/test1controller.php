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
        return redirect()->route('record');
        //print_r($result);die;
    }
       
    public function showUsers()
    {
        $users = DB::table('mca_student')->select('*')->get();
        //dd($users);
        return view('demo.record', ['users' => $users]);
    }

    public function delete_record($id){
        //echo $id;
        $record = DB::table('mca_Student')->where('id',$id)->delete();
        return redirect()->route('record');
    }

    public function edit_record($id){
        //echo $id;
        $record = DB::table('mca_Student')->where('id',$id)->first();
        return view('demo.edit',compact('record'));
    }

    //update record now....
    public function update_record(Request $request){
        $name = $request['name'];
        $email = $request['email'];
        $id = $request['id'];

        DB::table('mca_Student')
        ->where('id', $id)
        ->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);
        return redirect()->route('record');
    }
    
}
