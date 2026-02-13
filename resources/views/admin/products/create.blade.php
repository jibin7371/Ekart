@extends('admin.layout.master')
@section('styles')
    <link rel="stylesheet" href="{{ asset('css/product-form.css') }}" />
@endsection
@section('content')

        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row g-4 justify-content-center">
              <div class="col-sm-6">
                <h3 class="mb-0">General Form</h3>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="#">Home</a></li>
                  <li class="breadcrumb-item active" aria-current="page">
                    General Form
                  </li>
                </ol>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row g-4 justify-content-center">
  
              <!--begin::Col-->
              <div class="col-md-8 col-lg-6 mx-auto">
                <!--begin::Quick Example-->
                <div class="card card-primary card-outline mb-4">
                  <!--begin::Header-->
                  <div class="card-header">
                    <div class="card-title">Add Product</div>
                  </div>
                  <!--end::Header-->
                  <!--begin::Form-->
                  <form action="{{ route('admin.products.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <!--begin::Body-->
                    <div class="card-body">
                      <div class="mb-3 form-group">
                        <label for="exampleInputname1" class="form-label"
                        >Name</label
                        >
                        <input
                          type="text"
                          class="form-control"
                          id="exampleInputname1"
                          name="name"
                          aria-describedby="emailHelp"
                        />
                      </div>
                      <div class="mb-3 form-group">
                        <label for="exampleInputPrice1" class="form-label"
                        >Price</label
                        >
                        <input
                          type="text"
                          class="form-control"
                          id="exampleInputPrice1"
                          name="price"
                          placeholder="Enter price"
                        />
                      </div>
                      <div class="mb-3 form-group">
                        <label for="exampleInputCategory1" class="form-label"
                        >Category</label
                        >
                        <select name="category_id" name="category_id" id="" class="form-control">
                          <option value="">Select Category</option>
                          @if ($categories->count() > 0)
                            @foreach ($categories as $category)
                              <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                          @endif
                        </select>
                      </div>

                      <div class="input-group mb-3">
                        <input
                          type="file"
                          class="form-control"
                          id="inputGroupFile02"
                          name="image"
                        />
                        <label class="input-group-text" for="inputGroupFile02"
                        >Upload</label
                        >
                      </div>
                      <div class="mb-3 form-group">
                        <label for="exampleStatus" class="form-label"
                        >Status</label
                        >
                        <input
                          type="radio"
                          class=""
                          id="exampleStatus1"
                          name="status"
                          value="1"
                        />
                        Active
                        <input
                          type="radio"
                          class=""
                          id="exampleStatus2"
                          name="status"
                          value="0"
                        />
                        Inactive
                      </div>
                      <div class="mb-3 form-group">
                        <label for="exampleFavourite" class="form-label"
                        >Favourite</label
                        >
                        <input
                          type="radio"
                          class=""
                          id="exampleFavourite1"
                          name="is_favourite"
                          value="1"
                        />
                        yes
                        <input
                          type="radio"
                          class=""
                          id="exampleFavourite2"
                          name="is_favourite"
                          value="0"
                        />
                        No
                      </div>

                    </div>
                    <!--end::Body-->
                    <!--begin::Footer-->
                    <div class="card-footer">
                      <button type="submit" class="btn btn-primary"
                      >save</button
                      >
                    </div>
                    <!--end::Footer-->
                  </form>
                  <!--end::Form-->
                </div>
                <!--end::Quick Example-->
              </div>
              <!--end::Col-->
            
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
@endsection