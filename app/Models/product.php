<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    protected $fillable = ['name' , 'price' , 'discount' , 'description' , 'summery' , 'show_in_home'];
}
