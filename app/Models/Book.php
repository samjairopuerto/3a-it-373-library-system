<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;          // Laravel wrote this line - keep it

    protected $fillable = ['title', 'author', 'year', 'cover', 'category_id'];

    // Seeded covers live in public/images; uploaded ones live in storage.
    protected function coverUrl(): Attribute
    {
        return Attribute::get(fn () => $this->cover
            ? asset(str_starts_with($this->cover, 'images/') ? $this->cover : 'storage/' . $this->cover)
            : null);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    // The loan that has not been returned yet (a book has at most one).
    public function activeLoan()
    {
        return $this->hasOne(Loan::class)->whereNull('returned_at');
    }

    public function isAvailable(): bool
    {
        return $this->activeLoan === null;
    }
}
