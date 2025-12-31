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
                            <li class="breadcrumb-item">Market Tip</li>
                            <li class="breadcrumb-item active">
                                <a href="javascript:void(0)" class="active-link">Edit Market Tip </a>
                            </li>
                        </ol>
                    </div>
                </div>
                    <div class="col-lg-12">
                        @include('alertmessage')
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title faqq">Edit Market Tip</h3>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.updatecreatetip', base64_encode($tip->id)) }}" method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="category" class="form-label">Category</label>
                                            <select class="form-control" name="category">
                                                <option value="" disabled>Select Category</option>
                                                @foreach ($categories as $categorie)
                                                    <option value="{{ $categorie->id }}"
                                                        {{ $tip->category_id == $categorie->id ? 'selected' : '' }}>
                                                        {{ $categorie->name }}
                                                    </option>
                                                @endforeach
                                            </select>

                                        </div>
                                        @foreach ($names as $name)
                                            <div class="col-md-6 mb-3">
                                                <label for="name" class="form-label">Tip Name</label>
                                                <input type="text" class="form-control" placeholder="Enter Tip Name"
                                                    value="{{ old('name', $name) }}" name="name[]">
                                            </div>
                                        @endforeach


                                        <div class="col-md-12 d-flex justify-content-end mb-3">
                                            <button type="button" class="addMoreBtn btn btn-success me-2">Add more</button>
                                            <button type="submit" class="btn btn-primary submit_btn">Submit</button>
                                        </div>
                                        
                                        <main class="addMoreInsert"></main>
                                        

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
@section('script')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.addMoreBtn').click(function() {
                $('.addMoreInsert').append(`
            <div class="row deleteRows">
                <div class="col-md-10">
                      <div class="col-md-6 mb-3">
                     
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Tip Name</label>
                        <input type="text" class="form-control" name="name[]" placeholder="Enter Tip Name">
                    </div>
                </div>

                <div class="col-md-2">
                    <button type="button" class="btn btn-danger deleteRow" style="margin-top: 32px !important;">Delete</button>
                </div>
            </div>
        `);
            });

            $(document).on('click', '.deleteRow', function() {
                $(this).closest('.deleteRows').remove();
            });
        });
    </script>
@endsection
