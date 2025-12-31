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
                <div class="col-lg-12">
                    @include('alertmessage')
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title faqq">Edit Terms & Condition</h3>
                        </div>
                        <div class="card-body">
                            <form action="{{route('admin.term.edit',base64_encode($term->id))}}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group mb-3">
                                            <label class="col-form-label">Description</label>
                                            <textarea id="editor" class="form-control" name="description" rows="15">{!!$term->description!!}</textarea>
                                            @if($errors->has('description'))
                                            <span class="text-danger">{{$errors->first('description')}}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary ms-auto" style="background-color:#198754f5; border: none;">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
@section('script')
<script src="https://cdn.ckeditor.com/ckeditor5/41.2.0/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#editor'))
        .then(editor => {
            console.log('CKEditor loaded', editor);
        })
        .catch(error => {
            console.error('Error initializing CKEditor:', error);
        });
</script>
@endsection