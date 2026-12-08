<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class VolunteerPhoto extends Model
{
    use HasFactory;

    protected $table = 'volunteer_gallery';

    protected $fillable = [
        'volunteer_id',
        'gallery_post_id',
        'path',
    ];

    public function volunteer(): BelongsTo
    {
        return $this->belongsTo(Volunteer::class);
    }

    public function taggedVolunteers(): BelongsToMany
    {
        return $this->belongsToMany(Volunteer::class, 'volunteer_gallery_tag', 'volunteer_gallery_id', 'volunteer_id');
    }

    public function url(): string
    {
        return asset('storage/'.$this->path);
    }
}
