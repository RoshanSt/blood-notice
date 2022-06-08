<?php

namespace Notice\Models;

use Core\Models\BaseModel;
use Core\Models\Traits\HasMedia;

class Notice extends BaseModel
{
    use HasMedia;

    protected $table = "notices";

    protected $fillable = [
        'title',
        'slug',
        'date',
        'content',
        'is_scrollable',
        'is_popup',
        'status',
        'start_date',
        'end_date'
    ];
}
