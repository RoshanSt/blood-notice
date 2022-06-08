<?php

namespace Notice\UI;

use Core\UI\BaseUI;

class NoticeUI extends BaseUI
{
    public $route = 'notices';

    public $title = "Notices";

    public $columns = [
        'title' => 'Title',
        'date' => "Date",
        'is_scrollable' => "Is Scrollable ?",
        'is_popup' => "Is Popup ?",
        'status' => 'Status'
    ];

    public $permissions = [
        'index' => 'Manage Notices',
        'create' => 'Create Notices',
        'edit' => 'Edit Notices',
        'store' => 'Create Notices',
        'update' => 'Edit Notices',
        'destroy' => 'Delete Notices',
        'status' => 'Edit Notices'
    ];

    public $with = [];

    public function getActions()
    {
        return [
            'status' => [
                'permission' => $this->permissions['edit'],
                'route' => "admin.$this->route.status",
            ],
            'edit' => [
                'icon' => 'bi bi-pencil-square',
                'permission' => $this->permissions['edit'],
                'route' => "admin.$this->route.edit",
            ],
            'delete' => [
                'permission' => $this->permissions['destroy'],
                'route' => "admin.$this->route.destroy",
            ],

        ];
    }

    public function createAction()
    {
        return [
            'permission' => $this->permissions['create'],
            'route' => "admin.$this->route.create"
        ];
    }

    public $rules = [
        'store' => [
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
            'date' => 'required|date',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'content' => 'string|nullable',
            'is_scrollable' => 'required|boolean',
            'is_popup' => 'required|boolean',
        ],
        'update' => [
            'notice_title' => 'required|string|max:255',
            'notice_date' => 'required|date',
            'notice_image' => 'nullable|string|max:255',
            'notice_details' => 'string|nullable',
            'is_scrollable' => 'required|boolean',
            'is_popup' => 'required|boolean',
            'status' => 'required|boolean',

        ]
    ];

     public function is_scrollable($model)
    {
       return $model->is_scrollable ? "Yes" :"No";
    }

    public function is_popup($model)
    {
       return $model->is_popup ? "Yes" :"No";
    }


    public function notice_image($model)
    {
       return $model->image() ? "<img style='width:50px' src=".$model->image()->path.">" :"No image" ;
    }

    public function status($model)
    {
        return view('core::admin.layouts.components.status', ['model' => $model]);
    }

}
