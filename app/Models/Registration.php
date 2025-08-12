<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $table = 'registrations';

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'province_id',
        'district_id',
        'sector_id',
        'department_id',
        'graduation_date',
        'cv_path',
        'degree_path',
        'id_document_path',
        'gender',
        'date_of_birth',
        'skills',
        'profile_photo_path',
    ];

    protected $casts = [
        'graduation_date' => 'date',
        'date_of_birth' => 'date',
        'gender' => 'string',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function sector()
    {
        return $this->belongsTo(Sector::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function getSkillsArrayAttribute()
    {
        return $this->skills ? array_map('trim', explode(',', $this->skills)) : [];
    }

    public function getIsCompleteAttribute()
    {
        return $this->first_name && $this->last_name && $this->province_id && $this->district_id && $this->sector_id && $this->department_id && $this->graduation_date && $this->cv_path;
    }
}
