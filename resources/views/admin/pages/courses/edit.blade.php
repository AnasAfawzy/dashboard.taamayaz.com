@extends('admin.layouts.app')
@section('content')

    <main class="main-wrapper">
        <div class="main-content">
            <div class="row justify-content-center mb-5">
                <div class="col-12 col-xl-8">

                    <div class="card shadow rounded-4">
                        <div class="card-header bg-primary text-white rounded-top-4">
                            <h4 class="mb-0">{{__('Edit Course')}}</h4>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('admin.courses.update', $course->id) }}"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="row g-4">
                                    <!-- Course Name -->
                                    <div class="col-md-6">
                                        <label for="name_ar" class="form-label">{{__('Course Name Arabic')}}</label>
                                        <input type="text" class="form-control" name="name_ar"
                                            value="{{ $course->name_ar }}"
                                            placeholder="{__('Enter course name in arabic')}}">
                                        @error('name_ar') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="name_en" class="form-label">{{__('Course Name English')}}</label>
                                        <input type="text" class="form-control" name="name_en"
                                            value="{{ $course->name_en }}"
                                            pplaceholder="{__('Enter course name in english')}}">
                                        @error('name_en') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                                    </div>

                                    <!-- Description -->
                                    <div class="col-md-6">
                                        <label for="description_ar"
                                            class="form-label">{{__('Description in Arabic')}}</label>
                                        <textarea class="form-control" rows="4" name="description_ar" value=""
                                            placeholder="{{__('Enter description in arabic')}}">{{ $course->description_ar }}</textarea>
                                        @error('description_ar') <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="description_en"
                                            class="form-label">{{__('Description in English')}}</label>
                                        <textarea class="form-control" rows="4" name="description_en" value=""
                                            placeholder="{{__('Enter description in english')}}">{{ $course->description_en }}</textarea>
                                        @error('description_en') <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Images and Files -->
                                    <div class="col-md-6">
                                        <label for="img" class="form-label">{{__('Upload Images')}}</label>
                                        <input type="file" class="form-control" name="image[]" multiple>
                                        @error('image') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="file" class="form-label">{{__('Upload Files')}}</label>
                                        <input type="file" class="form-control" name="file[]" multiple>
                                        @error('file') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                                    </div>

                                    <!-- Links -->
                                    <div class="col-md-6">
                                        <label for="link_zoom" class="form-label">{{__(' Join Zoom Link')}}</label>
                                        <input type="text" class="form-control" name="link_zoom"
                                            value="{{ $course->link_zoom }}" placeholder="{{__('Enter Zoom Link')}}">
                                        @error('link_zoom') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                                    </div>

                                    <!-- Links -->
                                    <div class="col-md-6">
                                        <label for="start_link_zoom" class="form-label">{{__(' Start Zoom Link')}}</label>
                                        <input type="text" class="form-control" name="start_link_zoom"
                                            value="{{ $course->start_link_zoom }}" placeholder="{{__('Enter Zoom Link')}}">
                                        @error('start_link_zoom') <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>


                                    <div class="col-md-6">
                                        <label for="status" class="form-label">{{__('Type')}}</label>
                                        <select class="form-control" name="type">
                                            <option value="">Select Type</option>
                                            <option @selected($course->type == 'free') value="free">{{__('Free')}}</option>
                                            <option @selected($course->type == 'paid') value="paid">{{__('Paid')}}</option>
                                        </select>
                                        @error('type') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                                    </div>
                                    <!-- Price & Status -->
                                    <div class="col-md-6">
                                        <label for="price" class="form-label">{{__('Course Price')}}</label>
                                        <input type="text" class="form-control" name="price" value="{{ $course->price }}"
                                            placeholder="{{__('Enter Price')}}">
                                        @error('price') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="status" class="form-label">{{__('Status')}}</label>
                                        <select class="form-control" name="status">
                                            <option value="">Select Status</option>
                                            <option @selected($course->status == 1) value="1">{{__('Active')}}</option>
                                            <option @selected($course->status == 0) value="0">{{__('Inactive')}}</option>
                                        </select>
                                        @error('status') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="status" class="form-label">{{__('Stage')}}</label>
                                        <select class="form-control" name="stage_id">
                                            <option value="">Select Status</option>
                                            @foreach ($stages as $stage)
                                                <option @selected($course->stage_id == $stage->id) value="{{ $stage->id }}">
                                                    {{ $stage->{'name_' . app()->getLocale()} }}
                                                </option>
                                            @endforeach


                                        </select>
                                        @error('stage_id') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="status" class="form-label">{{__('grade')}}</label>
                                        <select class="form-control" name="grade_id">
                                            <option value="">{{__('Select Status')}}</option>
                                            @foreach ($grades as $grade)
                                                <option @selected($course->grade_id == $grade->id) value="{{ $grade->id }}">
                                                    {{ $grade->{'name_' . app()->getLocale()} }}
                                                </option>
                                            @endforeach


                                        </select>
                                        @error('grade_id') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                                    </div>

                                    <!-- Videos -->
                                    <!--@php $videos = is_array($course->video) ? $course->video : json_decode($course->video, true); @endphp-->

                                    <!--@foreach ($videos as $index => $video)-->
                                    <!--    <div class="d-flex mb-2 align-items-center">-->
                                    <!--        <input type="text" class="form-control me-2" name="video[]" value="{{ $video }}" placeholder="Enter iframe link">-->
                                    <!--        <button type="button" class="btn btn-success me-1" onclick="addLinkInput(this)">+</button>-->
                                    <!--        <button type="button" class="btn btn-danger" onclick="removeLinkInput(this)">−</button>-->
                                    <!--    </div>-->
                                    <!--@endforeach-->

                                    <!--@if(empty($videos))-->
                                    <!--    <div class="d-flex mb-2 align-items-center">-->
                                    <!--        <input type="text" class="form-control me-2" name="video[]" placeholder="Enter iframe link">-->
                                    <!--        <button type="button" class="btn btn-success me-1" onclick="addLinkInput(this)">+</button>-->
                                    <!--        <button type="button" class="btn btn-danger" onclick="removeLinkInput(this)">−</button>-->
                                    <!--    </div>-->
                                    <!--@endif-->


                                    <!-- Videos -->
                                    @php 
                                        $videos = is_array($course->video) ? $course->video : json_decode($course->video, true); 
                                    @endphp
                                <div id="linkInputs">
                                    @foreach ($videos as $index => $video)
                                        <div class="d-flex mb-2 align-items-center">
                                            <input type="text" class="form-control me-2" name="video[]" value="{{ $video }}"
                                                placeholder="{{__('Enter iframe link')}}">
                                            <button type="button" class="btn btn-success me-1"
                                                onclick="addLinkInput(this)">+</button>
                                            <button type="button" class="btn btn-danger"
                                                    onclick="removeLinkInput(this)">−</button>
                                                </div>
                                    @endforeach
                                    @if(empty($videos))
                                        <div class="d-flex mb-2 align-items-center">
                                            <input type="text" class="form-control me-2" name="video[]"
                                            placeholder="{{__('Enter iframe link')}}">
                                            <button type="button" class="btn btn-success me-1"
                                                onclick="addLinkInput(this)">+</button>
                                            <button type="button" class="btn btn-danger"
                                                    onclick="removeLinkInput(this)">−</button>
                                            </div>
                                    @endif
                                        </div>



                                    <div class="col-md-12">
                                        <label for="instructor_id" class="form-label">{{__('Select Instructors')}}</label>
                                    <select name="instructor_id[]" class="form-control"
                                               >
                                        @foreach($instructors as $instructor)
                                            <option @selected(in_array($instructor->id, $course->instructors->pluck('id')->toArray()))
                                                    value="{{ $instructor->id }}">
                                                    {{ $instructor->{'name_' . app()->getLocale()} }}</option>
                                        @endforeach
                                    </select>
                                        @error('instructor_id')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                        </div>
                                </div>
                                <div class="text-center mt-4">
                                    <button type="submit" class="btn btn-success px-5 py-2">{{__('Edit Course')}}</button>
                                </div>
                            </form>
                            </div>
                    </div>
                </div>
            </div>
            </div>
        </main>

