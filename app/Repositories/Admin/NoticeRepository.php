<?php

namespace Notice\Repositories\Admin;

use Notice\Models\Notice;
use Core\Repositories\Common\Traits\CommonRepositoryTrait;
use Core\Repositories\Common\Traits\CrudRepositoryTrait;
use Core\Repositories\Common\Traits\SearchRepositoryTrait;

class NoticeRepository
{
    use CommonRepositoryTrait, CrudRepositoryTrait, SearchRepositoryTrait;

    protected $model;

    public function __construct(Notice $model)
    {
        $this->model = $model;
    }

    public function searchable($params)
    {
        if (isset($params['name']) ? $params['name'] : '') {
            $value = $params['name'];
            $this->model = $this->model->where('title', 'like', "%$value%");
        }
        return $this;
    }
}
