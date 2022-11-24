<?php

namespace Notice\Service;

use Notice\Models\Notice;

class MenuService
{
    public function get()
    {
        $notices = Notice::pluck('title','id')->toArray();
        return [
            [
                'collection' => $notices,
                'route' => route('api.web-menu.notices'),
                'placeholder' => 'Select Notice'
            ],
        ];
    }
}
