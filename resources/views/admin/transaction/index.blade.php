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
                            <h3 class="card-title faqq">Transaction</h3>
                        </div>
                        <div class="card-body">
                            <table id="table" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Date</th>
                                        <th>Tipster</th>
                                        <th>User</th>
                                        <th>Subscription Name</th>
                                        <th>Transaction Id</th>
                                        <th>Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($transactions as $index => $transaction)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{$transaction->created_at??'-' }}</td>
                                        <td>{{($transaction->tipster->first_name??'').' '.($transaction->tipster->last_name??'')}}</td>
                                        <td>{{($transaction->user->first_name??'') .' '.($transaction->user->last_name??'')}}</td>
                                        <td>{{$transaction->subscription->name??'-' }}</td>
                                        <td>{{$transaction->transaction_id??'-' }}</td>
                                        <td>{{$transaction->price??'-' }}</td>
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