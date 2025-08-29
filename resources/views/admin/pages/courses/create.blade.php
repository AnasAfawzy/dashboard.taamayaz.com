@extends('admin.layouts.app')
@section('content')
    <main class="main-wrapper">
        <div class="main-content">
            <div class="row justify-content-center mb-5">
                <div class="col-12 col-xl-8">

                    <div class="card shadow rounded-4">
                        <div class="card-header bg-primary text-white rounded-top-4">
                            <h4 class="mb-0">{{__('Add New Course')}}</h4>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('admin.courses.store') }}" enctype="multipart/form-data">
                                @csrf

                                <div class="row g-4">
                                    <!-- Course Name -->
                                    <div class="col-md-6">
                                        <label for="name_ar" class="form-label">{{__('Course Name Arabic')}}</label>
                                        <input type="text" class="form-control" name="name_ar" value="{{ old('name_ar') }}"
                                            placeholder="{{__('Enter course name in arabic')}}">
                                        @error('name_ar')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="name_en" class="form-label">{{__('Course Name English')}}</label>
                                        <input type="text" class="form-control" name="name_en"  value="{{ old('name_en') }}"
                                            placeholder="{{__('Enter course name in english')}}">
                                        @error('name_en')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Description -->
                                    <div class="col-md-6">
                                        <label for="description_ar" class="form-label">{{__('Description in Arabic')}}</label>
                                        <textarea class="form-control" rows="4" name="description_ar"  value="{{ old('description_ar') }}" placeholder="{{__('Enter description in arabic')}}"></textarea>
                                        @error('description_ar')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="description_en" class="form-label">{{__('Description in English')}}</label>
                                        <textarea class="form-control" rows="4" name="description_en"  value="{{ old('description_en') }}" placeholder="{{__('Enter description in english')}}"></textarea>
                                        @error('description_en')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Images and Files -->
                                    <div class="col-md-6">
                                        <label for="img" class="form-label">{{__('Upload Images')}}</label>
                                        <input type="file" class="form-control" name="image[]" multiple>
                                        @error('image')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="file" class="form-label">{{__('Upload Files')}}</label>
                                        <input type="file" class="form-control" name="file[]" multiple>
                                        @error('file')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Link -->
                                    <div class="col-md-6">
                                        <label for="link_zoom" class="form-label">{{__(' Join Zoom Link')}}</label>
                                        <input type="text" class="form-control" name="link_zoom"  value="{{ old('link_zoom') }}" placeholder="{{__('Enter Zoom Link')}}">
                                        @error('link_zoom')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                     <div class="col-md-6">
                                        <label for="start_link_zoom" class="form-label">{{__('Start Zoom Link')}}</label>
                                        <input type="text" class="form-control" name="start_link_zoom"   value="{{ old('start_link_zoom') }}"  placeholder="{{__('Enter Zoom Link')}}">
                                        @error('start_link_zoom')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    


                                    <!--<div class="col-md-6">-->
                                    <!--    <label for="type" class="form-label">Type</label>-->
                                    <!--    <select class="form-control" name="type">-->
                                    <!--        <option value="">Select Status</option>-->
                                    <!--        <option   value="free">Free</option>-->
                                    <!--        <option value="paid">Paid</option>-->
                                    <!--    </select>-->
                                    <!--    @error('type')-->
                                    <!--        <div class="text-danger mt-1">{{ $message }}</div>-->
                                    <!--    @enderror-->
                                    <!--</div>-->
                                    
                                    <div class="col-md-6">
        <label for="type" class="form-label">{{__('Type')}}</label>
        <select class="form-control" name="type" >
            <option value="">{{__('Select Status')}}</option>
            <option value="free" {{ request('type') == 'free' ? 'selected' : '' }}>{{__('Free')}}</option>
            <option value="paid" {{ request('type') == 'paid' ? 'selected' : '' }}>{{__('Paid')}}</option>
        </select>
        @error('type')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
    </div>

                                    <!-- Price & Status -->
                                    <div class="col-md-6">
                                        <label for="price" class="form-label">{{__('Course Price')}}</label>
                                        <input type="text" class="form-control" name="price"  value="{{ old('price') }}" placeholder="{{__('Enter Price')}}">
                                        @error('price')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="status" class="form-label">{{__('Status')}}</label>
                                        <select class="form-control" name="status">
                                            <option value="">{{__('Select Status')}}</option>
                                            <option value="1" {{ request('status') == '1' ? 'selected' : '' }}  >{{__('Active')}}</option>
                                            <option value="0"  {{ request('status') == '0' ? 'selected' : '' }}>{{__('Inactive')}}</option>
                                        </select>
                                        @error('status')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!--<div class="col-md-6">-->
                                    <!--    <label for="status" class="form-label">stage</label>-->
                                    <!--    <select class="form-control" name="stage_id">-->
                                    <!--        <option value="">Select Status</option>-->
                                    <!--        @foreach ($stages as $stage)-->
                                    <!--            <option value="{{ $stage->id }}">-->
                                    <!--                {{ $stage->{'name_' . app()->getLocale()} }}</option>-->
                                    <!--        @endforeach-->


                                    <!--    </select>-->
                                    <!--    @error('stage_id')-->
                                    <!--        <div class="text-danger mt-1">{{ $message }}</div>-->
                                    <!--    @enderror-->
                                    <!--</div>-->
                                    
                                    <div class="col-md-6">
        <label for="stage_id" class="form-label">{{__('Stage')}}</label>
        <select class="form-control" name="stage_id" >
            <option value="">{{__('Select Status')}}</option>
            @foreach ($stages as $stage)
                <option value="{{ $stage->id }}" {{ request('stage_id') == $stage->id ? 'selected' : '' }}>
                    {{ $stage->{'name_' . app()->getLocale()} }}
                </option>
            @endforeach
        </select>
        @error('stage_id')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
    </div>
                                    
                                    
                                    
                                    <div class="col-md-6">
                                        <label for="status" class="form-label">{{__('grade')}}</label>
                                        <select class="form-control" name="grade_id">
                                            <option value="">{{__('Select Status')}}</option>
                                            @foreach ($grades as $grade)
                                                <option value="{{ $grade->id }}"  {{ request('grade_id') == $grade->id ? 'selected' : '' }}>
                                                    {{ $grade->{'name_' . app()->getLocale()} }}</option>
                                            @endforeach


                                        </select>
                                        @error('grade_id')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="row my-4">
                                        <div class="col-md-6" id="linkInputs">
                                            <label for="video" class="form-label">{{__('Iframe Video video')}}</label>

                                            <!-- video -->
                                            <div class="d-flex mb-2 align-items-center">
                                                <input type="text" class="form-control me-2" name="video[]" placeholder="{{__('Enter iframe link')}}">
                                                <button type="button" class="btn btn-success me-1" onclick="addLinkInput(this)">+</button>
                                                <button type="button" class="btn btn-danger" onclick="removeLinkInput(this)">−</button>
                                            </div>

                                            @error('video')
                                                <div class="text-danger mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <label for="instructor_id" class="form-label">{{__('Select Instructors')}}</label>
                                        <select name="instructor_id[]" class="form-control">
                                             <option value="">{{__('Select Instructors')}}</option>
                                            @foreach ($instructors as $instructor)
                                                <option value="{{ $instructor->id }}"  {{ request('instructor_id') == $instructor->id ? 'selected' : '' }}>
                                                    {{ $instructor->{'name_' . app()->getLocale()} }}</option>
                                            @endforeach
                                        </select>
                                        @error('instructor_id')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="text-center mt-4">
                                    <button type="submit" class="btn btn-success px-5 py-2">{{__('Add Course')}}</button>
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
        addBtn.onclick = function() {
            addLinkInput(this);
        };

        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'btn btn-danger';
        removeBtn.innerText = '−';
        removeBtn.onclick = function() {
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
