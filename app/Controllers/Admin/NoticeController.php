<?php

namespace Notice\Controllers\Admin;

use Core\Controllers\Traits\CrudTrait;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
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

    public function show($id,Request $request)
    {
        $model = $this->model->find($id);
        $this->checkPermission($this->ui->getPermission('index'));
        $params = $request->query();
        $form = "$this->package::$this->dir.$this->view.form";
        $breadcrumbs = $this->generateBreadCrumbs($params,'show');
        $view = "$this->package::$this->dir/$this->view/show";
        return view($view, [
            'ui' => $this->ui,
            'model' => $model,
            'form' => $form,
            'params' => $params,
            'title' => $this->title,
            'package' => $this->package,
            'breadcrumbs' => $breadcrumbs
        ]);
    }
}
