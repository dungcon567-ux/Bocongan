<?php echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n"; ?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
<channel>
    <title>Bộ Công an Việt Nam — Tin tức &amp; Sự kiện</title>
    <link>{{ route('home') }}</link>
    <atom:link href="{{ url('/feed') }}" rel="self" type="application/rss+xml"/>
    <description>Cổng thông tin điện tử chính thức Bộ Công an</description>
    <language>vi-VN</language>
    <lastBuildDate>{{ now()->toRfc822String() }}</lastBuildDate>
    @foreach($posts as $p)
    <item>
        <title>{{ $p->title }}</title>
        <link>{{ route('posts.show', $p->slug) }}</link>
        <guid isPermaLink="true">{{ route('posts.show', $p->slug) }}</guid>
        <pubDate>{{ $p->published_at?->toRfc822String() }}</pubDate>
        <category>{{ $p->category->name }}</category>
        <description><![CDATA[{{ $p->excerpt }}]]></description>
    </item>
    @endforeach
</channel>
</rss>
