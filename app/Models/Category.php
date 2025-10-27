<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'category_id'
    ];
    public function post() {
        return $this->hasOne(User::class);
    }
}
