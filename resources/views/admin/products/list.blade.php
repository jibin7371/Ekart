@extends('admin.layout.master')
@section('content')
<!--begin::App Content Header-->
<div class="app-content-header">
  <!--begin::Container-->
  <div class="container-fluid">
    <!--begin::Row-->
    <div class="row">
      <div class="col-sm-6">
        <h3 class="mb-0">Products ({{$products->total()}})</h3>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">
            Products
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
    <div class="row">

      <div class="col-md-12">
        <div class="card mb-4">
          <!-- card-header -->
          <div class="card-header">
            <a href="{{route('admin.products.create')}}" class="btn btn-primary">Add Product</a>
            @if(session()->has('message'))
            <div class="alert alert-success mt-2">
              {{ session()->get('message') }}
            </div>
            @endif
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th style="width: 10px">#</th>
                  <th>Name</th>
                  <th>Price</th>
                  <th>Category</th>
                  <th>Status</th>
                  <th>Is Favourite</th>
                  <th>Image</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse($products as $product)
                <tr class="align-middle">
                  <td>{{$loop->iteration}}</td>
                  <td>{{$product->name}}</td>
                  <td>{{$product->category->name}}</td>
                  <td>{{number_format($product->price, 2)}}</td>
                  <td>{{$product->status_text}}</td>
                  <td>{{$product->is_favourite_text}}</td>
                  <td>
                    <img src="{{asset('storage/images/'.$product->image)}}" alt="" style="width: 50px; height: 50px;">
                  </td>
                  <td>
                    <a href="{{route('admin.products.edit', encrypt($product->id))}}" class="btn btn-sm btn-primary">Edit</a>
                    <a href="{{route('admin.products.delete', encrypt($product->id))}}" class="btn btn-sm btn-danger">Delete</a>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="7" class="text-center">No products found</td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
          <!-- /.card-body -->
          <div class="card-footer clearfix">
            {{$products->links()}}
          </div>
        </div>
        <!-- /.card -->
        <!-- /.card -->
      </div>
    </div>
    <!--end::Row-->
  </div>
  <!--end::Container-->
</div>
<!--end::App Content-->
@endsection