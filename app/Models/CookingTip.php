<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CookingTip extends Model
{
    use HasFactory;

    protected $table = 'cooking_tips';

    protected $fillable = ['judul','tips','gambar'];
}
