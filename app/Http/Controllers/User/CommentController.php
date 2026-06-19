<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Comment_tbl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $user_id = Auth::user()->id;
        try {

        $insert= new Comment_tbl;

        $insert->blog_id=$request->input('blog_id');
        $insert->user_id=$user_id;
        if($request->input('parent_id')!=''){
            $insert->parent_id=$request->input('parent_id');
        }
        $insert->comment=$request->input('comment');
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
    public function destroy($id)
    {
        try {

            $comment = Comment_tbl::findOrFail($id);
            $comment->delete();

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
    public function update(Request $request, $id)
{
    try {
        $comment = Comment_tbl::findOrFail($id);
        $comment->comment = $request->comment;
        $comment->save();

        return response()->json([
            'status' => true,
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ]);
    }
}
}
