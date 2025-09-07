<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Baverage extends Model
{
    use HasFactory;

    protected $guarded = ["created_at", "updated_at"];

    public function categories(){
        return $this->belongsToOne(Category::class);
    }
}
