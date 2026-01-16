<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Study extends Model
{
    protected $table = 'tbl_studies';   

    protected $fillable = [
        'StuID','SubID','TotalMidterm','FinalScore','Remark'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'StuID');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'SubID');
    }
}
