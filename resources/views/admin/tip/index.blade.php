@extends('admin.layouts.app')
@section('content')
<style>
    .select2-container .select2-selection--single {
        height: 38px !important;
        padding: 5px !important;
    }

    .bg {
        border-radius: var(--bs-border-radius);
    }

    .bg select {
        background: unset;
    }

    .bg select option {
        color: #000;
    }

    .bg select:focus {
        background-color: unset;
    }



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


    .tip-status-Paid {
        color: green;
        /* Text color green */
        font-size: 13px;

    }

    .tip-status-Free {
        color: red;
        /* Text color red */
        font-size: 13px;
    }
</style>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
        <div class="row mb-2">
                <div class="col-sm-6"></div>
                <div class="col-sm-6 text-right">
                    <ol class="breadcrumb float-sm-right mt-2">
                        <li class="breadcrumb-item">Tip</li>
                        <li class="breadcrumb-item active">
                            <a href="javascript:void(0)" class="active-link">Tip List</a>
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
                            <h3 class="card-title faqq">Tips</h3>
                        </div>
                        <form action="{{ route('admin.tips') }}" method="get">
                            <div class="row align-items-end">


                                <div class="col-md-3 mb-3 ml-2 mt-2">
                                    <label for="category" class="form-label ">Category</label>
                                    <select class="form-control" name="category">
                                        <option value="" selected>All</option>
                                        @foreach($categories as $categorie)
                                        <option value="{{ $categorie->id }}" {{($selectedcategory== $categorie->id)?'selected':""}}>{{ $categorie->name }}</option>
                                        @endforeach
                                    </select>
                                </div>


                                <div class="col-md-2 mb-3">
                                    <button type="submit" class="btn btn-primary submit_btn ">
                                        Submit
                                    </button>

                                    <a type="submit" href="{{route('admin.tips')}}" class="btn btn-primary submit_btn ">
                                        Reset
                                    </a>
                                </div>

                            </div>
                        </form>

                        <div class="card-body">
                            <table id="table" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Event Date & Time</th>
                                        <!-- <th>Category</th> -->
                                        <th>Event Name</th>
                                        <th>Tipster</th>
                                        <th>Odds</th>
                                        <th>Market Tip</th>
                                        <th>Tip</th>
                                        <th>Tip Type</th>
                                        <th>Tips Approve</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tips as $index => $event)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $event->dateandtime ?? '-'}}</td>
                                        <!-- <td>{{$event->categorydata->name??'-' }}</td> -->
                                        <td>{{$event->title??'-' }}</td>
                                        <td>{{ ucfirst($event->tipster->first_name ?? '-') . ' ' . ucfirst($event->tipster->last_name ?? '-') }}</td>
                                         <td>{{$event->odds??'-' }}</td>
                                        <td>{{$event->market_tip??'-' }}</td>
                                        <td>{{$event->tip??'-' }}</td>
                                  
                                        <td>
                                            {{-- This adds a CSS class name like 'tip-status-Paid' or 'tip-status-Free' --}}
                                            <span class="tip-status-{{ $event->tip_type }}">
                                                {{ $event->tip_type }}
                                            </span>
                                        </td>

                                        <td>
                                            <label class="switch">
                                                <input type="checkbox" data-id="{{ $event->id }}"
                                                    class="featured-toggle-class"
                                                    {{ $event->is_approve ? 'checked' : '' }}>
                                                <span class="slider round"></span>
                                            </label>
                                        </td>
                                        <td>
                                            <div class="bg">
                                                <select class="form-control event-status status-select" data-id="{{ $event->id }}">
                                                    <option value="0" {{ $event->status == 0 ? 'selected' : '' }}>Pending</option>
                                                    <option value="1" {{ $event->status == 1 ? 'selected' : '' }}>Won</option>
                                                    <option value="2" {{ $event->status == 2 ? 'selected' : '' }}>Loss</option>
                                                    <option value="3" {{ $event->status == 3 ? 'selected' : '' }}>Void</option>
                                                </select>
                                            </div>
                                        </td>
                                        <td>
                                            <form method="POST" action="{{ route('admin.tips.delete',base64_encode($event->id)) }}"
                                                style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-link p-0 m-0 border-0 show_confirm"
                                                    style="color: red;">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>

                                            <a href="{{route('admin.tipsedit',base64_encode($event->id))}}" class="edit-btn"
                                                style="margin-left: 10px; color: blue;">
                                                <i class="fa fa-edit"></i>
                                            </a>

                                            <a href="#"
                                                class="view-btn"
                                                data-id="{{ $event->id }}"
                                                data-date="{{ $event->dateandtime }}"
                                                data-category="{{ $event->categorydata->name??'-' }}"
                                                data-name="{{ $event->title }}"
                                                data-tipster="{{ ucfirst($event->tipster->first_name ?? '-') }} {{ ucfirst($event->tipster->last_name ?? '-') }}"
                                                data-odds="{{ $event->odds }}"
                                                data-tip="{{ $event->tip }}"
                                                data-tiptype="{{ $event->tip_type }}"
                                                data-teama="{{ $event->team_A ?? '-' }}"
                                                data-teamb="{{ $event->team_B ?? '-' }}"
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

    <!-- Event View Modal -->
    <div class="modal fade" id="eventModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Event Details</h5>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>


                <div class="modal-body">

                    <table class="table table-bordered">
                        <tr>
                            <th>Event Date & Time</th>
                            <td id="modal-date"></td>
                        </tr>

                        <tr>
                            <th>Category</th>
                            <td id="modal-category"></td>
                        </tr>

                        <tr>
                            <th>Event Name</th>
                            <td id="modal-name"></td>
                        </tr>

                        <tr>
                            <th>Tipster</th>
                            <td id="modal-tipster"></td>
                        </tr>

                        <tr>
                            <th>Odds</th>
                            <td id="modal-odds"></td>
                        </tr>


                        <tr>
                            <th>Tip</th>
                            <td>
                                <textarea id="modal-tip" class="form-control" rows="4" readonly></textarea>
                            </td>
                        </tr>


                        <tr>
                            <th>Tip Type</th>
                            <td id="modal-tiptype"></td>
                        </tr>


                        <tr>
                            <th>Team A</th>
                            <td id="modal-teama"></td>
                        </tr>

                        <tr>
                            <th>Team B</th>
                            <td id="modal-teamb"></td>
                        </tr>


                    </table>

                </div>
            </div>
        </div>
    </div>







