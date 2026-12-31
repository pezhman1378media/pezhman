<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\isAdmin;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//pezhman.test

/* Route::get('/', function () {
    return view('welcome');
});
Route::get('/contact', function () {
    return 'به این صفحه خوش آمدید' ;
});
Route::get('about',function(){
	return 'درباره ما';
});
Route::get('post/{id}/{name?}',function($id,$name=null){
	return 'این پست برابر است با:'.$id."<br>".$name;
});
Route::get('admin/posts/example',function(){
	$url = route('admin');
	return 'این آدرس برای  صفحه مدیریت است و url برابر است با : '.$url;
})->name('admin');
route::get('admin/login',function(){
	return "این صفحه لاگین است";
}); */
//route::redirect('admin/login','admin/posts/example',301);

/* route::prefix('user')->group(function(){
	route::get('posts/example',function(){
	return "گروه بندی ادمین:";
});
	route::get('/login',function(){
	return "صفحه لاگین";
});
}); */
/* Route::get('/posts/{id?}','PostsController@index');
Route::get('/contact','PostsController@contact');
Route::get('/show-view/{id?}/{name}/{password}','PostsController@showMyView');
*/
//Route::get('/insert','PostsController@insert');
/*
Route::get('/select','PostsController@select');
Route::get('/update','PostsController@updatedPost');
Route::get('/delete','PostsController@deletedPost'); */
/*
Route::get('posts','PostsController@getAllPosts');
/*
Route::get('save-post','PostsController@savePost');
Route::get('update-post','PostsController@NewUpdatePost');
Route::get('delete-post','PostsController@NewdeletePost');
Route::get('data-trash','PostsController@workwithTrashed');
Route::get('restore-post','PostsController@restorePost');
Route::get('force-delete-post','PostsController@forceDelete');
*/
/*Route::get('user/{id}/post',function($id){
	$user_post = \App\User::find($id)->post->user_id;
	return $user_post;
}); 
*/
/* Route::get('post/{id}/user',function($id){
	$post_user = \App\Post::find($id)->user->email;
	return $post_user;
}); */
/* route::get('user/{id}/posts',function($id){
	$user_posts = \App\User::find($id)->posts;
	 foreach($user_posts as $post){
	echo $post->title;
	echo "<br/>";
	 }
});
*/
/* route::get('user/{id}/roles',function($id){
	$user = \App\user::find($id);
	foreach($user->roles as $role){
		echo $role->name;
		echo "<br/>";
	}
});
Route::get('user/pivot',function(){
	$user = \App\User::find(1);
	foreach($user->roles as $role){
	echo $role->pivot->created_at;
	echo "<br>";
	}
}); */
/* route::get('user/country',function(){
	$country = \App\Country::find(1);
	foreach($country->posts as $post){
		echo $post->title;
		echo "<br>";
	}
}); */
/* use App\user;
use App\post;

route::get('user/photo',function(){
	$user = \App\user::find(1);
	foreach ($user->photos as $photo){
		echo $photo->path;
		echo "<br>";
	}
});
route::get('post/photo',function(){
	$post = \App\Post::find(4);
	foreach ($post->photos as $photo){
		echo $photo->path;
		echo "<br>";
	}
});
route::get('photo/{id}/post',function($id){
	$photo = \App\photo::find($id);
		return $photo->imageable;
});
route::get('post/tags',function(){
	$post = \App\Post::find(4);
	foreach($post->tags as $tag){
		echo $tag->name;
		echo "<br>";
	};
});
route::get('video/tags',function(){
	$video = \App\Video::find(1);
	foreach($video->tags as $tag){
		echo $tag->name;
		echo "<br>";
	};
});
route::get('tag/{id}/tags',function($id){
	$tag = \App\tag::find($id);
	foreach($tag->posts as $post){
		echo $post->title;
		echo "<br>";
	};
}); */
/* 
Route::get('create',function(){
	$user = \App\User::find(1); 
	$post = new \App\Post();
	$post->title = 'one To Many new';
	$post->content = 'new Content CRUD';
	$user->posts()->save($post);
});
route::get('read',function(){
	$user = \App\User::find(1); 
	foreach($user->posts as $post){
		echo $post->title;
		echo "<br>";
	}
});
route::get('update',function(){
	$user = \App\User::find(1); 
	$user->posts()->whereId(4)->update(['title'=>'آپدیت CRUD 1','content'=>'بروزرسانی مطلب توضیحات']);
});
route::get('delete',function(){
	$user = \App\User::find(1); 
	$user->posts()->whereId(4)->delete();
}); */

