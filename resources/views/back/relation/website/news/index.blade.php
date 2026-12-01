@extends('layouts.app')

@section('css')
<link type="text/css" href="{{ asset('css/back/app/bootstrap-datepicker.min.css') }}" rel="stylesheet">
@endsection

@section('js')
<script src="{{ asset('js/back/app/bootstrap-datepicker.min.js') }}"></script>
@endsection

@section('pageTitle')
<div class="row page-titles">
    <div class="col-md-5 align-self-center">
        <h4 class="text-themecolor">Berita</h4>
    </div>
    <div class="col-md-7 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <a href="{{ route('app.relation.berita.create') }}" class="btn btn-info d-none d-lg-block m-l-15"><i class="fa fa-plus-circle"></i> Create New</a>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Daftar berita</h5>

                <form class="input-form" action="{{ route('app.relation.berita.search') }}" method="GET">
                    <div class="row">
                        <div class="col-lg-6">

                        </div>
                        <div class="col-lg-6">
                            <div class="input-group mb-3">
                                <input type="text" name="q" class="form-control" placeholder="" aria-label="" aria-describedby="basic-addon1" value="{{ request()->query('q') ? request()->query('q') : "" }}">
                                <div class="input-group-append">
                                    <button class="btn btn-info" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <div class="table-responsive m-t-0">
                    <table id="myTable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                              <th>No.</th>
                              <th>Judul</th>
                              <th>Penulis</th>
                              <th>Dibuat</th>
                              <th>Status Penerbitan</th>
                              <th>Pemeriksa</th>
                              <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($allNews as $index => $news)
                                <tr>
                                  <td>{{ $allNews->firstItem() + $index }}</td>
                                  <td>{{ $news->title }}</td>
                                  <td>{{ $news->authorName() }}</td>
                                  <td>{{ $news->createdDate() }}</td>
                                  <td><label class="label label-{{ $news->labelColor() }}">{{ $news->publishStatus() }}</label></td>
                                  <td>{{ $news->correctorName() }}</td>
                                  <td>
                                      <div class="text-center">
                                          <div class="btn-group" role="group" aria-label="First group">
                                              <a href="{{ route('app.relation.berita.show', $news) }}" class="btn btn-secondary"><i class="ti-eye"></i></a>
                                              <a href="{{ route('app.relation.berita.edit', $news) }}" class="btn btn-secondary"><i class="ti-pencil"></i></a>
                                              <a href="{{ route('app.relation.berita.destroy', $news) }}" class="btn btn-secondary" onclick="event.preventDefault(); confirm('Are you sure?') ? $('#news-form-{{ $news->id }}').submit() : false;"><i class="ti-trash"></i></a>
                                          </div>
                                      </div>
                                      <form action="{{ route('app.relation.berita.destroy', $news) }}" method="POST" id="news-form-{{ $news->id }}">
                                          @csrf
                                          @method("DELETE")
                                      </form>
                                  </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $allNews->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
