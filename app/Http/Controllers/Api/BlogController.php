<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Blog_tbl;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog_tbl::withCount('comments')
            ->latest()
            ->get();
        $blogs->transform(function ($blog) {
            $blog->image_url = $blog->image
                ? asset('uploads/blog/' . $blog->image)
                : null;

            return $blog;
        });
        return response()->json([
            'status' => true,
            'data' => $blogs
        ]);
    }
}
