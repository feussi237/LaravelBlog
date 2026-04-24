<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['user_id', 'title', 'Content', 'is_published'];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function likes(){
        return $this->hasMany(Like::class);
    }

    public function comments(){
        return $this->hasMany(Comment::class);
    }

    public function likedBy(){
        return $this->belongsToMany(User::class, 'likes');
    }

    public function isLikedBy($user){
        return $this->likes()->where('user_id', $user->id)->exists();
    }

    public function getLikesCount(){
        return $this->likes()->count();
    }

    public function getCommentsCount(){
        return $this->comments()->count();
    }
}
