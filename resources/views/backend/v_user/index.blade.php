@extends('backend.v_layouts.app')
@section('content')
<div class="row">
    <div class="col-12">
        <a href="{{ route('backend.user.create') }}">
            <button type="button" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah</button>
        </a>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $judul }}</h5>
                <div class="table-responsive">
                    <table id="zero_config" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>Email</th>
                                <th>Nama</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($index as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="text-center">
                                    @if ($row->foto)
                                        <img src="{{ asset('storage/img-user/' . $row->foto) }}" alt="user" class="rounded-circle" width="45" height="45" style="object-fit: cover;">
                                    @else
                                        <img src="{{ asset('backend/images/img-default.jpg') }}" alt="user" class="rounded-circle" width="45" height="45" style="object-fit: cover;">
                                    @endif
                                </td>
                                <td>{{ $row->email }}</td>
                                <td>{{ $row->nama }}</td>
                                <td>
                                    @if ($row->role == 1)
                                        <span class="badge badge-success">Super Admin</span>
                                    @elseif($row->role == 0)
                                        <span class="badge badge-primary">Admin</span>
                                    @elseif($row->role == 2)
                                        <span class="badge badge-warning">Kasir</span>
                                    @elseif($row->role == 3)
                                        <span class="badge badge-info">Manajer</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('backend.user.edit', $row->id) }}" title="Ubah Data">
                                        <button type="button" class="btn btn-cyan btn-sm"><i class="far fa-edit"></i> Ubah</button>
                                    </a>

                                    <form method="POST" action="{{ route('backend.user.destroy', $row->id) }}" style="display: inline-block;">
                                        @method('delete')
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm show_confirm" data-konf-delete="{{ $row->nama }}" title="Hapus Data">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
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
