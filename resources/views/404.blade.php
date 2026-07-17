@extends('layouts.master')

@section('title', '404 - Halaman Tidak Ditemukan')

@section('content')
    <!-- 404 Error Text -->
    <div class="text-center">
        <div class="error mx-auto" data-text="404">404</div>
        <p class="lead text-gray-800 mb-5">Halaman Tidak Ditemukan</p>
        <p class="text-gray-500 mb-0">Halaman yang Anda cari tidak ditemukan.</p>
        <a href="{{ route('dashboard') }}" class="btn btn-primary mt-3">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>
@endsection

@push('styles')
    <!-- Optional: tambahan styling jika diperlukan, tapi style .error sudah ada di sb-admin-2.min.css -->
    <style>
        .error {
            color: #5a5c69;
            font-size: 7rem;
            position: relative;
            line-height: 1;
            width: 12.5rem;
        }
        .error:before {
            content: attr(data-text);
            position: absolute;
            left: -2px;
            text-shadow: 1px 0 0 #e74a3b;
            top: 0;
            color: #5a5c69;
            background: #f8f9fc;
            overflow: hidden;
            clip: rect(0, 900px, 0, 0);
            animation: noise-anim 2s infinite linear alternate-reverse;
        }
        .error:after {
            content: attr(data-text);
            position: absolute;
            left: 2px;
            text-shadow: -1px 0 0 #4e73df;
            top: 0;
            color: #5a5c69;
            background: #f8f9fc;
            overflow: hidden;
            clip: rect(0, 900px, 0, 0);
            animation: noise-anim 2s infinite linear alternate-reverse;
        }
        @keyframes noise-anim {
            0% { clip: rect(24px, 9999px, 30px, 0); }
            5% { clip: rect(70px, 9999px, 12px, 0); }
            10% { clip: rect(64px, 9999px, 19px, 0); }
            15% { clip: rect(8px, 9999px, 74px, 0); }
            20% { clip: rect(68px, 9999px, 98px, 0); }
            25% { clip: rect(61px, 9999px, 62px, 0); }
            30% { clip: rect(40px, 9999px, 80px, 0); }
            35% { clip: rect(60px, 9999px, 76px, 0); }
            40% { clip: rect(29px, 9999px, 15px, 0); }
            45% { clip: rect(45px, 9999px, 43px, 0); }
            50% { clip: rect(19px, 9999px, 95px, 0); }
            55% { clip: rect(53px, 9999px, 55px, 0); }
            60% { clip: rect(97px, 9999px, 53px, 0); }
            65% { clip: rect(20px, 9999px, 68px, 0); }
            70% { clip: rect(16px, 9999px, 33px, 0); }
            75% { clip: rect(41px, 9999px, 22px, 0); }
            80% { clip: rect(83px, 9999px, 53px, 0); }
            85% { clip: rect(27px, 9999px, 46px, 0); }
            90% { clip: rect(20px, 9999px, 37px, 0); }
            95% { clip: rect(20px, 9999px, 70px, 0); }
            100% { clip: rect(47px, 9999px, 57px, 0); }
        }
    </style>
@endpush