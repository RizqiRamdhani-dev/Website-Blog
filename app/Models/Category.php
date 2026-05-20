<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_category';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        return 'id_category';
    }

    /**
     * Get the articles for the category.
     */
    public function articles()
    {
        return $this->hasMany(Article::class, 'category_id', 'id_category');
    }

    /**
     * Get only published articles for the category.
     */
    public function publishedArticles()
    {
        return $this->hasMany(Article::class, 'category_id', 'id_category')
            ->where('status', 'published');
    }
}
