{{ Form::open(['url' => url()->current(),'method' => 'GET']) }}
<div class="container">
    <div class="row">
        <div class="form-group col-md-4 mb-2">
            {{ Form::text('name',$params['name'] ?? null,
            ['class' => 'form-control','placeholder'=>__('cms::register.Notice Title')])
            }}
        </div>

        <div class="form-group col-md-6 mb-2">
            {{ Form::submit(__('cms::setting.cms.Search'),['class' => 'btn btn-success' ]) }}
            <a href="{{ route(Request::route()->getName()) }}"
                class="btn btn-info">{{ __('cms::setting.cms.Refresh') }}
            </a>
        </div>
    </div>
</div>
{{ Form::close() }}
