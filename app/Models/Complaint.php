<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Complaint extends Model
{
    use HasFactory;

    public const STATUSES = ['Pending', 'In Progress', 'Resolved'];

    public const CATEGORIES = ['Technical', 'Academic', 'Administration', 'Other'];

    public const PRIORITIES = ['Low', 'Medium', 'High'];

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'category',
        'status',
        'priority',
        'attachment',
        'admin_remark',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
