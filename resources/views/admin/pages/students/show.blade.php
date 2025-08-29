@extends('admin.layouts.app')

@section('content')
<main class="main-wrapper">
    <div class="main-content">
        <h5 class="mb-3">{{ __('Student Details') }}</h5>

        <div class="card mb-4">
            <div class="card-body d-flex align-items-center">
                <img src="{{ $student->image }}" alt="Student Image" class="rounded-circle me-3"
                    style="width: 70px; height: 70px; object-fit: cover;">
                <div>
                    <h6 class="mb-1">{{ $student->name }}</h6>
                    <p class="mb-0 text-muted">{{ $student->email }}</p>
                    <p class="mb-0">{{ __('Code') }}: {{ $student->code_student }}</p>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">{{ __('Enrolled Courses') }}</h6>
            </div>
            <div class="card-body">
                @if($student->courses->count())
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('Course Name') }}</th>
                                    <th>{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($student->courses as $index => $course)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $course->name_en }}</td>
                                        <td>
                                            <a href="{{ route('admin.courses.show', $course->id) }}"
                                                class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i> {{ __('View Course') }}
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">{{ __('No courses enrolled.') }}</p>
                @endif
            </div>
        </div>
    </div>
</main>
@endsection
