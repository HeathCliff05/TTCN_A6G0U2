<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;

class Story extends Model
{
     use HasFactory;

     protected $fillable = [
        'author_id',
        'title',
        'description',
        'cover_image',
        'status',
        'approval_status',];

}
