@extends('admin.layouts.app')
@section('content')

    <main class="main-wrapper">
        <div class="main-content">
            <div class="row justify-content-center mb-5">
                <div class="col-12 col-xl-8">

                    <div class="card shadow rounded-4">
                        <div class="card-header bg-primary text-white rounded-top-4">
                            <h4 class="mb-0">{{__('Update Company')}}</h4>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('admin.companies.update', $company->id) }}"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="row g-4">
                                    <!-- Images and Files -->
                                    <div class="col-md-6">
                                        <label for="img" class="form-label">{{__('Upload Images')}}</label>
                                        <input type="file" class="form-control" name="image" multiple>
                                        @error('image') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <div class="text-center mt-4">
                                    <button type="submit" class="btn btn-success px-5 py-2">{{__('Edit Company')}}</button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>

@endsection