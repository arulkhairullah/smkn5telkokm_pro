@extends('layouts.app')

@section('css')
<link type="text/css" href="{{ asset('css/back/app/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
<link type="text/css" href="{{ asset('css/back/app/bootstrap-datepicker.min.css') }}" rel="stylesheet">
@endsection

@section('js')
<script src="{{ asset('js/back/app/datatables.min.js') }}"></script>
<script src="{{ asset('js/back/app/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('js/back/app/custom/pengumuman.index.js') }}"></script>
@endsection

@section('bottomJS')
<script>
    $(function() {
        $('#myTable').DataTable();
    });
</script>
@endsection

@section('pageTitle')
<div class="row page-titles">
    <div class="col-md-5 align-self-center">
        <h4 class="text-themecolor">Pengumuman</h4>
    </div>
    <div class="col-md-7 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <a href="{{ route('app.shared.pengumuman.create') }}" class="btn btn-info d-none d-lg-block m-l-15"><i class="fa fa-plus-circle"></i> Create New</a>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Daftar pengumuman</h5>
                <div class="row">
                  <form class="form-inline" action="#">
                    <div class="col-md-8">
                        <div class="input-group">
                          <input type="text" id="announcement-date-archive" class="form-control" placeholder="Pilih Arsip" value="{{ $time }}" data-dtp="dtp_tcq6o" />
                          <div class="input-group-append">
                            <span class="input-group-text"><i class="icon-calender"></i></span>
                          </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                      <a href="#" class="btn btn-success" onclick="showArchive(this);">Tampilkan</a>
                    </div>
                  </form>
                </div>
                <div class="table-responsive m-t-0">
                    <table id="myTable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                              <th>No.</th>
                              <th>Judul</th>
                              <th>Pembuat</th>
                              <th>Dari</th>
                              <th>Sampai</th>
                              <th>Status Penerbitan</th>
                              <th>Pemeriksa</th>
                              <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($announcements as $index => $announcement)
                                <tr>
                                  <td>{{ ++$index }}</td>
                                  <td>{{ $announcement->title }}</td>
                                  <td>{{ $announcement->authorName() }}</td>
                                  <td>{{ $announcement->beginDate() }}</td>
                                  <td>{{ $announcement->endDate() }}</td>
                                  <td><label class="label label-{{ $announcement->labelColor() }}">{{ $announcement->publishStatus() }}</label></td>
                                  <td>{{ $announcement->correctorName() }}</td>
                                  <td>
                                      <div class="text-center">
                                          <div class="btn-group" role="group" aria-label="First group">
                                              <a href="{{ route('app.shared.pengumuman.show', $announcement) }}" class="btn btn-secondary"><i class="ti-eye"></i></a>
                                              <a href="{{ route('app.shared.pengumuman.edit', $announcement) }}" class="btn btn-secondary"><i class="ti-pencil"></i></a>
                                              <a href="{{ route('app.shared.pengumuman.destroy', $announcement) }}" class="btn btn-secondary" onclick="event.preventDefault(); confirm('Are you sure?') ? $('#form-berita-{{ $announcement->id }}').submit() : false;"><i class="ti-trash"></i></a>
                                          </div>
                                      </div>
                                      <form action="{{ route('app.shared.pengumuman.destroy', $announcement) }}" method="POST" id="form-berita-{{ $announcement->id }}">
                                          @csrf
                                          @method("DELETE")
                                      </form>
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
@endsection
