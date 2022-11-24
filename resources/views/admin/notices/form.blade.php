{{ Form::media($model,['button' => 'Upload Image','type' => 'image']) }}
<div class="form-row">
    <div class="form-group col-md-12">
        {{Form::lang($model,'en','title',__($package.'::form.common.title') . '(*)',true)}}
    </div>
    <div class="form-group col-md-12">
        {{ Form::label('slug',__('core::form.common.slug').' (*)') }}
        <div class="input-group mb-3">
            {{ Form::text('slug',null,[
            'class'=>'form-control' . ($errors->has('slug') ? ' is-invalid' : ""),
            'placeholder'=>__('core::form.common.slug')
            ]) }}
            @include('core::admin.layouts.components.validation',['name' => 'slug'])
        </div>
    </div>

    <div class="form-group col-12">
        {{ Form::label('link','Link') }}
        <div class="input-group mb-3">
            {!! Form::text('link',null,[
            'class'=>'form-control' . ($errors->has('link') ? ' is-invalid' : ""),
            'placeholder'=>'link',
            ]) !!}
            @include('core::admin.layouts.components.validation',['name' => 'link'])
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
        {{Form::langTextarea($model,'en','content',__($package.'::form.common.content') . '(*)')}}
    </div>
</div>
@section('nepali_fields')
    <div class="form-row">
        <div class="form-group col-md-12">
            {{Form::lang($model,'np','title',__($package.'::form.common.title') . '(*)',true)}}
        </div>
        <div class="form-group col-md-12">
            {{Form::langTextarea($model,'np','content',__($package.'::form.common.content') . '(*)')}}
        </div>
    </div>
@endsection
