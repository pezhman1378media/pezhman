<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    public function users() {
		$this->belongsToMany(user::class)->withPivot('created_at','updated_at');
	}
}
