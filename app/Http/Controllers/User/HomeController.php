<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Blog_tbl;
use App\Models\Comment_tbl;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // Role::create(['name' => 'User']);
        $sliders = Blog_tbl::latest()->take(4)->get();

        $top_one = Blog_tbl::inRandomOrder()->first();

        $random_list = Blog_tbl::inRandomOrder()->take(8)->get();

        $latest_list = Blog_tbl::latest()->take(5)->get();
        return view('user.home',compact('sliders','top_one','random_list','latest_list'));
    }
    public function blogs(Request $request)
    {
        // Role::create(['name' => 'User']);
        $all_blogs = Blog_tbl::withCount('comments')->latest()->get();
        return view('user.blogs',compact('all_blogs'));
    }
    public function blog(Request $request, $id)
    {
        // Role::create(['name' => 'User']);
        $blog= Blog_tbl::withCount('comments')->where('id',$id)->first();
        $comments = Comment_tbl::with(['user', 'replies.user', 'replies.replies.user'])->withCount('replies')->where('blog_id', $id)->whereNull('parent_id')->latest()->get();
        return view('user.blog',compact('blog','comments'));
    }
}
