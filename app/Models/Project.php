<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;
    protected $fillable = ['project_name', 'employee_id', 'deadline'];

    public function projects()
    {
        return $this->belongsTo(Employee::class);
    }
}
