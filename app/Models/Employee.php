<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'position', 'department_id'];

    public function employee()
    {
        return $this->belongsTo(Department::class);
        return $this->belongsTo(Project::class);
    }
}
