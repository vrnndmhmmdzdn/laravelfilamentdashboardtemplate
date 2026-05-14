<?php

namespace Modules\Invitation\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvitationGallery extends Model
{
    protected $fillable = [
        'invitation_id',
        'image_path',
        'caption',
        'description',
        'sort_order',
        'is_active',
    ];

    /**
     * Get the invitation this gallery belongs to
     */
    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }
}
