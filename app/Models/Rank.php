<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rank extends Model
{
    protected $fillable = [
        'name',
        'image',
        'background_color',
        'kit_item',
        'hours_required',
        'shares_required',
        'level',
    ];

    public function volunteers(): HasMany
    {
        return $this->hasMany(Volunteer::class);
    }

    public function earnCriteriaLabel(): string
    {
        if ($this->shares_required > 0 && $this->hours_required <= 0) {
            return 'joining the platform and '.$this->shares_required.' shares on social media';
        }

        if ($this->hours_required > 0) {
            return '~'.$this->hours_required.' hrs';
        }

        return $this->kit_item ?: 'Keep volunteering';
    }

    public function imageUrl(): ?string
    {
        if (! $this->image) {
            return null;
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        return asset('storage/'.$this->image);
    }
}
