<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Http\Request;

class PengunjungController extends Controller
{
    public function UserIndex(Request $request)
    {
        $blogs = Blog::all();
        $users = User::all();
        return  view('Pengunjung.UserPengunjung', compact('users', 'blogs'));
    }
}
