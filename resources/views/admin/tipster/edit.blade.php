@extends('admin.layouts.app')
@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="row mb-2">
                    <div class="col-sm-6">
                    </div>
                    <div class="col-sm-6 text-right">
                        <ol class="breadcrumb float-sm-right mt-2">
                            <li class="breadcrumb-item">Tipster</li>
                            <li class="breadcrumb-item active">
                                <a href="javascript:void(0)" class="active-link">Edit Tipster </a>
                            </li>
                        </ol>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title faqq">Edit Tipster</h3>
                        </div>
                        @include('alertmessage')
                        <div class="card-body">
                            <form action="{{ route('admin.tipsterupdate',base64_encode($tipster->id)) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row">

                                    <div class="col-md-3 mb-3">
                                        <label for="first_name" class="form-label">First Name</label>
                                        <input type="text" class="form-control" placeholder="Enter First Name"
                                            value="{{ old('first_name',$tipster->first_name) }}" name="first_name">
                                        @if ($errors->has('first_name'))
                                        <span class="text-danger">{{ $errors->first('first_name') }}</span>
                                        @endif
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label for="last_name" class="form-label">Last Name</label>
                                        <input type="text" class="form-control" placeholder="Enter Last Name"
                                            value="{{ old('last_name',$tipster->last_name) }}" name="last_name">
                                        @if ($errors->has('last_name'))
                                        <span class="text-danger">{{ $errors->first('last_name') }}</span>
                                        @endif
                                    </div>



                                    <div class="col-md-3 mb-3">
                                        <label for="user_name" class="form-label">User Name</label>
                                        <input type="text" class="form-control" placeholder="Enter User Name"
                                            value="{{ old('user_name',$tipster->user_name) }}" name="user_name">
                                        @if ($errors->has('user_name'))
                                        <span class="text-danger">{{ $errors->first('user_name') }}</span>
                                        @endif
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label for="phone" class="form-label">Phone</label>
                                        <input type="text" class="form-control" placeholder="Enter Phone"
                                            value="{{ old('phone',$tipster->phone) }}" name="phone">
                                        @if ($errors->has('phone'))
                                        <span class="text-danger">{{ $errors->first('phone') }}</span>
                                        @endif
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control" name="description" rows="3" col="2">{!!$tipster->description!!}</textarea>
                                        @if($errors->has('description'))
                                        <span class="text-danger">{{$errors->first('description')}}</span>
                                        @endif
                                        @if ($errors->has('description'))
                                        <span class="text-danger">{{ $errors->first('description') }}</span>
                                        @endif
                                    </div>


                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Image</label><br>

                                        @if(!empty($tipster->image))
                                        <input type="file" name="image">
                                        <img src="{{ asset($tipster->image) }}" class="zoom-image" style="height: 40px; width: 40px; object-fit: cover;">
                                        @else
                                        <span class="text-muted">No image available</span>
                                        @endif
                                    </div>


                                    <div class="col-md-3 mb-3 d-flex align-items-end">
                                        <button type="submit" class="btn btn-primary submit_btn" style="margin-bottom:5px;">Submit</button>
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