<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Service;

class Intern extends Model
{
    protected $fillable = [
        'firstName',
        'lastName',
        'age',
        'cin',
        'phone',
        'address',
        'school',
        'startDate',
        'endDate',
        'image',
        'service_id',
    ];
    public function service()
{
    return $this->belongsTo(Service::class);
}

}
