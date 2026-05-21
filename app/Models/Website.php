<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Website extends Model
{
    use HasFactory;

    protected $fillable = ['client_id', 'url'];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function monitorLogs(): HasMany
    {
        return $this->hasMany(MonitorLog::class);
    }

    public function latestLog(): HasMany
    {
        return $this->hasMany(MonitorLog::class)->latestOfMany('checked_at');
    }
}