</div>
@endsection
@section('script')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>


<script>
    $(document).ready(function() {
        $('.select2').select2({
            width: '100%'
        });
    });
</script>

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

<script>
    $(document).on("change", ".event-status", function() {
        let status = $(this).val();
        let eventId = $(this).data("id");
        $.ajax({
            url: "{{ route('event.updateStatus') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: eventId,
                status: status
            },
            success: function(response) {
                alert(response.message);
                window.location.reload();
            },
            error: function (xhr) {
                  if (xhr.responseJSON && xhr.responseJSON.message) {
                    alert(xhr.responseJSON.message);
                } else {
                    alert("Something went wrong");
                }
                }
        });
    });


    $(document).ready(function() {
        function updateBgColor(select) {
            const val = $(select).val();
            const bgDiv = $(select).closest('.bg');

            if (val == "0") {
                bgDiv.css("background-color", "#ffe600");
                $(select).css("color", "#000");
            } else if (val == "1") {
                bgDiv.css("background-color", "#0e600e");
                $(select).css("color", "#fff");
            } else if (val == "2") {
                bgDiv.css("background-color", "#fc0000c2");
                $(select).css("color", "#fff");
            }
        }


        $('.event-status').each(function() {
            updateBgColor(this);
        });


        $(document).on('change', '.event-status', function() {
            updateBgColor(this);
        });


        $(document).on('click', '.pagination a', function() {
            setTimeout(function() {
                $('.event-status').each(function() {
                    updateBgColor(this);
                });
            }, 300);
        });
    });




    $(document).ready(function() {
        $(document).on('change', '.featured-toggle-class', function(e) {
            e.preventDefault();
            var checkbox = $(this);
            var status = checkbox.prop('checked') ? 1 : 0;
            var user_id = checkbox.data('id');


            Swal.fire({
                title: 'Are you sure?',
                html: `<b>You are about to ${status ? 'Approve' : 'Not Approve'} this status.</b>`,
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
                        url: '{{ route('admin.tipapprove.status')}}',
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
</script>


<script>
    $(document).on("click", ".view-btn", function() {
        let date = $(this).data("date");
        let category = $(this).data("category");
        let name = $(this).data("name");
        let tipster = $(this).data("tipster");
        let odds = $(this).data("odds");
        let tip = $(this).data("tip");
        let tiptype = $(this).data("tiptype");

        $("#modal-date").text(date);
        $("#modal-category").text($(this).data("category"));
        $("#modal-name").text(name);
        $("#modal-tipster").text(tipster);
        $("#modal-odds").text(odds);
        $("#modal-teama").text($(this).data("teama"));
        $("#modal-teamb").text($(this).data("teamb"));
        $("#modal-tip").text(tip);
        $("#modal-tiptype").text(tiptype);

        $("#eventModal").modal("show");
    });
</script>


<script>
    $(document).on("click", ".close", function() {
        $("#eventModal").modal("hide");
    });
</script>
@endsection