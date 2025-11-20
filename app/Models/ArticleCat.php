<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use SolutionForest\FilamentTree\Concern\ModelTree;

class ArticleCat extends Model
{
    use ModelTree;

    protected $table = 'article_cats';

    protected $fillable = [
        'store_id',
        'parent_id',
        'name',
        'description',
        'sort_order',
        'depth',
    ];

    protected $casts = [
        'parent_id'  => 'integer',
        'sort_order' => 'integer',
        'depth'      => 'integer',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id');
    }

    public function parent()
    {
        return $this->belongsTo(ArticleCat::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(ArticleCat::class, 'parent_id');
    }

    public function articles()
    {
        return $this->hasMany(Article::class, 'cat_id');
    }

    public function determineOrderColumnName(): string
    {
        return 'sort_order';
    }

    public function determineTitleColumnName(): string
    {
        return 'name';
    }

    public static function defaultParentKey(): int
    {
        return 0;
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query
            ->orderBy($this->determineParentColumnName(), 'asc')
            ->orderBy($this->determineOrderColumnName(), 'asc');
    }
}

