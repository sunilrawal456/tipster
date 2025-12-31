@extends('admin.layouts.app')
@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="row mb-2">
            <div class="col-sm-6">
            </div>
            <div class="col-sm-6 text-right">
                <ol class="breadcrumb float-sm-right mt-2">
                    <li class="breadcrumb-item">Tip</li>
                    <li class="breadcrumb-item active">
                        <a href="javascript:void(0)" class="active-link">Edit Tip </a>
                    </li>
                </ol>
            </div>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title faqq">Edit Tip</h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.tipsupdate',base64_encode($tip->id)) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row">

                                    <div class="col-md-3 mb-3">
                                        <label for="title" class="form-label">Event Name</label>
                                        <input type="text" class="form-control" placeholder="Enter Title"
                                            value="{{ old('tip',$tip->title) }}" name="title">
                                        @if ($errors->has('title'))
                                        <span class="text-danger">{{ $errors->first('title') }}</span>
                                        @endif
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label for="tip" class="form-label">Tip</label>
                                        <input type="text" class="form-control" placeholder="Enter Tip"
                                            value="{{ old('tip',$tip->tip) }}" name="tip">
                                        @if ($errors->has('tip'))
                                        <span class="text-danger">{{ $errors->first('tip') }}</span>
                                        @endif
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label for="market_tip" class="form-label">Market Tip</label>
                                        <input type="text" class="form-control" placeholder="Enter Market Tip"
                                            value="{{ old('market_tip',$tip->market_tip) }}" name="market_tip">
                                        @if ($errors->has('market_tip'))
                                        <span class="text-danger">{{ $errors->first('market_tip') }}</span>
                                        @endif
                                    </div>


                                    <div class="col-md-3 mb-3">
                                        <label for="odds" class="form-label">Odds</label>
                                        <input type="text" class="form-control" placeholder="Enter Odds"
                                            value="{{ old('odds',$tip->odds) }}" name="odds">
                                        @if ($errors->has('odds'))
                                        <span class="text-danger">{{ $errors->first('odds') }}</span>
                                        @endif
                                    </div>


                                    <div class="col-md-3 mb-3">
                                        <label for="tip_type" class="form-label">Tip Type</label>

                                        <select name="tip_type" class="form-control">
                                            <option value="">Select Tip Type</option>
                                            <option value="Free" {{ old('tip_type', $tip->tip_type) == 'Free' ? 'selected' : '' }}>
                                                Free
                                            </option>
                                            <option value="Paid" {{ old('tip_type', $tip->tip_type) == 'Paid' ? 'selected' : '' }}>
                                                Paid
                                            </option>
                                        </select>

                                        @if ($errors->has('tip_type'))
                                        <span class="text-danger">{{ $errors->first('tip_type') }}</span>
                                        @endif
                                    </div>

                                    <div class="col-md-3 mb-3 d-flex align-items-end">
                                        <button type="submit" class="btn btn-primary submit_btn" style="margin-bottom:5px;">Submit</button>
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