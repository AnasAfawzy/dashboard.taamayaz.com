@extends('admin.layouts.app')

@section('content')
<main class="main-wrapper">
    <div class="main-content">
        <h5 class="mb-4">{{ __('Father Details') }}</h5>

        <div class="card mb-4">
            <div class="card-body">
                <h6>{{ $father->name }}</h6>
                <p class="text-muted">{{ $father->email }}</p>
                <p>{{ __('count children') }}: {{ count($father->children) }}</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h6>{{ __('Children & Their Courses') }}</h6>
            </div>
            <div class="card-body">
                @forelse($father->children as $child)
                    <div class="mb-4 border p-3 rounded">
                        <h6 class="mb-1">{{ $child->name }} ({{ $child->email }})</h6>
                        <p class="mb-2">{{ __('Code') }}: {{ $child->code_student }}</p>

                        @if($child->courses->count())
                            <ul class="list-group">
                                @foreach($child->courses as $course)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <td>{{ $course->{'name_' . app()->getLocale()} }}</td>
                                        <a href="{{ route('admin.courses.show', $course->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> {{ __('View Course') }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted">{{ __('No courses enrolled.') }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-muted">{{ __('No children found for this father.') }}</p>
                @endforelse
            </div>
        </div>
    </div>
</main>
@endsection
