@extends('layouts.app')

@section('title', 'Lỗi máy chủ')

@section('content')
<section class="paper-bg min-h-[60vh] grid place-items-center py-20">
    <div class="text-center px-4 reveal in max-w-2xl">
        <div class="font-display text-[10rem] md:text-[14rem] leading-none text-cand-red">500</div>
        <span class="rule-gold center"></span>
        <h1 class="font-display text-3xl md:text-4xl text-cand-navy">Đã có lỗi xảy ra</h1>
        <p class="mt-3 text-cand-inkSoft">Hệ thống đang gặp sự cố. Chúng tôi đã được thông báo và sẽ khắc phục sớm nhất. Vui lòng thử lại sau.</p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a href="{{ route('home') }}" class="btn-primary"><i class="fa-solid fa-house"></i> Về trang chủ</a>
            <button onclick="window.location.reload()" class="btn-secondary"><i class="fa-solid fa-rotate"></i> Tải lại trang</button>
        </div>
    </div>
</section>
@endsection
