<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $guarded = [];
    protected $casts = [
        'last_opened_at' => 'datetime',
        'created_at' => 'datetime',
    ];
    protected $appends = [
        'last_opened_at_for_humans',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Document::class, 'parent_id')->orderBy('order');
    }

    public function recursiveChildren(): HasMany
    {
        return $this->children()->with('recursiveChildren');
    }
    public function revisions(): HasMany
    {
        return $this->hasMany(DocumentRevision::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function scopeDrafts($query)
    {
        return $query->where('is_draft', true);
    }


    public function scopeFolders($query)
    {
        return $query->where('is_folder', true);
    }

    public function scopeStarred($query)
    {
        return $query->where('is_starred', true);
    }

    public function scopeDocuments($query)
    {
        return $query->whereNot('is_folder', true);
    }

    public function scopeTrashed($query)
    {
        return $query->whereNotNull('deleted_at');
    }

    public function getAncestors()
    {
        $ancestors = collect();
        $parent    = $this->parent;

        while ($parent) {
            $ancestors->prepend($parent);
            $parent = $parent->parent;
        }

        return $ancestors;
    }

    public function getLastOpenedAtForHumansAttribute(): ?string
    {
        return $this->last_opened_at?->diffForHumans();
    }
}