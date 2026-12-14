<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasFactory;
    protected $table= "programs";
    protected $fillable = [
        'title',
        'description',
        'slug',
        'image'
    ];

    public function activities(){
        return $this->hasMany(Activity::class);
    }

    public function images(){
        return $this->hasMany(Image::class)->ordered();
    }

    /**
     * Programs shown as gallery filters / upload choices.
     * Leadership is no longer a separate gallery category.
     */
    public function scopeForGallery($query)
    {
        return $query->where('title', 'not like', '%leadership%')->oldest();
    }
}
