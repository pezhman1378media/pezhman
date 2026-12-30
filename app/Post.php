<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
	use SoftDeletes;
	public $directory = '/images/';
	protected $Date = ['deleted_at'];
    protected $table = 'Posts';
    protected $primaryKey = 'id';
    protected $fillable = ['title','content'];
 public function User()
{
	return $this->belongsTo(user::class);
}
public function photos() 
{
	return $this->morphMany(photo::class,'imageable');
}
public function tags()
	{
		return $this->morphToMany(Tag::class,'taggable');
	}
	public function GetTitleAttribute($value)
	{
		return strtoupper($value);
	}
	public function SetTitleAttribute($value)
	{
		$this->attributes['title'] = strtoupper($value);
	}
	public function getPathAttribute($value) {
		return $this->directory . $value;
	}
}