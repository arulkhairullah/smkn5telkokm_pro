@extends('layouts.app')

@section('css')
<link type="text/css" href="{{ asset('css/back/app/jquery-ui.css') }}" rel="stylesheet">
@endsection

@section('js')
<script src="{{ asset('js/back/app/jquery-ui.min.js') }}"></script>
<script src="{{ asset('js/back/app/custom/pengumuman.show.js') }}"></script>
@endsection

@section('pageTitle')
<div class="row page-titles">
    <div class="col-md-5 align-self-center">
        <h4 class="text-themecolor">Pengumuman</h4>
    </div>
    <div class="col-md-7 align-self-center text-right">
		<div class="d-flex justify-content-end align-items-center">
			<div class="btn-group dropleft">
				<button type="button" class="btn btn-info dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					Pilihan
				</button>
				<div id="pilihan-status-berita" class="dropdown-menu" x-placement="bottom-start">
					@if ($announcement->isPublished())
						<a href='#' class="dropdown-item" onclick='suspendAnnouncement({{$announcement->id}}); return false;'>Berhentikan pengumuman ini</a>
					@else
						<a href='#' class="dropdown-item" onclick='publishAnnouncement({{$announcement->id}}); return false;'>Terbitkan pengumuman ini</a>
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
                <h5 class="card-title">Lihat data pengumuman</h5>
				<div class="form-group mt-5 row">
					<label for="example-text-input" class="col-4 col-form-label text-right">Judul :</label>
					<div class="col-8">
						<label class="col-form-label">{{ $announcement->title }}</label>
					</div>
				</div>
				<div class="form-group mt-3 row">
					<label for="example-text-input" class="col-4 col-form-label text-right">Status Penerbitan :</label>
					<div class="col-8">
						<label class="col-form-label"><label id="status-sp-{{ $announcement->id }}" class="label label-{{ $announcement->labelColor() }}"> {{ $announcement->publishStatus() }}</label></label>
					</div>
				</div>
				<div class="form-group mt-3 row">
					<label for="example-text-input" class="col-4 col-form-label text-right">Isi :</label>
					<div class="col-8">
						<label class="col-form-label">{!! $announcement->content !!}</label>
					</div>
				</div>
				<div class="form-group mt-3 row">
					<label for="example-text-input" class="col-4 col-form-label text-right">Penulis :</label>
					<div class="col-8">
						<label class="col-form-label">{{ $announcement->authorName() }}</label>
					</div>
				</div>
				<div class="form-group mt-3 row">
					<label for="example-text-input" class="col-4 col-form-label text-right">Mulai :</label>
					<div class="col-8">
						<label class="col-form-label">{{ $announcement->beginDate() }}</label>
					</div>
				</div>
				<div class="form-group mt-3 row">
					<label for="example-text-input" class="col-4 col-form-label text-right">Akhir :</label>
					<div class="col-8">
						<label class="col-form-label">{{ $announcement->endDate() }}</label>
					</div>
				</div>
				<div class="form-group mt-3 row">
					<label for="example-text-input" class="col-4 col-form-label text-right">Photo :</label>
					<div class="col-8">
						<img src="{{ $announcement->photoPath('medium') }}" /><br/>
                        <cite title="Source Title">{{ $announcement->photoTitle() }}</cite>
					</div>
				</div>
				<div class="form-group mt-3 row">
					<label for="example-text-input" class="col-4 col-form-label text-right">Link :</label>
					<div class="col-8">
						@foreach ($announcement->links as $link)
							<p class="form-control-static"><a href="{{ $link->url }}" target="_blank">{{ $link->name }}</a></p>
						@endforeach
					</div>
				</div>
				<div class="form-group mt-3 row">
					<label for="example-email-input" class="col-4 col-form-label"> </label>
					<div class="col-8"> </div>
				</div>
				<div class="form-group mt-3 row">
					<label for="example-email-input" class="col-4 col-form-label"></label>
					<div class="col-8">
						<a href="{{ route('app.shared.pengumuman.index') }}" class="btn btn-primary">Back</a> &nbsp; <a href="{{ route('app.shared.pengumuman.edit', $announcement) }}" class="btn btn-primary">Edit</a>
					</div>
				</div>
            </div>
        </div>
    </div>
</div>
@endsection
