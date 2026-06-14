<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminStaffController extends Controller
{
    public function list()
    {
        return view('admin.staff.list');
    }

    public function show($id)
    {
        return view('admin.staff.show');
    }
}
