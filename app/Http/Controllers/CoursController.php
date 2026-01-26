<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cours;

class CoursController extends Controller
{
    public function index()
    {
        $courses = Cours::orderByDesc('created_at')->paginate(12);
        return view('courses.index', compact('courses'));
    }
}
