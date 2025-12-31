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
        <div class="row mb-2">
                <div class="col-sm-6"></div>
                <div class="col-sm-6 text-right">
                    <ol class="breadcrumb float-sm-right mt-2">
                        <li class="breadcrumb-item">Market Tip</li>
                        <li class="breadcrumb-item active">
                            <a href="javascript:void(0)" class="active-link">Market Tip List</a>
                        </li>
                    </ol>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    @include('alertmessage')
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title faqq">Market Tip List</h3>
                            <a href="{{ route('admin.createtip') }}" class="btn btn-primary ms-auto"
                                style="background-color: #198754f5; border: none;">
                                Add+
                            </a>
                        </div>
                        <div class="card-body">
                            <table id="table" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Category</th>
                                        <th>Name</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($tips as $index => $tip)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $tip->tipsdetail->name ?? '-' }}</td>
                                        <td>{{ implode(',    ', explode('*#', $tip->name)) ?: 'N/A' }}</td>
                                         <td class="table_action text-center" style="white-space: nowrap;margin-top:-40px;">
                                            <a href="{{ route('admin.editcreatetip', base64_encode($tip->id)) }}"
                                                class="edit-btn" style="margin-left: 10px; color: blue;">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <form method="POST"
                                                action="{{route('admin.tip.delete',base64_encode($tip->id))}}"
                                                style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-link p-0 m-0 border-0 show_confirm"
                                                    style="color: red;">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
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
@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).on('click', '.show_confirm', function(event) {
        event.preventDefault();
        let form = $(this).closest("form");

        swal({
            title: "Are you sure you want to delete this record?",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                form.submit();
            }
        });
    });
</script>
@endsection