/* route::get('create',function(){
    $user = \App\User::find(1); 
	$role = new \App\Role();
	$role->name = 'نویسنده';
	$user->roles()->save($role);
});
route::get('read',function(){
	$user = \App\User::find(1); 
	foreach($user->roles as $role){
	echo $role->name;
	echo "<br>";
	}
});
route::get('update',function(){
	$user = \App\User::find(1); 
	if($user->has('roles')){
		foreach($user->roles as $role){
			if($role->name == 'نویسنده'){
				$role->name = 'Auther';
				$role->save();
			}
		}
	}
});
route::get('delete',function(){
	$user = \App\User::find(1); 
	foreach($user->roles as $role){
		if($role->name == 'Auther'){
			$role->delete();
		}
	}
});
route::get('detach',function(){
	$user = \App\User::find(1);
	$user->roles()->detach();

});
route::get('attach',function(){
	$user = \App\User::find(1);
	$user->roles()->attach(1);

});
route::get('sync',function(){
	$user = \App\User::find(1);
	$user->roles()->sync([1]);

}); */
/* 
Route::get('create',function(){
  $video = \App\video::find(1);
  $video->tags()->create(['name'=>'morph video']);
});
route::get('read',function(){
  $video = \App\video::find(1);
   foreach($video->tags as $tag){
	   echo $tag->name;
	   echo "<br/>";
   }
});
route::get('update',function(){
  $video = \App\video::find(1);
  $tag = $video->tags;
  $newtag = $tag->where('id',3)->first();
  $newtag->name = 'تگ جدید';
  $newtag->save();
});
route::get('delete',function(){
  $video = \App\video::find(1);
  $tag = $video->tags;
  $deleteTag = $tag->where('id',3)->first();
  $deleteTag->delete();
});
route::get('detach',function(){
	$video = \App\video::find(1);
	$video->tags()->detach();
});
route::get('attach',function(){
	$video = \App\video::find(1);
	$video->tags()->attach(1);
})
;route::get('sync',function(){
	$video = \App\video::find(1);
	$video->tags()->sync([1,2]);
}); */
//use Illuminate\Support\Facades\Storage;

/* Route::resource('/posts','PostsController');

Route::get('file',function(){
	//$file = Illuminate\Support\Facades\Storage::disk('public')->get('images/1BHZVfzNrL4Nwj84z7RQJmyAtZ1cccdBlxULylxR.jpg');
	//echo Storage_path('images/1BHZVfzNrL4Nwj84z7RQJmyAtZ1cccdBlxULylxR.jpg');
	storage::move('images/canva-majestic-lion-in-black-and-white-portrait-MAG5zsqYjcU.jpg','photo/canva-majestic-lion-in-black-and-white-portrait-MAG5zsqYjcU.jpg');
	//return Storage::disk('files')->download('5a89smO1kVLY7j4dEGeFLnWD1DTteuPaWjlSWtZz.jpg');
}); */
use Illuminate\Support\Facades\Auth;

Auth::Routes(['verify'=> true]);

//Route::get('/home',['middleware'=>['auth','verified']],'HomeController@index')->name('home');

Route::middleware(['auth','verified'])->group(function(){
	Route::get('/home','HomeController@index')->name('home');
	Route::resource('/posts','PostsController');

});
	route::get('/');

/* Route::get('/',function(){
	//$user = Auth::check();
	$user = Auth::user();
	$id = Auth::id();
	
	if(Auth::check()){
	  echo "Hello : " . $user->name;	
	  echo "<br/>";
	  echo "User id : " . $id;
	}else{
	//	echo "User Signin";
	return redirect()->to('/home');
	}  */
	//$email = "pezhman@gmail.com";
	//$password = "12345678";
	/* $main_user = App\user::findorfail(5);
	$user = Auth::login($main_user);
	dd($user); */
	/* $user = Auth::loginUsingId(5);
	dd($user);
	auth::logout(); */
//});
route::get('/admin',function(){
	echo "Hello Admin Page ! ";
	/* $user = App\User::find(3);
	$user_role = $user->isAdmin();
	return($user_role); 
})->middleware('isAdmin'); */
})->middleware('isAdmin:مدیر');

Route::get('/session',function(Request $request){
	//$request->session()->put(['username'=>'pezhman2']); 
	//session(["email"=>"pezhman@gmail.com"]); 
	//$request->session()->forget('username');
	//$request->session()->flush();
	//$request->session()->reflash('message','post has been created.');
	//return $request->session()->get('message'); 
    $request->session()->keep('message'); 
	return $request->session()->all(); 
});
//post pezhman
route::prefix('fa')->group(function(){
	App::setlocale('fa');
	/* $locale = App::getlocale('');
	if(App::isLocale('fa')){
		}
	dd('زبان فارسی شد'); */
route::get('message',function(){
	return view('message');
});
});
