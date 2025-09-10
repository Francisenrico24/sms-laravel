<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Faculty;

class FacultyController extends Controller
{
    public function index()
    {
        $faculty = Faculty::with('department')->get();
        return view('faculty.index', compact('faculty'));
    }
}
