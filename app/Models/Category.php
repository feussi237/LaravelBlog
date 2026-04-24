<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public function type(){
        return this->BelongsTo(Post::Class);
    }
}
