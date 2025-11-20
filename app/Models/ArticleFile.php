<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticleFile extends Model
{
    protected $table = 'article_files';

    protected $fillable = [
        'store_id',
        'article_id',
        'file_name',
        'file_url',
        'file_ext',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id');
    }

    public function article()
    {
        return $this->belongsTo(Article::class, 'article_id');
    }
}

