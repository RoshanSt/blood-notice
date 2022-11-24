<?php

namespace Notice\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Notice\Models\Notice;

class WebMenuController extends Controller
{
    public function notices(Request $request)
    {
        $id = $request->get('id');
        if($id){
            $model = Notice::find($id);
            $prefix = config('menu.notices.prefix') ?? 'notices';
            $param = config('menu.notices.param') ?? 'slug';
            return [
                'title' => $model->title,
                'title_np' => $model->getTranslation('title','np'),
                'href' => "/" . $prefix . "/" . $model->$param
            ];
        }
    }
}
