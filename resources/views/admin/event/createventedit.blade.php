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
                            <li class="breadcrumb-item">Competition</li>
                            <li class="breadcrumb-item active">
                                <a href="javascript:void(0)" class="active-link">Edit Competition</a>
                            </li>
                        </ol>
                    </div>
                </div>
                <div class="col-lg-12">
                    @include('alertmessage')
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title faqq">Edit Competition </h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.createventupdate',base64_encode($event->id)) }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="category" class="form-label">Category</label>
                                        <select class="form-control" name="category">
                                            <option value="" disabled>Select Category</option>
                                            @foreach ($categories as $categorie)
                                            <option value="{{ $categorie->id }}" {{($event->category_id==$categorie->id)?'selected':'' }}>
                                                {{ $categorie->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>


                                    <div class="col-md-6 mb-3">
                                        <label for="event_name" class="form-label">Competition Name</label>
                                        <input type="text" class="form-control" placeholder="Enter Event Name"
                                            value="{{ old('event_name',$event->event_name) }}"
                                            name="event_name">

                                    </div>


                                    <div class="col-md-6 mb-3">
                                        <label for="team_A" class="form-label">Team A</label>
                                        <input type="text" class="form-control" placeholder="Enter Team A"
                                            value="{{ old('team_A',$event->team_A) }}" value="{{ old('team_A') }}"
                                            name="team_A">

                                    </div>


                                    <div class="col-md-6 mb-3">
                                        <label for="team_B" class="form-label">Team B</label>
                                        <input type="text" class="form-control" placeholder="Enter Team B"
                                            value="{{ old('team_B',$event->team_B) }}" value="{{ old('team_B') }}"
                                            name="team_B">

                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="dateandtime" class="form-label">Date and Time</label>
                                        <input type="datetime-local" class="form-control" name="dateandtime"
                                            value="{{ old('datetandime',$event->dateandtime) }}" step="1"
                                            value="{{ old('dateandtime') ? \Carbon\Carbon::parse(old('dateandtime'))->format('Y-m-d\TH:i:s') : '' }}">
                                    </div>


                                    <div class="col-md-6 mb-3">
                                        <label for="country" class="form-label">Country</label>
                                        <select class="form-control " name="country">
                                            <option value="" disabled>Select Country</option>
                                            @foreach ($countries as $countrie)
                                            <option value="{{ $countrie->dial_code }}" {{($event->country_code ==$countrie->dial_code)?'selected':"" }}>
                                                {{ $countrie->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3 d-flex align-items-end">
                                        <button type="submit" class="btn btn-primary submit_btn"
                                            style="margin-bottom:5px;">Submit</button>
                                    </div>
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