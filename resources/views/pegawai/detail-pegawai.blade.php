<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Pegawai
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Pegawai</h3>
                <table class="table-auto w-full border-collapse border border-gray-300">
                    <tbody>
                        <tr>
                            <td class="border border-gray-300 p-2 font-semibold">NIP</td>
                            <td class="border border-gray-300 p-2">{{ $pegawai->nip }}</td>
                        </tr>
                        <tr>
                            <td class="border border-gray-300 p-2 font-semibold">Nama</td>
                            <td class="border border-gray-300 p-2">{{ $pegawai->nama }}</td>
                        </tr>
                        <tr>
                            <td class="border border-gray-300 p-2 font-semibold">Alamat</td>
                            <td class="border border-gray-300 p-2">{{ $pegawai->alamat }}</td>
                        </tr>
                        <tr>
                            <td class="border border-gray-300 p-2 font-semibold">Jenis Kelamin</td>
                            <td class="border border-gray-300 p-2">{{ $pegawai->jenis_kelamin }}</td>
                        </tr>
                        <tr>
                            <td class="border border-gray-300 p-2 font-semibold">Tanggal Lahir</td>
                            <td class="border border-gray-300 p-2">{{ $pegawai->tgl_lahir }}</td>
                        </tr>
                        <tr>
                            <td class="border border-gray-300 p-2 font-semibold">Telepon</td>
                            <td class="border border-gray-300 p-2">{{ $pegawai->telp }}</td>
                        </tr>
                        <tr>
                            <td class="border border-gray-300 p-2 font-semibold">Jabatan</td>
                            <td class="border border-gray-300 p-2">{{ $pegawai->jabatan }}</td>
                        </tr>
                    </tbody>
                </table>
                <div class="text-end mt-4">
                    <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>