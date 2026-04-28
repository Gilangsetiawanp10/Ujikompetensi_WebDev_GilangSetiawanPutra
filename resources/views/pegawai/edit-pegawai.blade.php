<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Pegawai
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <h2 class="text-lg font-medium text-gray-900">
                    Edit Data Pegawai
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    Perbarui data pegawai untuk memastikan informasi tetap akurat.
                </p>
                <form method="POST" enctype="multipart/form-data"
                    action="{{ route('pegawai.update', $pegawai->id_pegawai) }}" class="mt-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <x-input-label for="nip" :value="__('NIP')" />
                        <x-text-input id="nip" name="nip" type="text" class="mt-1 block w-full"
                            placeholder="Masukkan NIP" value="{{ old('nip', $pegawai->nip) }}" required />
                        <x-input-error :messages="$errors->get('nip')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="nama" :value="__('Nama')" />
                        <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full"
                            placeholder="Masukkan Nama Pegawai" value="{{ old('nama', $pegawai->nama) }}" required />
                        <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="alamat" :value="__('Alamat')" />
                        <textarea class="form-control mt-1 block w-full" id="alamat" name="alamat" rows="4"
                            placeholder="Masukkan Alamat" required>{{ old('alamat', $pegawai->alamat) }}</textarea>
                        <x-input-error :messages="$errors->get('alamat')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="telp" :value="__('Telepon')" />
                        <x-text-input id="telp" name="telp" type="text" class="mt-1 block w-full"
                            placeholder="08xxxxxxxx" value="{{ old('telp', $pegawai->telp) }}" required />
                        <x-input-error :messages="$errors->get('telp')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="jenis_kelamin" :value="__('Jenis Kelamin')" />
                        <select class="form-select mt-1 block w-full" id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="Laki-laki" @selected($pegawai->jenis_kelamin == 'Laki-laki')>Laki-laki</option>
                            <option value="Perempuan" @selected($pegawai->jenis_kelamin == 'Perempuan')>Perempuan</option>
                        </select>
                        <x-input-error :messages="$errors->get('jenis_kelamin')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="jabatan" :value="__('Jabatan')" />
                        <x-text-input id="jabatan" name="jabatan" type="text" class="mt-1 block w-full"
                            placeholder="Masukkan Jabatan" value="{{ old('jabatan', $pegawai->jabatan) }}" required />
                        <x-input-error :messages="$errors->get('jabatan')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="tgl_lahir" :value="__('Tanggal Lahir')" />
                        <x-text-input id="tgl_lahir" name="tgl_lahir" type="date" class="mt-1 block w-full"
                            value="{{ old('tgl_lahir', $pegawai->tgl_lahir) }}" required />
                        <x-input-error :messages="$errors->get('tgl_lahir')" class="mt-2" />
                    </div>

                    <div class="text-end">
                        <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">Batal</a>
                        <x-primary-button>{{ __('Simpan') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
