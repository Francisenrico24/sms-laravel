<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Grade;

class GradesController extends Controller
{
    public function index()
    {
        $grades = Grade::with('student', 'subject')->get();
        return view('grades.index', compact('grades'));
    }
}
