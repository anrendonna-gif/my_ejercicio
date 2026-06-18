<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'author_id'];

    // Relación: Un libro pertenece a un autor
    public function author()
    {
        return $this->belongsTo(Author::class);
    }
}

