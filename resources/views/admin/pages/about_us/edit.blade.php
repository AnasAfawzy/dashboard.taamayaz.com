@extends('admin.layouts.app')
@section('content')
    <main class="main-wrapper">
        <div class="main-content">

            <div class="row mb-5 justify-content-center">
                <div class="col-12 col-xl-8">

                    <div class="card">
                        <div class="card-body">
                            <form method="POST" action="{{ route('admin.about_us.update') }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="container">
                                    <div class="row my-4">
                                        <div class="col-md-6">
                                            <label for="main_title_en"
                                                class="form-label">{{__('Main title in English')}}</label>
                                            <input type="text" class="form-control mb-2" name="main_title_en"
                                                value="{{ old('main_title_en', $about->main_title_en ?? '') }}"
                                                placeholder="{{__('Enter Main title in english')}}">
                                        </div>
                                        @error('main_title_en')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="main_title_ar"
                                                class="form-label">{{__('Main title in Arabic')}}</label>
                                            <input type="text" class="form-control mb-2" name="main_title_ar"
                                                value="{{ old('main_title_ar', $about->main_title_ar ?? '') }}"
                                                placeholder="{{__('Enter Main title in arabic')}}">
                                        </div>
                                        @error('main_title_ar')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="main_description_en"
                                                class="form-label">{{__('Main Description in English')}}</label>
                                            <input type="text" class="form-control mb-2" name="main_description_en"
                                                value="{{ old('main_description_en', $about->main_description_en ?? '') }}"
                                                placeholder="{{__('Enter Main Description in english')}}">
                                        </div>
                                        @error('main_description_en')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="main_description_ar"
                                                class="form-label">{{__('Main Description in Arabic')}}</label>
                                            <input type="text" class="form-control mb-2" name="main_description_ar"
                                                value="{{ old('main_description_ar', $about->main_description_ar ?? '') }}"
                                                placeholder="{{__('Enter Main Description in arabic')}}">
                                        </div>
                                        @error('main_description_ar')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror


                                        <div class="col-md-6">
                                            <label for="title_one_en"
                                                class="form-label">{{__('Title One in English')}}</label>
                                            <input type="text" class="form-control mb-2" name="title_one_en"
                                                value="{{ old('title_one_en', $about->title_one_en ?? '') }}"
                                                placeholder="{{__('Enter title one in english')}}">
                                        </div>
                                        @error('title_one_en')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="title_one_ar"
                                                class="form-label">{{__('Title One in Arabic')}}</label>
                                            <input type="text" class="form-control mb-2" name="title_one_ar"
                                                value="{{ old('title_one_ar', $about->title_one_ar ?? '') }}"
                                                placeholder="{{__('Enter Title One in Arabic')}}">
                                        </div>
                                        @error('title_one_ar')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="description_one_en"
                                                class="form-label">{{__('Description One in English')}}</label>
                                            <input type="text" class="form-control mb-2" name="description_one_en"
                                                value="{{ old('description_one_en', $about->description_one_en ?? '') }}"
                                                placeholder="{{__('Enter Description One in English')}}">
                                        </div>
                                        @error('description_one_en')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="description_one_ar"
                                                class="form-label">{{__('Description One in Arabic')}}</label>
                                            <input type="text" class="form-control mb-2" name="description_one_ar"
                                                value="{{ old('description_one_ar', $about->description_one_ar ?? '') }}"
                                                placeholder="{{__('Enter Description One in Arabic')}}">
                                        </div>
                                        @error('description_one_ar')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="title_two_en"
                                                class="form-label">{{__('Title Two in English')}}</label>
                                            <input type="text" class="form-control mb-2" name="title_two_en"
                                                value="{{ old('title_two_en', $about->title_two_en ?? '') }}"
                                                placeholder="{{__('Enter title two in english')}}">
                                        </div>
                                        @error('title_two_en')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="title_two_ar"
                                                class="form-label">{{__('Title Two in Arabic')}}</label>
                                            <input type="text" class="form-control mb-2" name="title_two_ar"
                                                value="{{ old('title_two_ar', $about->title_two_ar ?? '') }}"
                                                placeholder="{{__('Enter title two in arabic')}}">
                                        </div>
                                        @error('title_two_ar')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="description_two_en"
                                                class="form-label">{{__('Description Two in English')}}</label>
                                            <input type="text" class="form-control mb-2" name="description_two_en"
                                                value="{{ old('description_two_en', $about->description_two_en ?? '') }}"
                                                placeholder="{{__('Enter description two in english')}}">
                                        </div>
                                        @error('description_two_en')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="description_two_ar"
                                                class="form-label">{{__('Description Two in Arabic')}}</label>
                                            <input type="text" class="form-control mb-2" name="description_two_ar"
                                                value="{{ old('description_two_ar', $about->description_two_ar ?? '') }}"
                                                placeholder="{{__('Enter description two in arabic')}}">
                                        </div>
                                        @error('description_two_ar')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror


                                        <div class="col-md-6">
                                            <label for="title_three_en"
                                                class="form-label">{{__('Title Three in English')}}</label>
                                            <input type="text" class="form-control mb-2" name="title_three_en"
                                                value="{{ old('title_three_en', $about->title_three_en ?? '') }}"
                                                placeholder="{{__('Enter title three in english')}}">
                                        </div>
                                        @error('title_three_en')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="title_three_ar"
                                                class="form-label">{{__('Title Three in Arabic')}}</label>
                                            <input type="text" class="form-control mb-2" name="title_three_ar"
                                                value="{{ old('title_three_ar', $about->title_three_ar ?? '') }}"
                                                placeholder="{{__('Enter title three in arabic')}}">
                                        </div>
                                        @error('title_three_ar')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="description_three_en"
                                                class="form-label">{{__('Description Three in English')}}</label>
                                            <input type="text" class="form-control mb-2" name="description_three_en"
                                                value="{{ old('description_three_en', $about->description_three_en ?? '') }}"
                                                placeholder="{{__('Enetr description three in english')}}">
                                        </div>
                                        @error('description_three_en')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="description_three_ar"
                                                class="form-label">{{__('Description Three in Arabic')}}</label>
                                            <input type="text" class="form-control mb-2" name="description_three_ar"
                                                value="{{ old('description_three_ar', $about->description_three_ar ?? '') }}"
                                                placeholder="{{__('Enetr description three in arabic')}}">
                                        </div>
                                        @error('description_three_ar')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror




                                        <div class="col-md-6">
                                            <label for="title_four_en"
                                                class="form-label">{{__('Title Four in English')}}</label>
                                            <input type="text" class="form-control mb-2" name="title_four_en"
                                                value="{{ old('title_four_en', $about->title_four_en ?? '') }}"
                                                placeholder="{{__('Enter title four in english')}}">
                                        </div>
                                        @error('title_four_en')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="title_four_ar"
                                                class="form-label">{{__('Title Four in Arabic')}}</label>
                                            <input type="text" class="form-control mb-2" name="title_four_ar"
                                                value="{{ old('title_four_ar', $about->title_four_ar ?? '') }}"
                                                placeholder="{{__('Enetr title four in arabic')}}">
                                        </div>
                                        @error('title_four_ar')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="description_four_en"
                                                class="form-label">{{__('Description Four in English')}}</label>
                                            <input type="text" class="form-control mb-2" name="description_four_en"
                                                value="{{ old('description_four_en', $about->description_four_en ?? '') }}"
                                                placeholder="{{__('Enetr description four in english')}}">
                                        </div>
                                        @error('description_four_en')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="description_four_ar"
                                                class="form-label">{{__('Description Four in Arabic')}}</label>
                                            <input type="text" class="form-control mb-2" name="description_four_ar"
                                                value="{{ old('description_four_ar', $about->description_four_ar ?? '') }}"
                                                placeholder="{{__('Enetr description four in arabic')}}">
                                        </div>
                                        @error('description_four_ar')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror
                                        <div class="col-md-6">
                                            <label for="logo">{{__('logo')}}</label>
                                            <input type="file" class="form-control mb-2" name="logo"
                                                value="{{ old('logo') }}" placeholder="{{__('logo')}}">
                                        </div>
                                        @error('logo')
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