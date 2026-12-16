{{-- روابط صفحات المدن. المتغيرات: $topic (مثلاً "ديكور")، $title، $except (slug مدينة تُستثنى) --}}
@php
  $topic = $topic ?? 'ديكور';
  $except = $except ?? null;
  $cities = collect(\App\Support\InternalLinks::CITIES)->except($except ? [$except] : []);
@endphp
<section class="section city-links-section">
  <div class="container" data-reveal="">
    <div class="section-head compact-head">
      <div>
        <div class="section-label"><i class="fa-solid fa-location-dot" style="margin-left:6px"></i> مناطق خدمتنا</div>
        <h2 class="section-title">{{ $title ?? $topic . ' في الجبيل والدمام والأحساء' }}</h2>
      </div>
    </div>
    <div class="city-links">
      @foreach($cities as $slug => $c)
        <a class="city-link" href="{{ url('/locations/' . $slug) }}">
          <i class="fa-solid fa-map-location-dot"></i>
          <span><strong>{{ $topic }} {{ $c['name'] }}</strong><small>{{ $c['region'] }}</small></span>
          <i class="fa-solid fa-arrow-left"></i>
        </a>
      @endforeach
    </div>
  </div>
</section>
