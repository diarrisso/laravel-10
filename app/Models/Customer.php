<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $casts=
          [
             'is-favorite' => 'boolean'
          ];

    protected $fillable = ['name', 'phone', 'is-favorite'];
}
