<?php

namespace App\Models;
use App\Models\Intern;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    // Relation : un service a plusieurs stagiaires (interns)
    public function interns()
    {
        return $this->hasMany(Intern::class);
    }
    
}
