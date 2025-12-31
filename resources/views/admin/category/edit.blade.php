@extends('admin.layouts.app')
@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"></div>
                <div class="col-sm-6 text-right">
                    <ol class="breadcrumb float-sm-right mt-2">
                        <li class="breadcrumb-item">Category</li>
                        <li class="breadcrumb-item active">
                            <a href="javascript:void(0)" class="active-link">Edit Category</a>
                        </li>
                    </ol>
                </div>
            </div>
            </div>
        </div>
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title faqq">Edit Category</h3>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.category.update', base64_encode($category->id)) }}"
                                    method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="name" class="form-label">Name</label>
                                            <input type="text" class="form-control" placeholder="Enter Name"
                                                value="{{ old('name', $category->name) }}" name="name">
                                            @if ($errors->has('name'))
                                                <span class="text-danger">{{ $errors->first('name') }}</span>
                                            @endif
                                        </div>


                                        <div class="col-md-6 mb-3">
                                            <label for="image" class="form-label">Name</label>
                                            <input type="file" class="form-control" name="image">
                                            <img src="{{ asset($category->image) }}" height="40" width="40">

                                            @if ($errors->has('image'))
                                                <span class="text-danger">{{ $errors->first('image') }}</span>
                                            @endif
                                        </div>


                                        <div class="col-md-6 mb-3">
                                            <label for="tip_name" class="form-label">Tip Name</label>
                                            <input type="text" class="form-control" placeholder="Enter Tip Name"
                                                value="{{ old('tip_name', $category->tip_name) }}" name="tip_name">
                                            @if ($errors->has('tip_name'))
                                                <span class="text-danger">{{ $errors->first('tip_name') }}</span>
                                            @endif
                                        </div>

                                        <div class="col-md-6 mb-3 d-flex align-items-end">
                                            <button type="submit" class="btn btn-primary submit_btn"
                                                style="margin-bottom:5px;">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
