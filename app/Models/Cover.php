<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['description'])]
class Cover extends Model
{
    /** @use HasFactory<\Database\Factories\CoverFactory> */
    use HasFactory;
}
