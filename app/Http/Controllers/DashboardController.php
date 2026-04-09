<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Portofolio;
use Illuminate\Http\Request;
class DashboardController extends Controller
{
    public function index(){
        $totalBlog = Blog::count();
        

    return view('home', compact('totalBlog')); //$totalPortofolio $totalPortofolio = Portofolio::count();
    }
}
