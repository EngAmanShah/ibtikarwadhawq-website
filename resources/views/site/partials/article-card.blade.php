@php $d = media_dimensions($a['image']); $tag = ($headingTag ?? 'h3') === 'h2' ? 'h2' : 'h3'; @endphp
<article class="article-card">
  <a class="article-card-media" href="{{ url('/articles/' . $a['slug']) }}" tabindex="-1" aria-hidden="true">
    <img alt="{{ $a['title'] }}" src="{{ media($a['image']) }}"@if($d) width="{{ $d['width'] }}" height="{{ $d['height'] }}"@endif{!! ! empty($eager) ? ' fetchpriority="high"' : ' loading="lazy"' !!} decoding="async"{!! img_srcset($a['image']) !!} sizes="(max-width: 900px) 92vw, 380px" />
  </a>
  <div class="article-card-body">
    <{{ $tag }} class="article-card-title"><a href="{{ url('/articles/' . $a['slug']) }}">{{ $a['title'] }}</a></{{ $tag }}>
    <p>{{ \Illuminate\Support\Str::limit($a['description'], 130) }}</p>
    <a class="article-card-more" href="{{ url('/articles/' . $a['slug']) }}">اقرأ المقال<span class="sr-only"> {{ $a['title'] }}</span> <i class="fa-solid fa-arrow-left"></i></a>
  </div>
</article>
