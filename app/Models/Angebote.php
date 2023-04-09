<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperAngebote
 */
class Angebote extends Model
{

    use  HasFactory;


    protected $fillable = ['name','image', 'categories_id','price'];


    public function categories(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
       return $this->belongsTo(Categorie::class);
    }
}
