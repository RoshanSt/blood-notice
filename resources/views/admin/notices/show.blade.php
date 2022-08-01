@extends('core::admin.layouts.default')
@section('content')
    @include('core::admin.layouts.partials.breadcrumb')
    @include('core::admin.layouts.components.alerts')
    <div class="row">
        <div class="col-12 col-lg-12">
            <div class="card shadow-sm border-0 overflow-hidden">
                <div class="card-body">
                    <div class="profile-avatar text-center">
                        <img src="{{$model->image()}}" class="shadow"  alt="">
                    </div>
                    <div class="text-center mt-4">
                        <h4 class="mb-1">{{ $model->title }}</h4>
                        <p class="mb-0 text-secondary">{{ $model->date }}</p>
                    </div>
                    <hr>
                    <div class="text-start">
                        <div class="about-container">
                            {!!  $model->content !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
