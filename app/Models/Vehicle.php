<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['vehicle', 'description', 'status', 'user_id'])]
class Vehicle extends Model
{
    use HasFactory;
}