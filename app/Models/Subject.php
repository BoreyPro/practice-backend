<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $table = 'tbl_subjects';  
    protected $primaryKey = 'SubID';

    protected $fillable = ['SubName','SubDesc','Credit'];

    public function studies()
    {
        return $this->hasMany(Study::class, 'SubID');
    }
}
