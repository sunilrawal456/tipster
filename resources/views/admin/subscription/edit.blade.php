@extends('admin.layouts.app')
@section('content')
<div class="content-wrapper">
    <div class="content-header">
    <div class="row mb-2">
            <div class="col-sm-6"></div>
            <div class="col-sm-6 text-right">
                <ol class="breadcrumb float-sm-right mt-2">
                    <li class="breadcrumb-item">Subscription</li>
                    <li class="breadcrumb-item active">
                        <a href="javascript:void(0)" class="active-link">Edit Subscription</a>
                    </li>
                </ol>
            </div>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title faqq">Edit Subscription</h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.subscription.update',base64_encode($subscription->id)) }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label">Name</label>
                                        <input type="text" class="form-control" placeholder="Enter Name"
                                            value="{{ old('name',$subscription->name) }}" name="name">
                                        @if ($errors->has('name'))
                                        <span class="text-danger">{{ $errors->first('name') }}</span>
                                        @endif
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="days" class="form-label">Days</label>
                                        <input type="text" class="form-control" placeholder="Enter Days"
                                            value="{{ old('days',$subscription->days) }}" name="days">
                                        @if ($errors->has('days'))
                                        <span class="text-danger">{{ $errors->first('days') }}</span>
                                        @endif
                                    </div>
                                    <div class="col-md-6 mb-3 d-flex align-items-end">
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