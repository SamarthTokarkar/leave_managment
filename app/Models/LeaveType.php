<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveType extends Model
{
    protected $fillable = ['name', 'days_per_year'];

    /**
     * Get leave applications for this leave type
     */
    public function leaveApplications()
    {
        return $this->hasMany(LeaveApplication::class);
    }
}
