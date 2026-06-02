@extends('layouts.app')

@section('title', 'Không có quyền truy cập')

@section('content')
<section class="paper-bg min-h-[60vh] grid place-items-center py-20">
    <div class="text-center px-4 reveal in max-w-2xl">
        <div class="font-display text-[10rem] md:text-[14rem] leading-none text-cand-red">403</div>
        <span class="rule-gold center"></span>
        <h1 class="font-display text-3xl md:text-4xl text-cand-navy">Không có quyền truy cập</h1>
        <p class="mt-3 text-cand-inkSoft">{{ $exception->getMessage() ?: 'Bạn không có quyền truy cập trang này.' }}</p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a href="{{ route('home') }}" class="btn-primary"><i class="fa-solid fa-house"></i> Về trang chủ</a>
            <a href="{{ route('login') }}" class="btn-secondary"><i class="fa-solid fa-right-to-bracket"></i> Đăng nhập</a>
        </div>
    </div>
</section>
@endsection
