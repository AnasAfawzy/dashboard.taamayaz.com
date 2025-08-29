@extends('admin.layouts.app')
@section('content')

    <main class="main-wrapper">
        <div class="main-content">
            <div class="row justify-content-center mb-5">
                <div class="col-12 col-xl-8">
                    <div class="card shadow rounded-4">
                        <div class="card-header bg-primary text-white rounded-top-4">
                            <h4 class="mb-0">{{__('Course Details')}}</h4>
                        </div>
                        <div class="card-body">
                            <div class="row g-4">

                                <div class="col-md-6">
                                    <strong>{{__('Course Name in Arabic:')}}</strong>
                                    <p>{{ $course->name_ar }}</p>
                                </div>

                                <div class="col-md-6">
                                    <strong>{{__('Course Name in English:')}}</strong>
                                    <p>{{ $course->name_en }}</p>
                                </div>

                                <div class="col-md-6">
                                    <strong>{{__('Description in Arabic:')}}</strong>
                                    <p>{{ $course->description_ar }}</p>
                                </div>

                                <div class="col-md-6">
                                    <strong>{{__('Description in English:')}}</strong>
                                    <p>{{ $course->description_en }}</p>
                                </div>

                                <div class="col-md-6">
                                    <strong>{{__('Join Zoom Link:')}}</strong>
                                    <p><a href="{{ $course->link_zoom }}" target="_blank">{{ $course->link_zoom }}</a></p>
                                </div>

                                <div class="col-md-6">
                                    <strong>{{(__('Start Zoom Link:'))}}</strong>
                                    <p><a href="{{ $course->start_link_zoom }}"
                                            target="_blank">{{ $course->start_link_zoom }}</a></p>
                                </div>

                                <div class="col-md-6">
                                    <strong>{{__('Iframe Video:')}}</strong>
                                    <p>{!! $course->video !!}</p>
                                </div>

                                <div class="col-md-6">
                                    <strong>{{__('Price:')}}</strong>
                                    <p>{{ $course->price }}</p>
                                </div>

                                <div class="col-md-6">
                                    <strong>{{__('Status:')}}</strong>
                                    <p>
                                        @if($course->status)
                                            <span class="badge bg-success">{{__('Active')}}</span>
                                        @else
                                            <span class="badge bg-danger">{{__('Inactive')}}</span>
                                        @endif
                                    </p>
                                </div>

                                <div class="col-md-6">
                                    <strong>{{__('Stage:')}}</strong>
                                    <p>{{ $course->stage?->name_en }}</p>
                                </div>

                                <div class="col-md-6">
                                    <strong>{{__('Grade:')}}</strong>
                                    <p>{{ $course->grade?->name_en }}</p>
                                </div>

                                <div class="col-md-12">
                                    <strong>{{__('Instructor(s):')}}</strong>
                                    <ul>
                                        @foreach($course->instructors as $instructor)
                                            <li>{{ $instructor->name_en }}</li>
                                        @endforeach
                                    </ul>
                                </div>

                                <div class="col-md-12">
                                    <strong>{{__('Images:')}}</strong>
                                    <div class="d-flex flex-wrap gap-2">
                                        @php
                                            $images = json_decode($course->image, true);
                                        @endphp

                                        @if(is_array($images))
                                            @foreach ($images as $img)
                                                <img src="{{ asset($img) }}" alt="Image" width="120" class="rounded border">
                                            @endforeach
                                        @else
                                            <p>{{__('No images available.')}}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <strong>{{__('Files:')}}</strong>
                                    <ul>
                                        @php
                                            $files = json_decode($course->file, true);
                                        @endphp

                                        @if(is_array($files))
                                            @foreach ($files as $fil)
                                                <li><a href="{{ asset($fil) }}" target="_blank">{{ basename($fil) }}</a></li>
                                            @endforeach
                                        @else
                                            <p>{{__('No files available.')}}</p>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

@endsection