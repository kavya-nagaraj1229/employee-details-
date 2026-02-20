<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Employee;

class EmpComp extends Model
{
    protected $table = 'emp_comp';

    protected $fillable = [
        'emp_id',
        'dept',
        'branch',
        'desig',
        'device_id',
        
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'emp_id');
    }


    public function branchData()
{
    return $this->belongsTo(Branch::class, 'branch');
}


    public function designationData()
{
    return $this->belongsTo(Designation::class, 'desig');
}

   public function departmentData()
{
    return $this->belongsTo(Department::class, 'dept');
}

   public function mobileData()
   {
    return $this->belongsTo(Mobile::class, 'device_id');
   }
}