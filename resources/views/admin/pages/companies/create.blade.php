@extends('admin.layouts.app')
@section('content')
    <main class="main-wrapper">
        <div class="main-content">
            <div class="row justify-content-center mb-5">
                <div class="col-12 col-xl-8">

                    <div class="card shadow rounded-4">
                        <div class="card-header bg-primary text-white rounded-top-4">
                            <h4 class="mb-0">{{__('Add New Company')}}</h4>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('admin.companies.store') }}" enctype="multipart/form-data">
                                @csrf

                                <div class="row g-4">
                                    <!-- Images and Files -->
                                    <div class="col-md-6">
                                        <label for="img" class="form-label">{{__('Upload Images')}}</label>
                                        <input type="file" class="form-control" name="image" multiple>
                                        @error('image')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="text-center mt-4">
                                    <button type="submit" class="btn btn-success px-5 py-2">{{__('Add Company')}}</button>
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