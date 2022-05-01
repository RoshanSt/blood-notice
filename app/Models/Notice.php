<?php 

namespace Notice\Models;

use Core\Models\BaseModel;
use Core\Models\Traits\HasMedia;

class Notice extends BaseModel
{   
    use HasMedia;
    
    protected $table = "notices";

    protected $fillable = [
        'notice_title',
        'notice_date',
        'notice_image',
        'notice_details',
        'is_scrollable',
        'is_popup',
        'status',
    ];
}