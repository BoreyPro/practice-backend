<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $table = 'tbl_students';   
    protected $primaryKey = 'StuID';

    protected $fillable = [
        'StuName','Gender','DOB','POB','Address','Phone','Email','Photo'
    ];

    public function studies()
    {
        return $this->hasMany(Study::class, 'StuID');
    }
}
