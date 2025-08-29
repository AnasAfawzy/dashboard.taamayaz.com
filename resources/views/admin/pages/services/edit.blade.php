@extends('admin.layouts.app')
@section('content')

    <main class="main-wrapper">
        <div class="main-content">
            <div class="row justify-content-center mb-5">
                <div class="col-12 col-xl-8">

                    <div class="card shadow rounded-4">
                        <div class="card-header bg-primary text-white rounded-top-4">
                            <h4 class="mb-0">{{__('Update  Service')}}</h4>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('admin.services.update', $service->id) }}"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="row g-4">
                                    <!--  Name -->
                                    <div class="col-md-6">
                                        <label for="name_ar" class="form-label">{{__('Name Service in Arabic')}}</label>
                                        <input type="text" class="form-control" name="name_ar"
                                            value="{{ $service->name_ar }}"
                                            placeholder="{{__('Enter Name Service in Arabic')}}">
                                        @error('name_ar') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="name_en" class="form-label">{{__('Name Service in English')}}</label>
                                        <input type="text" class="form-control" name="name_en"
                                            value="{{ $service->name_en }}"
                                            placeholder="{{__('Enter Name Service in English')}}">
                                        @error('name_en') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                                    </div>

                                    <!-- Description -->
                                    <div class="col-md-6">
                                        <label for="description_ar"
                                            class="form-label">{{__('Description in Arabic')}}</label>
                                        <textarea class="form-control" rows="4" name="description_ar" value=""
                                            placeholder="{{__('Enter Description in Arabic')}}">{{ $service->description_ar }}</textarea>
                                        @error('description_ar') <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="description_en"
                                            class="form-label">{{__('Description in English')}}</label>
                                        <textarea class="form-control" rows="4" name="description_en" value=""
                                            laceholder="{{__('Enter Description in English')}}">{{ $service->description_en }}</textarea>
                                        @error('description_en') <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Images and Files -->
                                    <!--<div class="col-md-6">-->
                                    <!--    <label for="img" class="form-label">Upload Images</label>-->
                                    <!--    <input type="file" class="form-control" name="image" multiple>-->
                                    <!--    @error('image') <div class="text-danger mt-1">{{ $message }}</div> @enderror-->
                                    <!--</div>-->
                                </div>

                                <div class="text-center mt-4">
                                    <button type="submit" class="btn btn-success px-5 py-2">{{__('Edit service')}}</button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>

@endsection