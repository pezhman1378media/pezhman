<?php

namespace App;
use App\Http\Middleware\isAdmin;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Auth;
class User extends Authenticatable implements MustVerifyEmail
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    public function Post()
	{
		return $this->hasOne(Post::class);
	}
	public function Posts()
	{
		return $this->hasMany(Post::class);
	}
    public function Roles() {
      return $this->belongsToMany(Role::class)->withPivot('created_at','updated_at');		
}
public function photos() 
{
	return $this->morphMany(Photo::class,'imageable');
}

public function isAdmin($newrole){
	foreach ($this->roles as $role){
	if($role->name == $newrole){
     return true;
     }
   }
		return false;
    }
  }
  