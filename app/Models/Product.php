<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // <-- importa
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory; // <-- usa el trait

    protected $fillable = ['name','description','price','stock'];

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
