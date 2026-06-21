<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
    ];

    /**
     * Get the books for the category.
     */
    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }

    /**
     * Get CSS classes for the category badge color.
     */
    public function getBadgeColorClass(): string
    {
        $name = mb_strtolower($this->name);
        
        if (str_contains($name, 'science fiction')) {
            return 'bg-blue-100 text-blue-800 border-blue-200';
        }
        if (str_contains($name, 'fiction') || str_contains($name, 'roman') || str_contains($name, 'littérature')) {
            return 'bg-purple-100 text-purple-800 border-purple-200';
        }
        if (str_contains($name, 'mystery') || str_contains($name, 'thriller') || str_contains($name, 'horror') || str_contains($name, 'policier')) {
            return 'bg-red-100 text-red-800 border-red-200';
        }
        if (str_contains($name, 'biography') || str_contains($name, 'biographie') || str_contains($name, 'history') || str_contains($name, 'histoire') || str_contains($name, 'philo')) {
            return 'bg-amber-100 text-amber-800 border-amber-200';
        }
        if (str_contains($name, 'self-help') || str_contains($name, 'développement') || str_contains($name, 'gestion') || str_contains($name, 'business')) {
            return 'bg-emerald-100 text-emerald-800 border-emerald-200';
        }
        if (str_contains($name, 'fantasy') || str_contains($name, 'fantastique')) {
            return 'bg-pink-100 text-pink-800 border-pink-200';
        }
        if (str_contains($name, 'romance') || str_contains($name, 'amour')) {
            return 'bg-rose-100 text-rose-800 border-rose-200';
        }
        if (str_contains($name, 'poetry') || str_contains($name, 'poésie')) {
            return 'bg-violet-100 text-violet-800 border-violet-200';
        }
        if (str_contains($name, 'classic') || str_contains($name, 'classique')) {
            return 'bg-orange-100 text-orange-800 border-orange-200';
        }
        if (str_contains($name, 'children') || str_contains($name, 'enfant') || str_contains($name, 'jeunesse')) {
            return 'bg-lime-100 text-lime-800 border-lime-200';
        }
        if (str_contains($name, 'comics') || str_contains($name, 'bd') || str_contains($name, 'manga')) {
            return 'bg-cyan-100 text-cyan-800 border-cyan-200';
        }

        $colors = [
            'bg-emerald-100 text-emerald-800 border-emerald-200',
            'bg-cyan-100 text-cyan-800 border-cyan-200',
            'bg-orange-100 text-orange-800 border-orange-200',
            'bg-violet-100 text-violet-800 border-violet-200',
            'bg-sky-100 text-sky-800 border-sky-200',
        ];

        return $colors[$this->id % count($colors)];
    }
}
