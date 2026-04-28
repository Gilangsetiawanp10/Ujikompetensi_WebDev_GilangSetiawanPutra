<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Home
        </h2>
    </x-slot>
    <div class="flex justify-center items-center bg-gray-100 py-12">
        <div class="max-w-md sm:max-w-lg md:max-w-2xl lg:max-w-4xl w-full px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-2xl overflow-hidden">
                <div class="p-6 flex flex-col sm:flex-row items-center space-y-4 sm:space-y-0 sm:space-x-4 border-b">
                    <img src="{{ asset('img/welcome.jpg') }}" alt="Welcome" class="w-24 h-24 sm:w-32 sm:h-32 rounded-full object-cover">
                    <h1 class="text-xl sm:text-2xl font-semibold text-gray-900 text-center sm:text-left">
                        {{ __('Selamat datang ' . Auth::user()->name . ' di aplikasi pengelolaan pegawai') }}
                    </h1>
                </div>
                <div class="p-6 text-gray-700 text-center sm:text-left">
                    <p class="text-base sm:text-lg">Kelola data pegawai dengan mudah dan efisien menggunakan fitur-fitur terbaru.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>