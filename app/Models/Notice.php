<?php

namespace Notice\Models;

use Core\Models\BaseModel;
use Core\Models\Traits\HasMedia;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Notice extends BaseModel
{
    use HasMedia,SoftDeletes;

    protected $table = "notices";

    use HasTranslations;

    public $translatable = ['title','content'];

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

    public function image()
    {
        $image = $this->medias()->where('type','image')->first();
        if($image){
            return $image->path;
        }
        return \Avatar::create($this->name)->toBase64();
    }
}
