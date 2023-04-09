<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @mixin IdeHelperCategorie
 */
class Categorie extends Model
{

   use HasFactory;

    /**
     * @var string[]
     */
    protected $fillable = [
        'name',

    ];

    public function angebote(): HasMany
    {
        return $this->hasMany(Angebote::class);
    }

}
