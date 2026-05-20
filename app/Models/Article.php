<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    // Specify the primary key
    protected $primaryKey = 'id_article';

    // Make sure the table name is correct
    protected $table = 'articles';

    // Fillable fields
    protected $fillable = [
        'title',
        'content',
        'category_id',
        'thumbnail',
        'status',
        'user_id'
    ];

    // Casts
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get the category that owns the article.
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id_category');
    }

    /**
     * Get the user that owns the article.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'article_id', 'id_article')
            ->whereNull('parent_id') // hanya komentar utama
            ->where('status', 'approved');
    }

    public function likes()
    {
        return $this->morphMany(Like::class, 'likeable');
    }

    public function getLikesCountAttribute()
    {
        return $this->likes()->count();
    }

    public function getCommentsCountAttribute()
    {
        return $this->comments()->count();
    }
}
