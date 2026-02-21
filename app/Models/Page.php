<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
   protected $fillable = ['slug', 'title', 'content', 'block_1', 'block_2', 'block_3'];
}
