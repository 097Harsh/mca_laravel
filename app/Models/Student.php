<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    //
    public $table_name ="student";  //table name mention here
    public $table_field = ['id','name','email'];    //table field name mention here...
}
