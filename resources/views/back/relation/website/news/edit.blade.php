@extends('layouts.app')

@section('css')
<link type="text/css" href="{{ asset('css/back/app/summernote-bs4.css') }}" rel="stylesheet">
<link type="text/css" href="{{ asset('css/back/app/selectize.css') }}" rel="stylesheet">
@endsection

@section('topJS')
<script src="{{ asset('js/back/app/selectize.js') }}"></script>
@endsection

@section('js')
<script src="{{ asset('js/back/app/summernote-bs4.min.js') }}"></script>
<script src="{{ asset('js/back/app/custom/berita.create.js') }}"></script>
@endsection

@section('bottomJS')
<script>
    var tagItems = [
        @foreach ($tags as $tag)
        {tags: "{{ $tag }}" },
        @endforeach
    ];

    var $textField = $('#input-tags').selectize({
        plugins: ['remove_button'],
        delimiter: ',',
        persist: false,
        createOnBlur: true,
        valueField: 'tags',
        labelField: 'tags',
        searchField: 'tags',
        options: [],
        onFocus: function(){
            var control = $textField[0].selectize;

            control.addOption(tagItems);
        },
        create: function(input) {
            return {
                tags: input,
            }
        }
    });
</script>
@endsection

@section('pageTitle')
<div class="row page-titles">
    <div class="col-md-5 align-self-center">
        <h4 class="text-themecolor">Berita</h4>
    </div>
    <div class="col-md-7 align-self-center text-right">
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Ubah data berita</h5>
				
				@if ($errors->any())
					<div class="alert alert-danger">
						<h3 class="text-danger"><i class="fa fa-exclamation-triangle"></i> Perhatian</h3> 
						Form isian masih ada yang salah!
					</div>
				@endif

				<form class="form" action="{{ route('app.relation.berita.update', $news) }}"  enctype="multipart/form-data" method="POST">
                    <div class="form-group mt-5 row {{ AppForm::className($errors, 'title') }}">
                        <label for="example-text-input" class="col-2 col-form-label text-right">Judul :</label>
                        <div class="col-10">
                            @csrf
                            @method("PUT")
							<input type="text" name="title" id="input-Default" class="form-control form-control-danger" value="{{ old('title', $news->title) }}" />
							{!!  AppForm::message($errors, 'title') !!}
                        </div>
                    </div>
                    <div class="form-group mt-3 row {{ AppForm::className($errors, 'content') }}">
                        <label for="example-text-input" class="col-2 col-form-label text-right">Isi :</label>
                        <div class="col-10">
							<textarea name="content" id="input-Default" class="form-control form-control-danger summernote">{{ old('content', $news->content) }}</textarea>
							{!!  AppForm::message($errors, 'content') !!}
                        </div>
                    </div>
                    <div class="form-group mt-5 row {{ AppForm::className($errors, 'tags') }}">
                        <label for="example-text-input" class="col-2 col-form-label text-right">Tag :</label>
                        <div class="col-10">
							<input type="text" name="tags" id="input-tags" class="form-control" value="{{ old('tags', $news->currentTag()) }}" />
                            {!!  AppForm::message($errors, 'tags') !!}
                        </div>
                    </div>
                    <div class="form-group mt-3 row {{ AppForm::className($errors, 'photo') }}">
                        <label for="example-text-input" class="col-2 col-form-label text-right">Photo :</label>
                        <div class="col-10">
							<img src="{{ $news->photoPath('small') }}" /><br/>
							<input type="file" name="photo" }}"/>
							{!!  AppForm::message($errors, 'photo') !!}
							<br/>
							<label>Judul gambar</label>
							<input type="text" name="photo_title" id="input-Default" class="form-control" value="{{ $news->photoTitle() }}" />
                        </div>
                    </div>
                    <div class="form-group mt-3 row">
                        <label for="example-email-input" class="col-2 col-form-label"></label>
                        <div class="col-10"> </div>
                    </div>
                    <div class="form-group mt-3 row">
                        <label for="example-email-input" class="col-2 col-form-label"></label>
                        <div class="col-10">
							<button type="submit" class="btn btn-primary">Update</button> <a class="btn btn-primary" href="{{ route('app.relation.berita.index') }}">Back</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection