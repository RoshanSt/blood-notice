<?php

namespace Notice\Models;

use Core\Models\BaseModel;
use Core\Models\Traits\HasMedia;
use Spatie\Translatable\HasTranslations;

class Notice extends BaseModel
{
    use HasMedia;

    protected $table = "notices";

    use HasTranslations;

    public $translatable = ['title','slug','content'];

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
