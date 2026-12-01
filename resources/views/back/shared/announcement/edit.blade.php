@extends('layouts.panel')

@section('css')
<link type="text/css" href="{{ asset('css/panel/bootstrap-wysihtml5.css') }}" rel="stylesheet">
<link type="text/css" href="{{ asset('css/panel/bootstrap-datepicker.min.css') }}" rel="stylesheet">
@endsection

@section('js')
<script src="{{ asset('js/panel/tinymce.min.js') }}"></script>
<script src="{{ asset('js/panel/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('js/panel/custom/pengumuman.create.js') }}"></script>
@endsection

@section('pageTitle')
<div class="row page-titles">
    <div class="col-md-5 align-self-center">
        <h4 class="text-themecolor">Pengumuman</h4>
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
                <h5 class="card-title">Ubah data pengumuman</h5>
				
				@if ($errors->any())
					<div class="alert alert-danger">
						<h3 class="text-danger"><i class="fa fa-exclamation-triangle"></i> Perhatian</h3> 
						Form isian masih ada yang salah!
					</div>
				@endif

				<form class="form" action="{{ route('pengumuman.update', $announcement) }}"  enctype="multipart/form-data" method="POST">
                    <div class="form-group mt-5 row {{ PanelFormError::className($errors, 'title') }}">
                        <label for="example-text-input" class="col-4 col-form-label text-right">Judul :</label>
                        <div class="col-8">
							@csrf
							@method("PUT")
							<input type="text" name="title" id="input-Default" class="form-control form-control-danger" value="{{ old('title', $announcement->title) }}" />
							{!!  PanelFormError::message($errors, 'title') !!}
                        </div>
                    </div>
                    <div class="form-group mt-3 row {{ PanelFormError::className($errors, 'begin') }}">
                        <label for="example-text-input" class="col-4 col-form-label text-right">Mulai :</label>
                        <div class="col-8">
							<div class="input-group">
								<input type="text" name="begin" autocomplete="off" placeholder="Pilih tanggal" id="announcement-begindate-archive" class="form-control form-control-danger" value="{{ old('begin', $announcement->beginDate()) }}" />
								<div class="input-group-append">
									<span class="input-group-text"><i class="icon-calender"></i></span>
								</div>
							</div>
							{!!  PanelFormError::message($errors, 'begin') !!}
                        </div>
                    </div>
                    <div class="form-group mt-3 row {{ PanelFormError::className($errors, 'end') }}">
                        <label for="example-text-input" class="col-4 col-form-label text-right">Akhir :</label>
                        <div class="col-8">
							<div class="input-group">
								<input type="text" name="end" autocomplete="off" placeholder="Pilih tanggal" id="announcement-enddate-archive" class="form-control form-control-danger" value="{{ old('end', $announcement->endDate()) }}" />
								<div class="input-group-append">
									<span class="input-group-text"><i class="icon-calender"></i></span>
								</div>
							</div>
							{!!  PanelFormError::message($errors, 'end') !!}
                        </div>
                    </div>
                    <div class="form-group mt-3 row {{ PanelFormError::className($errors, 'content') }}">
                        <label for="example-text-input" class="col-4 col-form-label text-right">Isi :</label>
                        <div class="col-8">
							<textarea name="content" id="mymce" class="form-control form-control-danger summernote">{{ old('content', $announcement->content) }}</textarea>
							{!!  PanelFormError::message($errors, 'content') !!}
                        </div>
                    </div>
                    <div class="form-group mt-3 row {{ PanelFormError::className($errors, 'photo') }}">
                        <label for="example-text-input" class="col-4 col-form-label text-right">Photo :</label>
                        <div class="col-8">
							<img src="{{ $announcement->photoPath('small') }}" /><br/>
							<input type="file" name="photo" }}"/>
							{!!  PanelFormError::message($errors, 'photo') !!}
							<br/>
							<label>Judul gambar</label>
							<input type="text" name="photo_title" id="input-Default"  class="form-control" value="{{ $announcement->photoTitle() }}" />
                        </div>
                    </div>
                    <div class="form-group mt-3 row">
                        <label for="example-email-input" class="col-4 col-form-label text-right">Link :</label>
                        <div class="col-8">
							<div id="announcement-add-links">
								@foreach ($announcement->links as $link)
									<div id="announcement-add-link-{{ $link->id.$announcement->id }}" class="row" style="margin-bottom:15px;">
										<div class="col-md-4">
											<input type="text" name="link[{{ $link->id.$announcement->id }}][name]" class="form-control" value="{{ $link->name }}">
										</div>
										<div class="col-md-4">
											<input type="text" name="link[{{ $link->id.$announcement->id }}][url]" class="form-control" value="{{ $link->url }}">
										</div>
										<div class="col-md-2">
											<a href="#" onclick="removeLink({{ $link->id.$announcement->id }}); return false;">Delete</a>
										</div>
									</div>	
								@endforeach
							</div>
							<label class="col-form-label">
								<a href="#" onclick="addLink(); return false;">Tambahkan link?</a>
							</label>
						</div>
                    </div>
                    <div class="form-group mt-3 row">
                        <label for="example-email-input" class="col-4 col-form-label"></label>
                        <div class="col-8"> </div>
                    </div>
                    <div class="form-group mt-3 row">
                        <label for="example-email-input" class="col-4 col-form-label"></label>
                        <div class="col-8">
							<button type="submit" class="btn btn-primary">Update</button> <a class="btn btn-primary" href="{{ route('pengumuman.index') }}">Back</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection