<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\Nfp;
use App\Models\Volunteer;

class ShareMessage
{
    /**
     * @return array{
     *     caption: string,
     *     url: string,
     *     text: string,
     *     image: string,
     *     urls: array{linkedin: string, instagram: string, facebook: string, x: string, whatsapp: string}
     * }
     */
    public function forActivity(Activity $activity): array
    {
        $activity->loadMissing(['volunteer', 'nfp']);
        $nfpWebsite = $activity->nfp?->website;

        return $this->payload(
            $activity->volunteer,
            (float) $activity->hours,
            $activity->nfp?->name,
            $activity,
            filled($nfpWebsite) ? Nfp::normalizeWebsite($nfpWebsite) : null,
        );
    }

    /**
     * @return array{
     *     caption: string,
     *     url: string,
     *     text: string,
     *     image: string,
     *     urls: array{linkedin: string, instagram: string, facebook: string, x: string, whatsapp: string}
     * }
     */
    public function forVolunteer(Volunteer $volunteer): array
    {
        $volunteer->loadMissing(['activities.nfp']);

        $hours = (float) $volunteer->total_hours;
        if ($hours <= 0) {
            $hours = (float) $volunteer->activities->sum('hours');
        }

        $nfpName = $volunteer->activities
            ->groupBy('nfp_id')
            ->map(fn ($group): array => [
                'hours' => (float) $group->sum('hours'),
                'name' => $group->first()?->nfp?->name,
            ])
            ->filter(fn (array $row): bool => filled($row['name']))
            ->sortByDesc('hours')
            ->value('name');

        return $this->payload($volunteer, $hours, is_string($nfpName) ? $nfpName : null);
    }

    public function caption(string $name, float $hours, ?string $nfpName): string
    {
        return $this->firstName($name).' is a Force4Good! Giving '.$this->hoursLabel($hours).' to help '.$this->nfpLabel($nfpName);
    }

    public function text(string $caption, string $url, ?string $nfpWebsite = null): string
    {
        $lines = [$caption];

        if (filled($nfpWebsite)) {
            $lines[] = $nfpWebsite;
        }

        $lines[] = $url;

        return implode("\n", $lines);
    }

    /**
     * @return array{linkedin: string, instagram: string, facebook: string, x: string, whatsapp: string}
     */
    public function platformUrls(string $text, string $url): array
    {
        $encodedText = rawurlencode($text);
        $linkedinText = preg_replace('/'.preg_quote($url, '/').'$/', '', $text) ?? $text;
        $encodedUrl = rawurlencode($url);

        return [
            'linkedin' => 'https://www.linkedin.com/sharing/share-offsite/?url='.$encodedUrl.'&text='.rawurlencode($linkedinText),
            'instagram' => 'https://www.instagram.com/',
            'facebook' => 'https://www.facebook.com/sharer.php?u='.$encodedUrl.'&quote='.$encodedText,
            'x' => 'https://twitter.com/intent/tweet?text='.$encodedText,
            'whatsapp' => 'https://wa.me/?text='.$encodedText,
        ];
    }

    /**
     * @return array{
     *     caption: string,
     *     url: string,
     *     text: string,
     *     image: string,
     *     urls: array{linkedin: string, instagram: string, facebook: string, x: string, whatsapp: string}
     * }
     */
    private function payload(?Volunteer $volunteer, float $hours, ?string $nfpName, ?Activity $activity = null, ?string $nfpWebsite = null): array
    {
        $name = $volunteer?->name ?: 'This volunteer';
        $url = $volunteer
            ? route('volunteers.show', $volunteer)
            : route('feed');
        $caption = $this->caption($name, $hours, $nfpName);
        $text = $this->text($caption, $url, $nfpWebsite);

        return [
            'caption' => $caption,
            'url' => $url,
            'text' => $text,
            'image' => $this->imageUrl($volunteer, $activity),
            'urls' => $this->platformUrls($text, $url),
        ];
    }

    private function firstName(string $name): string
    {
        $name = trim($name);
        if ($name === '') {
            return 'This volunteer';
        }

        $parts = preg_split('/\s+/', $name) ?: [];

        return $parts[0] !== '' ? $parts[0] : 'This volunteer';
    }

    private function hoursLabel(float $hours): string
    {
        if ($hours <= 0) {
            return 'time';
        }

        $formatted = $hours == floor($hours)
            ? (string) (int) $hours
            : number_format($hours, 1);
        $unit = $hours == 1.0 ? 'hour' : 'hours';

        return $formatted.' '.$unit;
    }

    private function nfpLabel(?string $nfpName): string
    {
        $nfpName = trim((string) $nfpName);

        return $nfpName !== '' ? $nfpName : 'the community';
    }

    private function imageUrl(?Volunteer $volunteer, ?Activity $activity): string
    {
        $candidates = [];

        if ($activity !== null && filled($activity->photo)) {
            $photo = (string) $activity->photo;
            $candidates[] = str_starts_with($photo, 'http://') || str_starts_with($photo, 'https://')
                ? $photo
                : asset('storage/'.$photo);
        }

        if ($volunteer !== null) {
            $candidates[] = $volunteer->photoUrl();
        }

        foreach ($candidates as $candidate) {
            if (! is_string($candidate) || $candidate === '') {
                continue;
            }

            $path = strtolower((string) parse_url($candidate, PHP_URL_PATH));
            if (str_contains($path, 'svg') || str_contains(strtolower($candidate), '.svg')) {
                continue;
            }

            return $candidate;
        }

        return asset('HiB-logo_new_small.png');
    }
}
