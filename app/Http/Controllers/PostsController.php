<?php

namespace App\Http\Controllers;
use App\Http\Requests\CreatePostRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Events\PostViewEvent;
use App\Post;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
class PostsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //return 'آی دی برابر با :'. "" .$id;
		//echo asset('storage/canva-portrait-of-an-eagle-bird-MADQ4874B9U.jpg');
		$posts = Post::with('user')->get();
		$posts[0];
		return view('posts.index',compact(['posts']));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CreatePostRequest $request)
    {
	/*  $this->validate($request,[
	   'title'=>'bail | required | max:2',
	   'description'=>'required'
	   ],[
	     'title.required'=>'عنوان مطلب خود را وارد کنید',
	     'title.max'=>'تعداد کاراکتر بیش از 2 کاراکتر باشد',
	     'description.required'=>'توضیحات مطلب خود را وارد کنید'
	 ]); */
	  $post = new Post();
	  if($file = $request->file('file')){
		 //$name = $file->getClientOriginalName();		 
		 $file->store('public/images');
	  }
	}
	/* 	 $file->move('images',$name);
		 $post->path = $name;
	  }
     $post->title = $request->title;
     $post->content = $request->description;
	 $post->user_id = 1;
	 $post->save();  
	
    } */

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
		$post = Post::findorfail($id);
		event(new PostViewEvent($post));
        return view('posts.show',compact(['post']));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
		$post = Post::findorfail($id);
		$user = auth::user();
		//if($user->can('update',$post)){
		return view('posts.edit',compact(['post']));
		/* }else{
		return "شما اجازه ویرایش مطلب را ندارید";	
		} */
		}
	/* 	
		if(Gate::denies('edit-post',$post)){
		return "شما اجازه ویرایش مطلب را ندارید";	
		}else{
		return view('posts.edit',compact(['post']));

		}
    } */

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
   	$post = Post::findorfail($id);
	$post->title = $request->title;
	$post->content = $request->description;
	$post->save();
	return redirect('posts');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = post::findorfail($id);
		$post->delete();
	    return redirect('posts');
    }
	/* /* public function showMyView($id,$name,$password){
	 //return view('pages.my-view')->with('id',$id);
     return view('pages.my-view',compact(['id','name','password'])); 	 
	}
	public function contact() {
		$people = ['پژمان','ایمان','سامان','الهام'];
		return view('pages.contact', compact('people'));
}
   public function insert() {
	DB::insert('insert into posts(title,content) values(?,?)',['insert','این پست با اینزرت درج شده است']);
}
   public function select() {
   $getAllPost = DB::select('select * from posts');
   return $getAllPost;
}	
   public function updatedPost(){ 
  $updatedPost = DB::update('update posts set title="update Title" where id=?', [2]);
  return $updatedPost;
}
   public function deletedPost(){ 
  $deletedPost = DB::delete('delete from posts where id=?',[2]);
  return $deletedPost;
}
  public function getAllPosts(){
	  $post = Post::all();
	  return $post;
  }
  public function savePost() {
	  /* $post = new Post();
	  $post->title = 'Post new 1';
	  $post->content = 'Content New 1'; 
	  
	  $post->save();
	  
	  $post = Post::create(['title'=>'عنوان شماره 2', 'content'=>'توضیحات پست 2']);
}
 public function NewUpdatePost() {
	// $Post = Post::where('id',3)->update(['title'=>'این پست برای شما','content'=>'ورزش کردن']);
	$post = Post::findorfail(4);
	$post->title = 'این عنوان اول است';
	$post->content = 'این بدنه سایت است';
	$post->save();
    return $post;
 }
 public function NewdeletePost(){ 
    $post = Post::where('id',1)->first();
   $post->delete(); 
   //$post = Post::destroy([2,3]);
 }
 public function workWithTrashed(){ 
   $post = Post::onlyTrashed()->where('is_admin',0)->get();
   return $post;
 }
 public function restorePost() {
	 $post = Post::onlyTrashed()->where('id',1)->restore();
 }
 public function ForceDelete() {
	 $post = Post::onlyTrashed()->where('id',1)->ForceDelete();
 } */
}