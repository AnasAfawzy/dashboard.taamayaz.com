@extends('admin.layouts.app')
@section('content')
    <main class="main-wrapper">
        <div class="main-content">

            <div class="row mb-5 justify-content-center">
                <div class="col-12 col-xl-8">

                    <div class="card">
                        <div class="card-body">
                            <form method="POST" action="{{ route('admin.instructors.store') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="container">

                                    <div class="row my-4">

                                        <div class="col-md-6">

                                            <label for="name_en"
                                                class="form-label">{{ __('Instructor Name English') }}</label>
                                            <input type="text" class="form-control mb-2" name="name_en"
                                                value="{{ old('name_en') }}"
                                                placeholder="{{ __('Enter Instructor Name in English') }}">
                                            @error('name_en')
                                                <div class="text text-danger">{{ $message }}</div>
                                            @enderror

                                        </div>

                                        
                                        <div class="col-md-6">
                                            <label for="name_ar" class="form-label">{{ __('Instructor Name Arabic') }}</label>
                                            <input type="text" class="form-control mb-2" name="name_ar"
                                                value="{{ old('name_ar') }}"
                                                placeholder="{{ __('Enter Instructor Name in Arabic') }}">
                                            @error('name_ar')
                                                <div class="text text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                    </div>
                                    <div class="row my-4">
                                        <div class="col-md-6">
                                            <label for="description_en"
                                                class="form-label">{{ __('Description in English') }}</label>

                                            <textarea class="form-control mb-2" name="description_en" placeholder="{{ __('Enter Description in English') }}">{{ old('description_en') }}</textarea>
                                        </div>
                                        @error('description_en')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror
                                        <div class="col-md-6">
                                            <label for="description_ar"
                                                class="form-label">{{ __('Description in Arabic') }}</label>

                                            <textarea class="form-control mb-2" name="description_ar" placeholder="{{ __('Enter Description in Arabic') }}">{{ old('description_ar') }}</textarea>
                                            @error('description_ar')
                                                <div class="text text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row my-4">
                                        <div class="col-md-6">
                                            <label for="position_en"
                                                class="form-label">{{ __('Position in English:') }}</label>

                                            <input type="text" class="form-control mb-2" name="position_en"
                                                value="{{ old('position_en') }}"
                                                placeholder="{{ __('Enter Position in English') }}">
                                            @error('position_en')
                                                <div class="text text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label for="position_en"
                                                class="form-label">{{ __('Position in Arabic:') }}</label>

                                            <input type="text" class="form-control mb-2" name="position_ar"
                                                value="{{ old('position_ar') }}"
                                                placeholder="{{ __('Enter Position in Arabic') }}">
                                            @error('position_ar')
                                                <div class="text text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        {{-- social link --}}

                                        <div class="col-md-6 mb-2">
                                            <label for="facebook" class="form-label">{{ __('facebook') }}</label>

                                            <input type="text" class="form-control mb-2" name="facebook"
                                                value="{{ old('facebook') }}"
                                                placeholder="{{ __('Enter facebook link') }}">
                                            @error('facebook')
                                                <div class="text text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-2">
                                            <label for="twitter" class="form-label">{{ __('twitter') }}</label>

                                            <input type="text" class="form-control mb-2" name="twitter"
                                                value="{{ old('twitter') }}" placeholder="{{ __('Enter twitter link') }}">
                                            @error('twitter')
                                                <div class="text text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-2">
                                            <label for="instagram" class="form-label">{{ __('instagram') }}</label>

                                            <input type="text" class="form-control mb-2" name="instagram"
                                                value="{{ old('instagram') }}"
                                                placeholder="{{ __('Enter instagram link') }}">
                                            @error('instagram')
                                                <div class="text text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>


                                        <div class="col-md-6 mb-2">
                                            <label for="youtube" class="form-label">{{ __('youtube') }}</label>

                                            <input type="text" class="form-control mb-2" name="youtube"
                                                value="{{ old('youtube') }}" placeholder="{{ __('Enter youtube link') }}">
                                            @error('youtube')
                                                <div class="text text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-2">
                                            <label for="whatsapp" class="form-label">{{ __('whatsapp') }}</label>

                                            <input type="text" class="form-control mb-2" name="whatsapp"
                                                value="{{ old('whatsapp') }}"
                                                placeholder="{{ __('Enter whatsapp link') }}">
                                            @error('whatsapp')
                                                <div class="text text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-2">
                                            <label for="tiktok" class="form-label">{{ __('tiktok') }}</label>

                                            <input type="text" class="form-control mb-2" name="tiktok"
                                                value="{{ old('tiktok') }}" placeholder="{{ __('Enter tiktok link') }}">
                                            @error('tiktok')
                                                <div class="text text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                    </div>
                                    <div class="row my-4">
                                        <div class="col-md-6">
                                            <label for="image">{{ __('Image') }}</label>
                                            <input type="file" class="form-control" name="image">
                                            @error('image')
                                                <div class="text text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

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
