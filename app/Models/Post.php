<?php

namespace App\Models;

use App\Observers\PostObserver;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

#[ObservedBy(PostObserver::class)]
class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'image_path',
        'excerpt',
        'content',
        'is_published',
        'published_at',
        'user_id',
        'category_id',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    //accesores
    protected function image():Attribute 
    {
        return Attribute::make(
            get: fn() => $this->image_path ? Storage::url($this->image_path) : 'https://i.redd.it/vpn7q884snkf1.jpeg',
        );
    }

    //route model binding
    public function getRouteKeyName()
    {
        return 'slug';
    }

    //relacion una a muchos inversa
    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    //relacion uno muchos
    public function comments(){
        return $this->hasMany(Comment::class);
    }

    //relacion muchos a muchos
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }
}
