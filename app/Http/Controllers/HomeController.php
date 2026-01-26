<?php
namespace App\Http\Controllers;

use App\Models\Cours;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $courses = Cours::where('featured', 1)->orderByDesc('created_at')->take(6)->get();
        return view('welcome', compact('courses'));
    }
}