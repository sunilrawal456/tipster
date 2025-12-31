@section('css')
<style>
    .zoom-image {
        transition: transform 0.2s;
    }

    .zoom-image:hover {
        transform: scale(5);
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
                            <h3 class="card-title faqq">Country</h3>
                        </div>
                        <div class="card-body">
                            <table id="table" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>SNo</th>
                                        <th>Flag</th>
                                        <th>Name</th>
                                        <th>ISO Code</th>
                                        <th>Dial Code</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($countries as $index=> $country)
                                    <tr>
                                        <td>{{ $index+1 }}</td>
                                        <td><img src="{{ $country->flag }}" class="zoom-image" alt="{{ $country->name }}" style="width: 20px; height: 20px; object-fit: contain;"></td>
                                        <td>{{ $country->name }}</td>
                                        <td>{{ $country->iso2 }}</td>
                                        <td>{{ $country->dial_code }}</td>
                                        <td>
                                            <form method="POST" action="{{ route('admin.country.delete',base64_encode($country->id)) }}"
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