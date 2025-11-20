<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $table = 'articles';

    protected $fillable = [
        'store_id',
        'user_id',
        'cat_id',
        'tuijian',
        'click',
        'title',
        'title_as',
        'contents',
        'writer',
        'keywords',
        'seotitle',
        'description',
        'status',
        'is_file',
        'is_sale',
        'sale_price',
        'sale_price_vip',
        'is_top',
        'is_hot',
        'is_new',
    ];

    protected $casts = [
        'tuijian'        => 'boolean',
        'click'          => 'integer',
        'status'         => 'boolean',
        'is_file'        => 'boolean',
        'is_sale'        => 'boolean',
        'sale_price'     => 'decimal:1',
        'sale_price_vip' => 'decimal:1',
        'is_top'         => 'boolean',
        'is_hot'         => 'boolean',
        'is_new'         => 'boolean',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id');
    }

    public function category()
    {
        return $this->belongsTo(ArticleCat::class, 'cat_id');
    }

    public function files()
    {
        return $this->hasMany(ArticleFile::class, 'article_id');
    }
}

