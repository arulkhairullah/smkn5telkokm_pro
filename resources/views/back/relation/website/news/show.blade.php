@extends('layouts.app')

@section('css')
<link type="text/css" href="{{ asset('css/back/app/jquery-ui.css') }}" rel="stylesheet">
@endsection

@section('js')
<script src="{{ asset('js/back/app/jquery-ui.min.js') }}"></script>
<script src="{{ asset('js/back/app/custom/berita.show.js') }}"></script>
@endsection

@section('pageTitle')
<div class="row page-titles">
    <div class="col-md-5 align-self-center">
        <h4 class="text-themecolor">Berita</h4>
    </div>
    <div class="col-md-7 align-self-center text-right">
		<div class="d-flex justify-content-end align-items-center">
			<div class="btn-group dropleft">
				<button type="button" class="btn btn-info dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					Pilihan
				</button>
				<div id="pilihan-status-berita" class="dropdown-menu" x-placement="bottom-start">
					@if ($news->isPublished())
						<a href='#' class="dropdown-item" onclick='suspendNews({{$news->id}}); return false;'>Berhentikan berita ini</a>
					@else
						<a href='#' class="dropdown-item" onclick='publishNews({{$news->id}}); return false;'>Terbitkan berita ini</a>
					@endif
				</div>
			</div>
		</div>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Lihat data berita</h5>
				<div class="form-group mt-5 row">
					<label for="example-text-input" class="col-2 col-form-label text-right">Judul :</label>
					<div class="col-10">
						<label class="col-form-label">{{ $news->title }}</label>
					</div>
				</div>
				<div class="form-group mt-3 row">
					<label for="example-text-input" class="col-2 col-form-label text-right">Status Penerbitan :</label>
					<div class="col-10">
						<label class="col-form-label"><label id="status-sp-{{ $news->id }}" class="label label-{{ $news->labelColor() }}"> {{ $news->publishStatus() }}</label></label>
					</div>
				</div>
				<div class="form-group mt-3 row">
					<label for="example-text-input" class="col-2 col-form-label text-right">Isi :</label>
					<div class="col-10">
						<label class="col-form-label">{!! $news->content !!}</label>
					</div>
				</div>
				<div class="form-group mt-3 row">
					<label for="example-text-input" class="col-2 col-form-label text-right">Penulis :</label>
					<div class="col-10">
						<label class="col-form-label">{{ $news->authorName() }}</label>
					</div>
				</div>
				<div class="form-group mt-3 row">
					<label for="example-text-input" class="col-2 col-form-label text-right">Photo :</label>
					<div class="col-10">
						<img src="{{ $news->photoPath('medium') }}" /><br/>
                        <cite title="Source Title">{{ $news->photoTitle() }}</cite>
					</div>
				</div>
				<div class="form-group mt-3 row">
					<label for="example-email-input" class="col-2 col-form-label"> </label>
					<div class="col-10"> </div>
				</div>
				<div class="form-group mt-3 row">
					<label for="example-email-input" class="col-2 col-form-label"></label>
					<div class="col-10">
						<a href="{{ route('app.relation.berita.index') }}" class="btn btn-primary">Back</a> &nbsp; <a href="{{ route('app.relation.berita.edit', $news) }}" class="btn btn-primary">Edit</a>
					</div>
				</div>
            </div>
        </div>
    </div>
</div>
@endsection
