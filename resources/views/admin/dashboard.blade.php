@extends('admin.layouts.app')
@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Dashboard</h1>
                    </div>
                </div>
            </div>
        </div>
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-3 col-lg-4">
                        <div class="small-box">
                            <a href="javascript:;">
                                <div class="inner">
                                    <div class="icon1">
                                        <i class="fa-solid fa-address-book"></i>
                                    </div>
                                    <h3>User</h3>
                                </div>
                                <div class="icon"> <i class="ion ion-bag"></i> </div>
                                <a href="{{ route('admin.user') }}" class="small-box-footer">More info <i
                                        class="fas fa-arrow-circle-right"></i></a>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-lg-4">
                        <div class="small-box">
                            <a href="javascript:;">
                                <div class="inner">
                                    <div class="icon1">
                                        <i class="fa-solid fa-address-card"></i>
                                    </div>
                                    <h3>Tipster</h3>
                                </div>
                                <div class="icon"> <i class="ion ion-bag"></i> </div>
                                <a href="{{ route('admin.tipster') }}" class="small-box-footer">More info <i
                                        class="fas fa-arrow-circle-right"></i></a>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-lg-4">
                        <div class="small-box">
                            <a href="javascript:;">
                                <div class="inner">
                                    <div class="icon1">
                                        <i class="las la-clipboard-list"></i>
                                    </div>
                                    <h3>Event</h3>
                                </div>
                                <div class="icon"> <i class="ion ion-bag"></i> </div>
                                <a href="{{ route('admin.event') }}" class="small-box-footer">More info <i
                                        class="fas fa-arrow-circle-right"></i></a>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-lg-6">
                        <div style="height: 360px; width: 360px;">
                            <canvas id="rolePie"></canvas>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </div>
@endsection
@section('script')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const data = {
            labels: ['User', 'Tipster'],
            datasets: [{
                data: [{{ $user }}, {{ $tipster }}],
                backgroundColor: [' #36a2eb', '#ff6384']
            }]
        };

        new Chart(document.getElementById('rolePie'), {
            type: 'pie',
            data,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    title: {
                        display: true,
                        text: 'Total User and Tipster Registered',
                        font: {
                            size: 16,
                            weight: 'bold'
                        }
                    }
                }
            }
        });
    </script>
@endsection
