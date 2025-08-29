@extends('admin.layouts.app')
@section('content')
  <main class="main-wrapper">
    <div class="main-content">

    <div class="row mb-5 justify-content-center">
      <div class="col-12 col-xl-8">

      <div class="card">
        <div class="card-body">
        <form method="POST" action="{{ route('admin.grades.store') }}" enctype="multipart/form-data">
          @csrf
          <div class="container">

          <div class="row my-4">

            <div class="col-md-6">

            <input type="text" class="form-control mb-2" name="name_en" value="{{ old('name_en') }}"
              placeholder="{{__('Enter Name in English')}}">
            @error('name_en')
        <div class="text text-danger">{{ $message }}</div>
      @enderror

            </div>

            <div class="col-md-6">
            <input type="text" class="form-control mb-2" name="name_ar" value="{{ old('name_ar') }}"
              placeholder="{{__('Enter Name in Arabic')}}">
            @error('name_ar')
        <div class="text text-danger">{{ $message }}</div>
      @enderror
            </div>

          </div>
          </div>
          <!--<div class="col-md-12">-->
          <!--    <label for="stage_id" class="form-label">Select Stage</label>-->
          <!--    <select name="stage_id" class="form-control">-->
          <!--        <option value="">Select Stage</option>-->

          <!--        @foreach($stages as $stage)-->
          <!--            <option value="{{ $stage->id }}">{{ $stage->{'name_' . app()->getLocale()} }}</option>-->
          <!--        @endforeach-->
          <!--    </select>-->
          <!--    @error('stage_id')-->
          <!--        <div class="text-danger mt-1">{{ $message }}</div>-->
          <!--    @enderror-->
          <!--</div>-->

          <div class="col-md-12">
          <label for="stage_id" class="form-label">{{__('Select Stage')}}</label>
          <select name="stage_id" class="form-control">
            <option value="">{{__('Select Stage')}}</option>

            @foreach($stages as $stage)
        <option value="{{ $stage->id }}" {{ old('stage_id') == $stage->id ? 'selected' : '' }}>
        {{ $stage->{'name_' . app()->getLocale()} }}
        </option>
      @endforeach
          </select>
          @error('stage_id')
        <div class="text-danger mt-1">{{ $message }}</div>
      @enderror
          </div>


          <div class="modal-footer">
          <button type="submit" class="btn btn-primary w-100 mt-3">{{__('Add')}}</button>
          </div>
        </form>

        </div>
      </div>
      </div>
    </div>



    </div>
  </main>
@endsection