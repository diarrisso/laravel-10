<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @mixin IdeHelperCustomer
 */
class Customer extends Model
{
    use HasFactory;

    protected $casts =
          [
             'is-favorite' => 'boolean'
          ];

    protected $fillable = ['name', 'phone', 'is-favorite'];



    public function angebote(): HasMany
    {
        return $this->hasMany(Angebote::class);
    }
}
