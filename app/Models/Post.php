<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use App\Models\Comment;


class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'image',
        'user_id',
    ];

    public function comments()
    {
        return $this->hasMany(Comment::class)->latest();;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approvedComments()
    {
        return $this->hasMany(Comment::class)
                    ->where('status', 'approved');
    }


    protected static function booted()
    {
        static::deleting(function ($post) {
            if ($post->image && Storage::disk('public')->exists($post->image)) {
                Storage::disk('public')->delete($post->image);
            }
        });
    }


}