@endsection

<script>
    function addLinkInput(button) {
        const parentDiv = button.closest('.d-flex');
        const container = document.getElementById('linkInputs');

        const newDiv = document.createElement('div');
        newDiv.className = 'd-flex mb-2 align-items-center';

        const input = document.createElement('input');
        input.type = 'text';
        input.name = 'video[]';
        input.placeholder = '{{__('Enter Link Iframe')}}';
        input.className = 'form-control me-2';

        const addBtn = document.createElement('button');
        addBtn.type = 'button';
        addBtn.className = 'btn btn-success me-1';
        addBtn.innerText = '+';
        addBtn.onclick = function () {
            addLinkInput(this);
        };

        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'btn btn-danger';
        removeBtn.innerText = '−';
        removeBtn.onclick = function () {
            removeLinkInput(this);
        };

        newDiv.appendChild(input);
        newDiv.appendChild(addBtn);
        newDiv.appendChild(removeBtn);


        container.insertBefore(newDiv, parentDiv.nextSibling);
    }

    function removeLinkInput(button) {
        const container = document.getElementById('linkInputs');
        const allRows = container.querySelectorAll('.d-flex');

        if (allRows.length > 1) {
            const parentDiv = button.closest('.d-flex');
            parentDiv.remove();
        } else {
            alert("لا يمكن حذف آخر خانة!");
        }
    }
</script>