<?php

namespace Notice\Helpers;

use Carbon\Carbon;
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
    public function get($limit = null)
    {
        if ($limit) {
            return $this->model->orderBy('created_at', 'asc')->limit($limit)->get();
        }
        return $this->model->orderBy('created_at', 'asc')->get();
    }


    public function getPopup($limit = null)
    {
        $end_date_null = $this->model->orderBy('date', 'desc')->where('is_popup', 1)->where('end_date', null)->get();
        if ($limit) {
            $end_date_not_null = $this->model->orderBy('date', 'desc')->where('is_popup', 1)->whereDate('end_date', '>=', Carbon::now())->limit($limit)->get();
            return $end_date_null->merge($end_date_not_null);
        }

        $end_date_not_null = $this->model->orderBy('date', 'desc')->where('is_popup', 1)->whereDate('end_date', '>=', Carbon::now())->get();
        return $end_date_null->merge($end_date_not_null);
    }
}
