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
            'show' => [
                'permission' => $this->permissions['index'],
                'route' => "admin.$this->route.show",
                'icon' => 'bi bi-eye',
                'placeholder' => 'Show'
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
            'title' => 'array',
            'title.en' => 'required|max:255|string',
            'title.np' => 'nullable|max:255|string',
            'slug' => 'required|max:255|string',
            'content' => 'array|required',
            'content.np' => 'string|nullable',
            'content.en' => 'string|nullable',
            'date' => 'required|date',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'is_scrollable' => 'required|boolean',
            'is_popup' => 'required|boolean',
        ],
        'update' => [
            'title' => 'array',
            'title.en' => 'required|max:255|string',
            'title.np' => 'nullable|max:255|string',
            'slug' => 'required|max:255|string',
            'content' => 'array|required',
            'content.np' => 'string|nullable',
            'content.en' => 'string|nullable',
            'date' => 'required|date',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'is_scrollable' => 'required|boolean',
            'is_popup' => 'required|boolean',
        ]
    ];

    public function is_scrollable($model)
    {
       return config('notice.dropdown.yes_no.' . $model->is_scrollable);
    }

    public function is_popup($model)
    {
        return config('notice.dropdown.yes_no.' . $model->is_popup);
    }

    public function status($model)
    {
        return view('core::admin.layouts.components.status', ['model' => $model]);
    }

}
