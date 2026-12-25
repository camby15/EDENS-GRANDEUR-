<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Homepage\Post;
use Notification;
use App\Models\Administration\User;
use App\Notifications\StatusNotification;
use App\Models\Homepage\PostComment;

class PostCommentController extends Controller
{
    public function store(Request $request)
    {
        $post_info=Post::getPostBySlug($request->slug);
        $data=$request->all();
        $data['user_id']=$request->user()->id;
        $data['status']='active';
        $status=PostComment::create($data);
        $user=User::where('role','admin')->get();
        $details=[
            'title'=>"New Comment created",
            'actionURL'=>route('blog.detail',$post_info->slug),
            'fas'=>'fas fa-comment'
        ];
        Notification::send($user, new StatusNotification($details));
        if($status){
            request()->session()->flash('success','Thank you for your comment');
        }
        else{
            request()->session()->flash('error','Something went wrong! Please try again!!');
        }
        return redirect()->back();
    }
}
