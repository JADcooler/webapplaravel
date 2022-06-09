<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class campdetail extends Model
{
    use HasFactory;
    public $timestamps= false ;
    protected $primaryKey = 'regno';
    public $incrementing = false;

}
