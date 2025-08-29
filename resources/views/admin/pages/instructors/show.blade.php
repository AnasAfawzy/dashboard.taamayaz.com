@extends('admin.layouts.app')

@section('content')
    <main class="main-wrapper">
        <div class="main-content">
            <div class="row mb-5 justify-content-center">
                <div class="col-12 col-xl-8">
                    <div class="card">
                        <div class="card-body">

                            <h3 class="mb-4 text-center">{{ $instructor->{'name_' . app()->getLocale()} }}</h3>

                            <div class="mb-3 text-center">
                                @if ($instructor->image)
                                    <img src="{{ asset($instructor->image) }}" alt="Instructor Image" class="img-thumbnail"
                                        style="max-width: 120px;">
                                @else
                                    <p>{{ __('No image uploaded') }}</p>
                                @endif
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <strong>{{ __('Description in English:') }}</strong>
                                    <p>{{ $instructor->description_en }}</p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <strong>{{ __('Description in Arabic:') }}</strong>
                                    <p>{{ $instructor->description_ar }}</p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <strong>{{ __('Position in English:') }}</strong>
                                    <p>{{ $instructor->position_en }}</p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <strong>{{ __('Position in Arabic:') }}</strong>
                                    <p>{{ $instructor->position_ar }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>{{ __('facebook') }}</strong>
                                    <p>{{ $instructor->facebook }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>{{ __('twitter') }}</strong>
                                    <p>{{ $instructor->twitter }}</p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <strong>{{ __('instagram') }}</strong>
                                    <p>{{ $instructor->instagram }}</p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <strong>{{ __('youtube') }}</strong>
                                    <p>{{ $instructor->youtube }}</p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <strong>{{ __('whatsapp') }}</strong>
                                    <p>{{ $instructor->whatsapp }}</p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <strong>{{ __('tiktok') }}</strong>
                                    <p>{{ $instructor->tiktok }}</p>
                                </div>
                            </div>


                            <hr>

                            <h5 class="mb-3">{{ __('Courses:') }}</h5>

                            @if ($instructor->courses->count())
                                <div class="row">
                                    @foreach ($instructor->courses as $course)
                                        <div class="col-md-6 mb-2">
                                            <div
                                                class="d-flex justify-content-between align-items-center border p-2 rounded">
                                                <span>{{ $course->{'name_' . app()->getLocale()} ?? 'Untitled Course' }}</span>
                                                <a href="{{ route('admin.courses.show', $course->id) }}"
                                                    class="btn btn-primary btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p>{{ __('No courses assigned.') }}</p>
                            @endif


                            <a href="{{ route('admin.instructors.index') }}"
                                class="btn btn-secondary mt-4">{{ __('Back to Instructors') }}</a>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
