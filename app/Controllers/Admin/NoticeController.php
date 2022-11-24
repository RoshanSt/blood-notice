<?php

namespace Notice\Controllers\Admin;

use Core\Controllers\Traits\CrudTrait;
use App\Http\Controllers\Controller;
use Notice\Repositories\Admin\NoticeRepository;
use Notice\UI\NoticeUI;

class NoticeController extends Controller
{
    use CrudTrait;

    protected $model;

    public function __construct(NoticeRepository $model)
    {
        $this->model = $model;
        $this->ui = new NoticeUI;
        $this->view = "notices";
        $this->title = "Notices";
        $this->package = "notice";
    }
}
