<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ["name", "isActive"];

    public function baverages(){
        return $this->belongsToMany(Baverage::class);
    }
}
