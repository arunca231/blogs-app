<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBlogRequest;
use App\Http\Requests\UpdateBlogRequest;
use App\Models\Blog_tbl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{
    public function index(Request $request)
    {

        return view('admin.blog_list');
    }
    public function get_blog_list(Request $request)
    {
        $blogs = Blog_tbl::withCount('comments')->latest()->get()->map(function ($blog) {

            $blog->image_url = asset('uploads/blog/'.$blog->image);

            $blog->edit_url = route('admin.blog_edit', $blog->id);

            return $blog;
        });

        return response()->json(["blogs" => $blogs]);
    }
    public function create()
    {
        return view('admin.blog_add');
    }
    public function store(StoreBlogRequest $request)
    {
        $user_id = Auth::user()->id;
        try {

        $insert= new Blog_tbl;

        $insert->name=$request->input('name');
        $insert->date=$request->input('date');
        $insert->author=$request->input('author');
        $insert->content=$request->input('blog_content');
        if ($request->file('image')!=null)
        {
            $file=$request->file('image');
            $extension=$file->getClientOriginalExtension();
            $filename=time().'.'.$extension;
            $file->move('uploads/blog',$filename);
            $insert->image=$filename;
        }
        $insert->created_by=$user_id;
        $save= $insert->save();

        if ($save) {
                return response()->json(['status' => true]);
            } else {
                return response()->json(['status' => false, 'message' => 'Something went wrong']);
            }

        } catch (\Exception $e) {

            return response()->json(['message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }
    public function edit($id)
    {
        $blog = Blog_tbl::findOrFail($id);
        return view('admin.blog_edit', compact('blog'));
    }
    public function update(UpdateBlogRequest $request, $id)
    {
        try {

        $update= Blog_tbl::find($id);

        $update->name=$request->input('name');
        $update->date=$request->input('date');
        $update->author=$request->input('author');
        $update->content=$request->input('blog_content');
        if ($request->file('image')!=null)
        {
            if ($update->image && file_exists(public_path('uploads/blog/' . $update->image))) {
                unlink(public_path('uploads/blog/' . $update->image));
            }

            $file=$request->file('image');
            $extension=$file->getClientOriginalExtension();
            $filename=time().'.'.$extension;
            $file->move('uploads/blog',$filename);
            $update->image=$filename;
        }
        $save= $update->save();

        if ($save) {
                return response()->json(['status' => true]);
            } else {
                return response()->json(['status' => false, 'message' => 'Something went wrong']);
            }

        } catch (\Exception $e) {

            return response()->json(['message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }
    public function destroy($id)
    {
        try {

            $blog = Blog_tbl::findOrFail($id);

            if ($blog->image && file_exists(public_path('uploads/blog/'.$blog->image))) {
                unlink(public_path('uploads/blog/'.$blog->image));
            }

            $blog->delete();

            return response()->json([
                'status' => true
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
}

