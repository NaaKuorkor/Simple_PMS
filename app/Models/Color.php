<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Color extends Model
{
    protected  $table = "tblcolor";

    protected $fillable = [
        "color",
        "code"
    ];

    function project()
    {
        $this->hasMany(Project::class, "color_id");
    }
}
