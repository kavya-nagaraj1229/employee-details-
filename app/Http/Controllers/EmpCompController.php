<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmpCompController extends Controller
{
    public function index()
    {
        $data = DB::table('employee as e')
            ->leftJoin('emp_comp as ec', 'e.id', '=', 'ec.emp_id')
            ->leftJoin('department as d', 'ec.dept', '=', 'd.id')
            ->leftJoin('designation as ds', 'ec.desig', '=', 'ds.id')
            ->leftJoin('branch as b', 'ec.branch', '=', 'b.id')
           ->leftJoin('mobile as m', 'ec.emp_id', '=', 'm.emp_id')
            ->select(
                'e.id',
                'e.emp_no',
                'e.name',
                'e.email',
                'e.contact',
                'e.image',               
                'd.name as department_name',
                'ds.name as designation_name',
                'b.name as branch_name',
                'm.device_id as mobile_device_id',
                'm.version_no as mobile_version'

            )
            ->get();

        return view('empcomp.index', compact('data'));
    }
}