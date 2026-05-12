<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'user_id', 'water_source_id', 'source_type',
        'concern_type', 'description', 'status',
        'reviewed_by', 'reviewed_at',
        'pinned_lat', 'pinned_lng', 'photo',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function waterSource()
    {
        return $this->belongsTo(WaterSource::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}