<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $table = 'departments';

    protected $fillable = [
        'name',
    ];

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function jobs()
    {
        return $this->hasMany(Job::class);
    }
}
