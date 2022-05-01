{{ Form::media($model,['button' => 'Upload Image','type' => 'image']) }}
<div class="form-row">
   <div class="form-group col-md-12">
       {{ Form::label('name','Title (*)') }}
       <div class="input-group mb-3">
           {{ Form::text('notice_title',null,['class'=>'form-control' . ($errors->has('notice_title') ? ' is-invalid' : ""),'placeholder'=>'Notice title']) }}
           @include('core::admin.layouts.components.validation',['name' => 'notice_title'])
       </div>
   </div>
   <div class="row">
    <div class="form-group col-md-6">
        {{ Form::label('notice_date','Date (*)') }}
        <div class="input-group mb-3">
            {{ Form::date('notice_date',null,['class'=>'form-control' . ($errors->has('notice_date') ? ' is-invalid' : ""),'placeholder'=>'date']) }}
            @include('core::admin.layouts.components.validation',['name' => 'notice_date'])
        </div>
    </div>
   </div>

   <div class="row">
    <div class="form-group col-md-4">
        {{ Form::label('is_scrollable','Is Scrollable? (*)') }}
        <div class="input-group mb-3">
            <div class="form-check form-check-inline">
            {{ Form::radio('is_scrollable',1,['class'=>'form-control' . ($errors->has('is_scrollable') ? ' is-invalid' : "")]) }} 
            {{ Form::label('is_scrollable', 'Yes', ['class' => 'form-check-label']) }}
            {{ Form::radio('is_scrollable',0,['class'=>'form-control' . ($errors->has('is_scrollable') ? ' is-invalid' : "") ]) }} 
            {{ Form::label('is_scrollable', 'No', ['class' => 'form-check-label']) }}
            </div>
            @include('core::admin.layouts.components.validation',['name' => 'is_scrollable'])
        </div>
    </div>
    <div class="form-group col-md-4">
        {{ Form::label('is_popup','Is PopUp? (*)') }}
        <div class="input-group mb-3">
            <div class="form-check form-check-inline">
            {{ Form::radio('is_popup',1,['class'=>'form-control' . ($errors->has('is_popup') ? ' is-invalid' : "")]) }} 
            {{ Form::label('is_popup', 'Yes', ['class' => 'form-check-label']) }}
            {{ Form::radio('is_popup',0,['class'=>'form-control' . ($errors->has('is_popup') ? ' is-invalid' : "")]) }}      
            {{ Form::label('is_popup', 'No', ['class' => 'form-check-label']) }}
            </div>
            @include('core::admin.layouts.components.validation',['name' => 'is_popup'])
        </div>
    </div>
    <div class="form-group col-md-4">
        {{ Form::label('status','Status? (*)') }}
        <div class="input-group mb-3">
            <div class="form-check form-check-inline">
            {{ Form::radio('status',1,['class'=>'form-control' . ($errors->has('status') ? ' is-invalid' : "")]) }} 
            {{ Form::label('status', 'Active', ['class' => 'form-check-label']) }}
            {{ Form::radio('status',0,['class'=>'form-control' . ($errors->has('status') ? ' is-invalid' : "")]) }}      
            {{ Form::label('status', 'In Active', ['class' => 'form-check-label']) }}
            </div>
            @include('core::admin.layouts.components.validation',['name' => 'status'])
        </div>
    </div>
   </div>
  
   <div class="form-group col-md-12">
       {{ Form::label('notice_details','Details') }}
       <div class="mb-3">
           {{ Form::textarea('notice_details',null,['class'=>'form-control editor' . ($errors->has('notice_details') ? ' is-invalid' : ""),'placeholder'=>'Notice Details']) }}
           @include('core::admin.layouts.components.validation',['name' => 'details'])
       </div>
   </div>
</div>
