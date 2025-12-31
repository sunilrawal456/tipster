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

        .tip-status-Paid {
            color: green;
            /* Text color green */
            font-size: 13px;

        }

        .tip-status-Free {
            color: red;
            /* Text color red */
        }
    </style>
@endsection

@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0 fw-bold text-dark">User Profile</h1>
                    </div>
                    <div class="col-sm-6 text-right">
                        <ol class="breadcrumb float-sm-right mt-2">
                            <li class="breadcrumb-item">User</li>
                            <li class="breadcrumb-item active">
                                <a href="javascript:void(0)" class="active-link">User Detail </a>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">

                        <!-- Profile Header -->
                        <div class="profile-header mb-4">
                            <div class="row align-items-center">
                                <div class="col-md-3 text-center text-md-start">
                                    <img src="{{ asset($user->image ?? 'assets/img/default-avatar.png') }}"
                                        class="img-fluid rounded-circle profile-avatar clickable-profile-image"
                                        alt="Profile Picture" data-bs-toggle="modal" data-bs-target="#profileImageModal">
                                </div>
                                <div class="col-md-9 mt-3 mt-md-0">
                                    <h2 class="mb-1 fw-bold">
                                        {{ ucfirst($user->first_name) . ' ' . ucfirst($user->last_name) }}
                                    </h2>
                                    <p class="mb-0 opacity-90">
                                        <i class="fas fa-envelope me-2"></i> {{ $user->email ?? '-' }}
                                    </p>
                                    <p class="mb-0 opacity-90">
                                        <i class="fas fa-phone me-2"></i> {{ $user->phone ?? '-' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Tabs Navigation -->
                        <ul class="nav nav-tabs nav-tabs-custom mb-4" id="profileTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="subscriptions-tab" data-bs-toggle="tab"
                                    data-bs-target="#subscriptions" type="button" role="tab">
                                    <i class="fas fa-users me-2"></i> Subscribed Tipsters
                                </button>
                            </li>

                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="tips-tab" data-bs-toggle="tab" data-bs-target="#tips"
                                    type="button" role="tab">
                                    <i class="fas fa-file me-2"></i>Tips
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
                                                        <th>Date</th>
                                                        <th>Tipster</th>
                                                        <th>Subscription Plan</th>
                                                        <th>Price</th>
                                                        <th>Transaction Id</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($subscribedtipsters as $index => $sub)
                                                        <tr>
                                                            <td>{{ $index + 1 }}</td>
                                                            <td>{{ \Carbon\Carbon::parse($sub->created_at)->format('d M, Y') }}
                                                            </td>
                                                            <td>
                                                                <strong>
                                                                    @if ($sub->tipster)
                                                                        {{ ucfirst($sub->tipster->first_name) }}
                                                                        {{ ucfirst($sub->tipster->last_name) }}
                                                                    @else
                                                                        N/A
                                                                    @endif
                                                                </strong>

                                                            </td>
                                                            <td>{{ $sub->subscription->name ?? '-' }}</td>
                                                            <td><strong>{{ number_format($sub->price, 2) }}</strong></td>
                                                            <td>
                                                                <code>{{ $sub->transaction_id ?? '-' }}</code>
                                                            </td>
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
                                                        <th> Event Date & Time</th>
                                                        <th>Tipster</th>
                                                        <th>Tip Type</th>
                                                        <th>Market Tip</th>
                                                        <th>Tip</th>
                                                        <th>Category</th>
                                                        <th>Competition Name</th>
                                                        <th>Odds</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($tips as $index => $event)
                                                        <tr>
                                                            <td>{{ $index + 1 }}</td>
                                                            <td>{{ $event->dateandtime ?? '-' }}</td>
                                                            <td>{{ ucfirst($event->tipster->first_name) . ' ' . ucfirst($event->tipster->last_name) }}
                                                            </td>
                                                            <td><span class="tip-status-{{ $event->tip_type }}">
                                                                {{ $event->tip_type }}
                                                            </span>
                                                            </td>
                                                            <td>{{ $event->market_tip ?? '-' }}</td>
                                                            <td>{{ $event->tip ?? '-' }}</td>
                                                           
                                                            <td>{{ $event->categorydata->name ?? '-' }}</td>
                                                            <td>{{ $event->title ?? '-' }}</td>
                                                            <td>{{ $event->odds ?? '-' }}</td>
                                                            <td>
                                                                <div class="bg">
                                                                    <select class="form-control event-status status-select"
                                                                        data-id="{{ $event->id }}">
                                                                        <option value="0"
                                                                            {{ $event->status == 0 ? 'selected' : '' }}>
                                                                            Pending</option>
                                                                        <option value="1"
                                                                            {{ $event->status == 1 ? 'selected' : '' }}>Won
                                                                        </option>
                                                                        <option value="2"
                                                                            {{ $event->status == 2 ? 'selected' : '' }}>
                                                                            Loss</option>
                                                                        <option value="3"
                                                                            {{ $event->status == 3 ? 'selected' : '' }}>
                                                                            Void</option>
                                                                    </select>
                                                                </div>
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
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Profile Image Modal -->
    <div class="modal fade" id="profileImageModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <img src="{{ asset($user->image ?? 'assets/img/default-avatar.png') }}" class="img-fluid rounded"
                    alt="Full Profile">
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
    </script>
@endsection
