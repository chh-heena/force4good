<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactEnquiry extends Model
{
    public const TYPE_ABOUT = 'about';

    public const TYPE_FEEDBACK = 'feedback';

    public const TYPE_BRAND_ENGAGEMENT = 'brand_engagement';

    public const TYPE_EMPLOYEE_ENGAGEMENT = 'employee_engagement';

    public const STATUS_NEW = 'new';

    public const STATUS_CONTACTED = 'contacted';

    public const STATUS_CONVERTED = 'converted';

    public const STATUSES = [
        self::STATUS_NEW => 'New',
        self::STATUS_CONTACTED => 'Contacted',
        self::STATUS_CONVERTED => 'Converted',
    ];

    public const FEEDBACK_STATUSES = [
        self::STATUS_NEW => 'New',
        self::STATUS_CONTACTED => 'Contacted',
    ];

    protected $fillable = [
        'name',
        'email',
        'message',
        'type',
        'status',
    ];
}
