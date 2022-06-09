{{ Form::media($model,['button' => 'Upload Image','type' => 'image']) }}
<div class="form-row">
   <div class="form-group col-md-12">
       {{ Form::label('title',__($package.'::form.common.title'). ' (*)') }}
       <div class="input-group mb-3">
           {{ Form::text('title',null,[
                    'class'=>'form-control' . ($errors->has('title') ? ' is-invalid' : ""),
                    'placeholder'=>'Notice title',
                    'data-slug' => '#slug'
            ]) }}
           @include('core::admin.layouts.components.validation',['name' => 'title'])
       </div>
   </div>
    <div class="form-group col-md-12">
        {{ Form::Label('slug',__($package.'::form.common.slug'). ' (*)') }}
        <div class="input-group mb-3">
            {{ Form::text('slug',null,[
            'class'=>'form-control' . ($errors->has('slug') ? ' is-invalid' : ""),
            'placeholder'=>'Slug',
            ]) }}
            @include('core::admin.layouts.components.validation',['name' => 'slug'])
        </div>
    </div>
   <div class="row">
        <div class="form-group col-md-4">
            {{ Form::label('date',__($package.'::form.common.date'). ' (*)') }}
            <div class="input-group mb-3">
                {{ Form::date('date',null,['class'=>'form-control' . ($errors->has('date') ? ' is-invalid' : ""),'placeholder'=>'date']) }}
                @include('core::admin.layouts.components.validation',['name' => 'date'])
            </div>
        </div>
       <div class="form-group col-md-4">
           {{ Form::label('start_date',__($package.'::form.common.start_date')) }}
           <div class="input-group mb-3">
               {{ Form::date('start_date',null,['class'=>'form-control' . ($errors->has('start_date') ? ' is-invalid' : ""),'placeholder'=>'date']) }}
               @include('core::admin.layouts.components.validation',['name' => 'start_date'])
           </div>
       </div>
       <div class="form-group col-md-4">
           {{ Form::label('end_date',__($package.'::form.common.end_date')) }}
           <div class="input-group mb-3">
               {{ Form::date('end_date',null,['class'=>'form-control' . ($errors->has('end_date') ? ' is-invalid' : ""),'placeholder'=>'date']) }}
               @include('core::admin.layouts.components.validation',['name' => 'end_date'])
           </div>
       </div>
   </div>
    <div class="row">
        <div class="form-group col-md-6">
            {{ Form::label('is_scrollable',__($package.'::form.common.is_scrollable'). ' (*)') }}
            <div class="input-group mb-3">
                {{ Form::select('is_scrollable',config('notice.dropdown.yes_no'),$model->is_scrollable ?? '0',[
                'class'=>'form-control' . ($errors->has('is_scrollable') ? ' is-invalid' : ""),
                ]) }}
                @include('core::admin.layouts.components.validation',['name' => 'is_scrollable'])
            </div>
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('is_popup',__($package.'::form.common.is_popup'). ' (*)') }}
            <div class="input-group mb-3">
                {{ Form::select('is_popup',config('notice.dropdown.yes_no'),$model->is_popup ?? '0',[
                'class'=>'form-control' . ($errors->has('is_popup') ? ' is-invalid' : ""),
                ]) }}
                @include('core::admin.layouts.components.validation',['name' => 'is_popup'])
            </div>
        </div>
    </div>
   <div class="form-group col-md-12">
       {{ Form::label('content',__($package.'::form.common.content'). ' (*)') }}
       <div class="mb-3">
           {{ Form::textarea('content',null,['class'=>'form-control editor' . ($errors->has('content') ? ' is-invalid' : "")]) }}
           @include('core::admin.layouts.components.validation',['name' => 'content'])
       </div>
   </div>
</div>
