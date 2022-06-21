<?php

namespace Notice\Helpers;

use Notice\Models\Notice;

class NoticeHelper
{

    /**
     * @var Notice
     */
    private $model;

    public function __construct(Notice $model)
    {
        $this->model = $model;
    }

    /**
     * @param $limit
     * @return mixed
     */
    public function get($limit =null)
    {
        if($limit){
            return $this->model->orderBy('created_at','asc')->limit($limit)->get();
        }
        return $this->model->orderBy('created_at','asc')->get();
    }
}
