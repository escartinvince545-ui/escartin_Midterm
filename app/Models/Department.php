<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Department extends Model
{
    use HasFactory;
    protected $fillable = ['department_name', 'manager'];

    public function department(){
        return $this->belongsTo(Department::class);
    }
}
