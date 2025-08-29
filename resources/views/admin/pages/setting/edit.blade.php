@extends('admin.layouts.app')
@section('content')
    <main class="main-wrapper">
        <div class="main-content">

            <div class="row mb-5 justify-content-center">
                <div class="col-12 col-xl-8">

                    <div class="card">
                        <div class="card-body">
                            <form method="POST" action="{{ route('admin.setting.update') }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="container">

                                    <div class="row my-4">

                                        <div class="col-md-6">

                                            <label for="description_en"
                                                class="form-label">{{ __('Description in English') }}</label>
                                            <input type="text" class="form-control mb-2" name="description_en"
                                                value="{{ $setting->description_en ?? '' }}"
                                                placeholder="{{ __('Enter Description in English') }}">

                                        </div>
                                        @error('description_en')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="description_ar"
                                                class="form-label">{{ __('Description in Arabic') }}</label>
                                            <input type="text" class="form-control mb-2" name="description_ar"
                                                value="{{ $setting->description_ar ?? '' }}"
                                                placeholder="{{ __('Enter Description in Arabic') }}">
                                        </div>
                                        @error('description_ar')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="twitter" class="form-label">{{ __('Enter twitter link') }}</label>
                                            <input type="text" class="form-control mb-2" name="twitter"
                                                value="{{ $setting->twitter ?? '' }}" placeholder="{{ __('twitter') }}">
                                        </div>
                                        @error('twitter')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="facebook"
                                                class="form-label">{{ __('Enter facebook link') }}</label>
                                            <input type="text" class="form-control mb-2" name="facebook"
                                                value="{{ $setting->facebook ?? '' }}" placeholder="{{ __('facebook') }}">
                                        </div>
                                        @error('facebook')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="youtube" class="form-label">{{ __('Enter youtube link') }}</label>

                                            <input type="text" class="form-control mb-2" name="youtube"
                                                value="{{ $setting->youtube ?? '' }}" placeholder="{{ __('youtube') }}">
                                        </div>
                                        @error('youtube')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="tiktok" class="form-label">{{ __('Enter tiktok link') }}</label>

                                            <input type="text" class="form-control mb-2" name="tiktok"
                                                value="{{ $setting->tiktok ?? '' }}" placeholder="{{ __('tiktok') }}">
                                        </div>
                                        @error('tiktok')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="instagram"
                                                class="form-label">{{ __('Enter instagram link') }}</label>

                                            <input type="text" class="form-control mb-2" name="instagram"
                                                value="{{ $setting->instagram ?? '' }}"
                                                placeholder="{{ __('instagram') }}">
                                        </div>
                                        @error('instagram')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="telegram"
                                                class="form-label">{{ __('Enter telegram link') }}</label>

                                            <input type="text" class="form-control mb-2" name="telegram"
                                                value="{{ $setting->telegram ?? '' }}" placeholder="{{ __('telegram') }}">
                                        </div>
                                        @error('telegram')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="whatsapp"
                                                class="form-label">{{ __('Enter whatsapp link') }}</label>

                                            <input type="text" class="form-control mb-2" name="whatsapp"
                                                value="{{ $setting->whatsapp ?? '' }}" placeholder="{{ __('whatsapp') }}">
                                        </div>
                                        @error('whatsapp')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="snapchat"
                                                class="form-label">{{ __('Enter snapchat link') }}</label>

                                            <input type="text" class="form-control mb-2" name="snapchat"
                                                value="{{ $setting->snapchat ?? '' }}" placeholder="{{ __('snapchat') }}">
                                        </div>
                                        @error('snapchat')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="image_courses">{{ __('Image Courses') }}</label>
                                            <input type="file" class="form-control mb-2" name="image_courses"
                                                value="{{ old('image_courses') }}" placeholder="{{ __('Image') }}">
                                        </div>
                                        @error('image_courses')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <label for="image_instructors">{{ __('Image Instructors') }}</label>
                                            <input type="file" class="form-control mb-2" name="image_instructors"
                                                value="{{ old('image_instructors') }}"
                                                placeholder="{{ __('Image') }}">
                                        </div>
                                        @error('image_instructors')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                    </div>

                                    <div class="col-md-6">
                                        <label for="image_about_us">{{ __('Image About Us') }}</label>
                                        <input type="file" class="form-control mb-2" name="image_about_us"
                                            value="{{ old('image_about_us') }}" placeholder="{{ __('Image') }}">
                                    </div>
                                    @error('image_about_us')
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
