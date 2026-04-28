<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Pegawai
        </h2>
    </x-slot>
    <div class="container mt-4">
        <div class="row mt-3">
            <div class="col-md-12">
                @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('hapus'))
                    <div class="alert alert-danger" role="alert">
                        {{ session('hapus') }}
                    </div>
                @endif
                <div class="mb-3">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#tambahPegawaiModal">
                        <i class="bi bi-plus-circle"></i> Tambah Pegawai
                    </button>
                </div>
                <div class="table-responsive ">
                    <table class="table" id="tbl_pegawai">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>No</th>
                                <th><i class="bi bi-person-badge"></i> NIP</th>
                                <th><i class="bi bi-person"></i> Nama</th>
                                <th><i class="bi bi-geo-alt"></i> Alamat</th>
                                <th><i class="bi bi-gender-ambiguous"></i> Gender</th>
                                <th>Tgl Lahir</th>
                                <th><i class="bi bi-telephone"></i> No Telp</th>
                                <th>Jabatan</th>
                                <th><i class="bi bi-people"></i> Staff</th>

                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pegawai as $index => $pegawai)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $pegawai->nip }}</td>
                                    <td>{{ $pegawai->nama }}</td>
                                    <td>{{ $pegawai->alamat }}</td>
                                    <td>{{ $pegawai->jenis_kelamin }}</td>
                                    <td>{{ $pegawai->tgl_lahir }}</td>
                                    <td>{{ $pegawai->telp }}</td>
                                    <td>{{ $pegawai->jabatan }}</td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group" aria-label="Basic example">
                                            <a href="{{ route('pegawai.show', $pegawai->id_pegawai) }}"
                                                class="btn btn-info mr-2"><i class="bi bi-eye"></i> Detail</a>
                                            <a href="{{ route('pegawai.edit', $pegawai->id_pegawai) }}"
                                                class="btn btn-warning mr-2"><i class="bi bi-pencil"></i> Edit</a>
                                            <form action="{{ route('pegawai.destroy', $pegawai->id_pegawai) }}"
                                                method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus pegawai ini?')"><i
                                                        class="bi bi-trash"></i> Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">
                                        <div class="alert alert-warning d-flex align-items-center justify-content-center"
                                            role="alert">
                                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                            Tidak ada data pegawai.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal untuk tambah pegawai -->
    <div class="modal fade" id="tambahPegawaiModal" tabindex="-1" role="dialog"
        aria-labelledby="tambahPegawaiModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahPegawaiModalLabel">Tambah Pegawai</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('pegawai.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="nip">NIP</label>
                            <input type="text" class="form-control" id="nip" name="nip" required>
                        </div>
                        <div class="form-group">
                            <label for="nama">Nama</label>
                            <input type="text" class="form-control" id="nama" name="nama" required>
                        </div>
                        <div class="form-group">
                            <label for="alamat">Alamat</label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="jenis_kelamin">Gender</label>
                            <select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="tgl_lahir">Tanggal Lahir</label>
                            <input type="date" class="form-control" id="tgl_lahir" name="tgl_lahir" required>
                        </div>
                        <div class="form-group">
                            <label for="telp">Telepon</label>
                            <input type="text" class="form-control" id="telp" name="telp" required>
                        </div>
                        <div class="form-group">
                            <label for="jabatan">Jabatan</label>
                            <input type="text" class="form-control" id="jabatan" name="jabatan" required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
