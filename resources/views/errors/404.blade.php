@extends('layouts.app')

@section('title', 'Không tìm thấy trang')

@section('content')
    <section class="paper-bg min-h-[60vh] grid place-items-center py-20">
        <div class="text-center px-4 reveal in max-w-2xl">
            <div class="font-display text-[10rem] md:text-[14rem] leading-none text-cand-red">404</div>
            <span class="rule-gold center"></span>
            <h1 class="font-display text-3xl md:text-4xl text-cand-navy">Không tìm thấy trang</h1>
            <p class="mt-3 text-cand-inkSoft">Trang bạn yêu cầu không tồn tại hoặc đã được di chuyển đến địa chỉ khác.</p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('home') }}" class="btn-primary"><i class="fa-solid fa-house"></i> Về trang chủ</a>
                <a href="{{ route('posts.index') }}" class="btn-secondary"><i class="fa-solid fa-newspaper"></i> Đọc tin tức</a>
            </div>
        </div>
    </section>
@endsection
