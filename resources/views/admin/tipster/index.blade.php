@section('css')
<style>
    .switch {
        position: relative;
        display: inline-block;
        width: 40px;
        /* smaller width */
        height: 22px;
        /* smaller height */
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #dc3545;
        /* InActive - red */
        transition: .4s;
        border-radius: 22px;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 16px;
        width: 16px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }

    input:checked+.slider {
        background-color: #28a745;
        /* Active - green */
    }

    input:checked+.slider:before {
        transform: translateX(18px);
    }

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
                <div class="col-sm-6"></div>
                <div class="col-sm-6 text-right">
                    <ol class="breadcrumb float-sm-right mt-2">
                        <li class="breadcrumb-item">Tipster</li>
                        <li class="breadcrumb-item active">
                            <a href="javascript:void(0)" class="active-link">Tipster List</a>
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
                    @include('alertmessage')
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title faqq">Tipster</h3>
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
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tipsters as $index => $tipster)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td><img src="{{ asset($tipster->tipsterdata->image) }}" class="zoom-image" style="height: 40px; width: 40px; object-fit: cover;"> </td>
                                        <td>{{$tipster->tipsterdata->first_name.' '.$tipster->tipsterdata->last_name??'-' }}</td>
                                        @php
                                        $country = \App\Models\Country::where('dial_code',$tipster->tipsterdata->country_code)->first();
                                        @endphp
                                        <td><img src="{{ $country->flag??'' }}" class="zoom-image" alt="{{ $country->name ??''}}" style="width: 20px; height: 20px; object-fit: contain;"> {{$tipster->tipsterdata->phone??'-' }} </td>
                                        <td>{{$tipster->tipsterdata->email??'-' }}</td>

                                        <td>
                                            <label class="switch">
                                                <input type="checkbox" data-id="{{ $tipster->tipsterdata->id }}"
                                                    class="featured-toggle-class"
                                                    {{ $tipster->tipsterdata->admin_status ? 'checked' : '' }}>
                                                <span class="slider round"></span>
                                            </label>
                                        </td>
                                        <td>
                                            <form method="POST" action="{{route('tipisterDelete',base64_encode($tipster->id))}}"
                                                style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-link p-0 m-0 border-0 show_confirm"
                                                    style="color: red;">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>


                                            <a href="{{route('admin.tipstedit',base64_encode($tipster->tipsterdata->id))}}" class="edit-btn"
                                                style="margin-left: 10px; color: blue;">
                                                <i class="fa fa-edit"></i>
                                            </a>

                                            <a href="{{route('tipsterdetail',base64_encode($tipster->tipsterdata->id))}}" class="edit-btn"
                                                style="margin-left: 10px; color: green;">
                                                <i class="fa fa-eye"></i>
                                            </a>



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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $(document).on('change', '.featured-toggle-class', function(e) {
            e.preventDefault();
            var checkbox = $(this);
            var status = checkbox.prop('checked') ? 1 : 0;
            var user_id = checkbox.data('id');
            Swal.fire({
                title: 'Are you sure?',
                html: `<b>You are about to ${status ? 'set' : 'unset'} this status.</b>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#007bff',
                confirmButtonText: 'Yes, change it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {

                    $.ajax({
                        type: 'GET',
                        dataType: 'json',
                        url: '{{ route('admin.tipister.status') }}',
                        data: {
                            status: status,
                            user_id: user_id,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    icon: 'Success!',
                                    title: 'Updated',
                                    text: response.success ||
                                        'Status updated successfully!',
                                    timer: 1500,
                                    showConfirmButton: false
                                });

                                $('#companionTableId').DataTable().draw(
                                    false);
                            } else {

                                checkbox.prop('checked', !status);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error!',
                                    text: response.message ||
                                        'Failed to update status.',
                                });
                            }
                        },
                        error: function(xhr) {

                            checkbox.prop('checked', !status);
                            var errorMessage = xhr.responseJSON?.message ||
                                'An error occurred. Please try again.';
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops!',
                                text: 'Something went wrong',
                            });
                        }
                    });
                } else {

                    checkbox.prop('checked', !status);
                }
            });
        });
    });

    $('.show_confirm').click(function(event) {
        var form = $(this).closest("form");
        var name = $(this).data("name");
        event.preventDefault();
        swal({
                title: `Are you sure you want to delete this record?`,
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })

            .then((willDelete) => {

                if (willDelete) {

                    form.submit();
                }
            });
    });
</script>
@endsection