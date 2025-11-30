<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Scan extends Model
{
    protected $fillable = [
        'scan_id',
        'target_url',
        'status',
        'total_vulnerabilities',
        'critical_count',
        'high_count',
        'medium_count',
        'low_count',
        'error_message',
    ];

    public function vulnerabilities(): HasMany
    {
        return $this->hasMany(Vulnerability::class);
    }
}
