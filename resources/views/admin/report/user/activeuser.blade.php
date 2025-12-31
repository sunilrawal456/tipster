@section('css')
    <style>
        .zoom-image {
            transition: transform 0.2s;
        }

        .zoom-image:hover {
            transform: scale(3);
            z-index: 999;
        }
    </style>
@endsection
@extends('admin.layouts.app')
@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0"></h1>
                    </div>
                </div>
            </div>
        </div>
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        @include('alertmessage')
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title faqq">
                                    {{ $value == 'Active' ? 'Active Users (Past 7 Days)' : 'Inactive Users (Past 30 Days)' }}</h3>
                            </div>
                            <div class="card-body">
                                <table id="table" class="table table-striped table-bordered" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>S.No</th>
                                            <th>Image</th>
                                            <th>Name</th>
                                            <th>Phone</th>
                                            <th>Email</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($users as $index => $user)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td><img class="zoom-image" src="{{ asset($user->image) }}"
                                                        style="height: 40px; width: 40px; object-fit: cover;"> </td>
                                                <td>{{ $user->first_name . ' ' . $user->last_name ?? '-' }}</td>
                                                <td>{{ $user->phone ?? '-' }}</td>
                                                <td>{{ $user->email ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
