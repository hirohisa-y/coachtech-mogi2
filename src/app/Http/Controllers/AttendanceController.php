<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function add()
    {
        return view ('attendance/add');
    }

    public function list()
    {
        return view ('attendance/list');
    }

    public function detail($id)
    {
        return view ('attendance/detail');
    }
}
