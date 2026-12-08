<?php

namespace App\Models;

use Database\Factories\EventPhotoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventPhoto extends Model
{
    /** @use HasFactory<EventPhotoFactory> */
    use HasFactory;

    public const HACKATHON_EVENT = 'hans-foundation-hackathon';

    protected $fillable = [
        'event_key',
        'path',
        'caption',
        'sort_order',
    ];

    public function url(): string
    {
        return asset('storage/'.$this->path);
    }
}
