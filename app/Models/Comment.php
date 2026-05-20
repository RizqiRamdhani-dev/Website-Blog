<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $primaryKey = 'id_comment';

    protected $fillable = [
        'article_id',
        'user_id',
        'content',
        'parent_id',
        'status'
    ];

    public function article()
    {
        return $this->belongsTo(Article::class, 'article_id', 'id_article');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_id', 'id_comment');
    }

    public function likes()
    {
        return $this->morphMany(Like::class, 'likeable');
    }
}
