<?php

namespace App\Models;

use App\Filament\Resources\Authors\Tables\AuthorsTable;
use App\Filament\Resources\Newscategories\Tables\NewscategoriesTable;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $fillable = [
        'author_id',
        'category_id',
        'title',
        'slug',
        'thumnail',
        'content',
        'is_featured',
    ];

    public function author()
    {
        return $this->belongsTo(Author::class, 'author_id');
    }
 

    public function newscategory()
    {
      return $this->belongsTo(NewsCategory::class, 'category_id');
    }
    public function banners()
    {
        return $this->hasOne(Banner::class);
    }
}
