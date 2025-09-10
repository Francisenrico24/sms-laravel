<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;

class DepartmentsController extends Controller
{
    public function index()
    {
        $departments = Department::with('faculty', 'subjects')->get();
        return view('departments.index', compact('departments'));
    }
}
