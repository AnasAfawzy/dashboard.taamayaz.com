@extends('admin.layouts.app')
@section('content')
    <main class="main-wrapper">
        <div class="main-content">

            <div class="row mb-5 justify-content-center">
                <div class="col-12 col-xl-8">

                    <div class="card">
                        <div class="card-body">
                            <form method="POST" action="{{ route('admin.instructors.update', $instructor->id) }}"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="container">

                                    <div class="row my-4">

                                        <div class="col-md-6">


                                            <input type="text" class="form-control mb-2" name="name_en"
                                                value="{{ $instructor->name_en }}"
                                                placeholder="{{ __('Enter Instructor Name in English') }}">

                                        </div>
                                        @error('name_en')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="col-md-6">
                                            <input type="text" class="form-control mb-2" name="name_ar"
                                                value="{{ $instructor->name_ar }}"
                                                placeholder="{{ __('Enter Instructor Name in Arabic') }}">
                                        </div>
                                        @error('name_ar')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="row my-4">
                                        <div class="col-md-6">
                                            <textarea class="form-control mb-2" name="description_en" placeholder="{{ __('Description in English') }}">{{ $instructor->description_en }}</textarea>

                                        </div>
                                        @error('description_en')
                                            <div class="text text-danger">{{ $message }}</div>
                                        @enderror
                                        <div class="col-md-6">

                                            <textarea class="form-control mb-2" name="description_ar" placeholder="{{ __('Description in Arabic') }}">{{ $instructor->description_ar }}</textarea>
                                            @error('description_ar')
                                                <div class="text text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row my-4">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control mb-2" name="position_en"
                                                value="{{ $instructor->position_en }}"
                                                placeholder="{{ __('Enter Position in English') }}">
                                            @error('position_en')
                                                <div class="text text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control mb-2" name="position_ar"
                                                value="{{ $instructor->position_ar }}"
                                                placeholder="{{ __('Enter Position in Arabic') }}">
                                            @error('position_ar')
                                                <div class="text text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <input type="text" class="form-control mb-2" name="facebook"
                                                value="{{ $instructor->facebook }}"
                                                placeholder="{{ __('Enter facebook link') }}">
                                            @error('facebook')
                                                <div class="text text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control mb-2" name="twitter"
                                                value="{{ $instructor->twitter }}"
                                                placeholder="{{ __('Enter twitter link') }}">
                                            @error('twitter')
                                                <div class="text text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <input type="text" class="form-control mb-2" name="instagram"
                                                value="{{ $instructor->instagram }}"
                                                placeholder="{{ __('Enter instagram link') }}">
                                            @error('instagram')
                                                <div class="text text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <input type="text" class="form-control mb-2" name="youtube"
                                                value="{{ $instructor->youtube }}"
                                                placeholder="{{ __('Enter youtube link') }}">
                                            @error('youtube')
                                                <div class="text text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <input type="text" class="form-control mb-2" name="whatsapp"
                                                value="{{ $instructor->whatsapp }}"
                                                placeholder="{{ __('Enter whatsapp link') }}">
                                            @error('whatsapp')
                                                <div class="text text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <input type="text" class="form-control mb-2" name="tiktok"
                                                value="{{ $instructor->tiktok }}"
                                                placeholder="{{ __('Enter tiktok link') }}">
                                            @error('tiktok')
                                                <div class="text text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                    </div>
                                    <div class="row my-4">
                                        <div class="col-md-6">
                                            <input type="file" class="form-control mb-2" name="image">
                                            @error('image')
                                                <div class="text text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                    </div>

                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary w-100">{{ __('Edit') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>



        </div>
    </main>
@endsection
