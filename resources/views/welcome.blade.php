@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
    <div class="text-center py-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Selamat Datang</h1>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
            Ini adalah aplikasi Company Profile sederhana menggunakan Laravel + Tailwind CSS.
            Dibuat untuk praktikum Pemrograman Web.
        </p>

        <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 text-left">
            <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Dashboard</h3>
                <p class="text-gray-600 text-sm">Halaman utama company profile</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Profile</h3>
                <p class="text-gray-600 text-sm">Data diri dan informasi personal</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">About</h3>
                <p class="text-gray-600 text-sm">Tentang perusahaan / organisasi</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Education</h3>
                <p class="text-gray-600 text-sm">Riwayat pendidikan</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Projects</h3>
                <p class="text-gray-600 text-sm">Portofolio project</p>
            </div>
        </div>
    </div>
@endsection