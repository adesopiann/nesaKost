<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BranchImage extends Model
{
    protected $table = 'branch_images';

    protected $fillable = [
        'branch_dorm_id',
        'image_path',
        'is_primary',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    public function branchDorm(): BelongsTo
    {
        return $this->belongsTo(BranchDorm::class, 'branch_dorm_id');
    }
}
