@extends('admin.layouts.app')
@section('content')
    <main class="main-wrapper">
        <div class="main-content">
            <div class="row mb-5 justify-content-center">
                <div class="col-12 col-xl-8">
                    <div class="card">
                        <div class="card-body">
                            <form method="POST" action="{{ route('admin.header.update') }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="container">
                                    <div class="row my-4">
                                        <div class="col-md-6">
                                            <label for="main_title_en"
                                                class="form-label">{{__('Main title in English')}}</label>
                                            <input type="text" class="form-control mb-2" name="main_title_en"
                                                value="{{$headers->main_title_en ?? ''}}"
                                                placeholder="{{__('Enter Main title in english')}}">
                                        </div>
                                        @error('main_title_en')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="main_title_ar"
                                                class="form-label">{{__('Main title in Arabic')}}</label>
                                            <input type="text" class="form-control mb-2" name="main_title_ar"
                                                value="{{$headers->main_title_ar ?? ''}}"
                                                placeholder="{{__('Enter Main title in arabic')}}">
                                        </div>
                                        @error('main_title_ar')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="description_en"
                                                class="form-label">{{__('Description in English')}}</label>
                                            <input type="text" class="form-control mb-2" name="description_en"
                                                value="{{$headers->description_en ?? ''}}"
                                                placeholder="{{__('Enter Description in English')}}">

                                        </div>
                                        @error('description_en')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="description_ar"
                                                class="form-label">{{__('Description in Arabic')}}</label>
                                            <input type="text" class="form-control mb-2" name="description_ar"
                                                value="{{$headers->description_ar ?? ''}}"
                                                placeholder="{{__('Enter Description in Arabic')}}">
                                        </div>
                                        @error('description_ar')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="image">{{__('Image')}}</label>
                                            <input type="file" class="form-control mb-2" name="image"
                                                value="{{ old('image') }}" placeholder="{{__('Image')}}">
                                        </div>
                                        @error('image')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary w-100">{{ __('Add') }}</button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>
@endsection