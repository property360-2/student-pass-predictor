<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Student
 * 
 * Represents a student entity with study habits and attendance data.
 * 
 * @package App\Models
 * @property int $id
 * @property string $name
 * @property float $study_hours
 * @property int $attendance
 * @property string $pass_fail 'Pass' or 'Fail' or null
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class Student extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['name', 'study_hours', 'attendance', 'pass_fail'];
}
