@extends('admin.layouts.app')
@section('content')
    <main class="main-wrapper">
        <div class="main-content">
            <div class="row justify-content-center mb-5">
                <div class="col-12 col-xl-8">

                    <div class="card shadow rounded-4">
                        <div class="card-header bg-primary text-white rounded-top-4">
                            <h4 class="mb-0">{{__('Add New Service')}}</h4>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data">
                                @csrf

                                <div class="row g-4">
                                    <!--  Name -->
                                    <div class="col-md-6">
                                        <label for="name_ar" class="form-label">{{__('Name Service in Arabic')}}</label>
                                        <input type="text" class="form-control" name="name_ar" value="{{ old('name_ar') }}"
                                            placeholder="{{__('Enter Name Service in Arabic')}}">
                                        @error('name_ar')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="name_en" class="form-label">{{__('Name Service in English')}}</label>
                                        <input type="text" class="form-control" name="name_en" value="{{ old('name_en') }}"
                                            placeholder="{{__('Enter Name Service in English')}}">
                                        @error('name_en')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Description -->
                                    <div class="col-md-6">
                                        <label for="description_ar"
                                            class="form-label">{{__('Description in Arabic')}}</label>
                                        <textarea class="form-control" rows="4" name="description_ar"
                                            value="{{ old('description_ar') }}"
                                            placeholder="{{__('Enter Description in Arabic')}}"></textarea>
                                        @error('description_ar')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="description_en"
                                            class="form-label">{{__('Description in English')}}</label>
                                        <textarea class="form-control" rows="4" name="description_en"
                                            value="{{ old('description_en') }}"
                                            placeholder="{{__('Enter Description in English')}}"></textarea>
                                        @error('description_en')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Images and Files -->
                                    <!--<div class="col-md-6">-->
                                    <!--    <label for="img" class="form-label">Upload Images</label>-->
                                    <!--    <input type="file" class="form-control" name="image" multiple>-->
                                    <!--    @error('image')-->
                                    <!--        <div class="text-danger mt-1">{{ $message }}</div>-->
                                    <!--    @enderror-->
                                    <!--</div>-->
                                </div>

                                <div class="text-center mt-4">
                                    <button type="submit" class="btn btn-success px-5 py-2">{{__('Add Service')}}</button>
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
        input.placeholder = '{{__("Enter Link Iframe")}}';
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