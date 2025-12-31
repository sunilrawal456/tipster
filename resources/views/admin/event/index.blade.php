@extends('admin.layouts.app')

@section('css')
<style>
    :root {
        --primary: #5f42a9;
        --primary-light: #f6f3ff;
        --text-dark: #1a0e25;
        --text-muted: #6c757d;
        --border-color: #e6e3eb;
        --success: #28a745;
        --warning: #ffc107;
        --danger: #dc3545;
        --info: #17a2b8;
    }

    .profile-header {
        background: linear-gradient(135deg, #009051, #009051);
        color: white;
        border-radius: 16px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 8px 25px rgba(95, 66, 169, 0.15);
    }

    .profile-avatar {
        width: 180px;
        height: 180px;
        object-fit: cover;
        border: 6px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        transition: transform 0.3s ease;
    }

    .profile-avatar:hover {
        transform: scale(1.05);
    }

    .nav-tabs-custom {
        border: none;
        gap: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--border-color);
        overflow-x: auto;
        white-space: nowrap;
    }

    .nav-tabs-custom .nav-link {
        border: 1px solid transparent;
        border-radius: 12px;
        padding: 0.75rem 1.5rem;
        font-weight: 500;
        color: #555;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .nav-tabs-custom .nav-link.active {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
        font-weight: 600;
    }

    .nav-tabs-custom .nav-link:hover:not(.active) {
        border-color: #ddd;
        background: #f8f9fa;
    }

    .info-card {
        background: #fff;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.05);
        border: 1px solid #eee;
        height: 100%;
    }

    .info-label {
        font-weight: 600;
        color: var(--text-dark);
        font-size: 0.95rem;
        margin-bottom: 0.35rem;
    }

    .info-value {
        color: #444;
        font-size: 1rem;
    }

    .table-custom {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.05);
    }

    .table-custom thead {
        background: var(--primary-light);
    }

    .table-custom th {
        font-weight: 600;
        color: var(--text-dark);
        font-size: 0.9rem;
        border: none;
        padding: 1rem;
    }

    .table-custom td {
        vertical-align: middle;
        padding: 1rem;
        font-size: 0.95rem;
        color: #555;
        border-top: 1px solid var(--border-color);
    }

    .table-custom tbody tr:hover {
        background-color: #f8f9fa;
    }

    .table-responsive-custom {
        border-radius: 16px;
        overflow: hidden;
    }

    @media (max-width: 768px) {
        .profile-header {
            padding: 1.5rem;
            text-align: center;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
        }

        .nav-tabs-custom {
            padding: 0.5rem 0;
        }

        .nav-tabs-custom .nav-link {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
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
</style>
@endsection

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 fw-bold text-dark">Event</h1>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">



                    <!-- Tabs Navigation -->
                    <ul class="nav nav-tabs nav-tabs-custom mb-4" id="profileTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="subscriptions-tab" data-bs-toggle="tab"
                                data-bs-target="#subscriptions" type="button" role="tab">
                                <i class="las la-clipboard-list"></i> Tipster Event
                            </button>
                        </li>

                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tips-tab" data-bs-toggle="tab"
                                data-bs-target="#tips" type="button" role="tab">
                                <i class="las la-clipboard-list"></i>Admin Event
                            </button>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content" id="profileTabsContent">
                        <!-- Subscribed Tipsters Tab -->
                        <div class="tab-pane fade show active" id="subscriptions" role="tabpanel">
                            <div class="card table-custom">
                                <div class="card-body p-0">
                                    <div class="table-responsive table-responsive-custom">
                                        <table class="table table-custom mb-0" id="table" style="width:100%;">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Tipster</th>
                                                    <th>Category</th>
                                                    <th>Competition Name</th>
                                                    <th>Event Date & Time</th>
                                                    <th>Team A</th>
                                                    <th>Team B</th>
                                                    
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($events as $index => $event)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ ($event->tipster->first_name ?? '') . ' ' . ($event->tipster->last_name ?? '') }}</td>
                                                    <td>{{$event->categorydata->name??'-' }}</td>
                                                    <td>{{$event->title??'-' }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($event->dateandtime)->format('d-m-Y h:i A') ?? '-' }}</td>
                                                    <td>{{$event->team_A??'-' }}</td>
                                                    <td>{{$event->team_B??'-' }}</td>
                                                  
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tipster Tipsters Tab -->
                        <div class="tab-pane fade" id="tips" role="tabpanel">
                            <div class="card table-custom">
                                <div class="card-body p-0">
                                    <div class="table-responsive table-responsive-custom">
                                        <table class="table table-custom mb-0" id="testtable" style="width:100%;">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Category</th>
                                                    <th>Competition Name</th>
                                                    <th>Event Date & Time</th>
                                                    <th>Team A</th>
                                                    <th>Team B</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($adminevents as $index => $event)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{$event->categorydata->name??'-' }}</td>
                                                    <td>{{$event->event_name??'-' }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($event->dateandtime)->format('d-m-Y h:i A') ?? '-' }}</td>
                                                    <td>{{$event->team_A??'-' }}</td>
                                                    <td>{{$event->team_B??'-' }}</td>
                                               
                                               </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Profile Image Modal -->
<div class="modal fade" id="profileImageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <img src="{{ asset($user->image ?? 'assets/img/default-avatar.png') }}"
                class="img-fluid rounded" alt="Full Profile">
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
            },
            error: function(xhr) {
                alert("Error updating status");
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
</script>
@endsection