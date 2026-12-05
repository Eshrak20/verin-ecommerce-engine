<header class="nav container">
    <a class="brand" href="{{ route('home') }}" aria-label="{{ $content['brand']['name'] }} home"><span class="brand-mark">V</span><span>{{ $content['brand']['name'] }}</span></a>
    <nav class="nav-links" aria-label="Main navigation">@foreach ($content['navigation'] as $item)<a href="{{ $item['href'] }}">{{ $item['label'] }}</a>@endforeach</nav>
    <div class="nav-actions"><a class="text-link nav-demo" href="{{ route('filament.admin.pages.dashboard') }}" target="_blank" rel="noopener">See Demo <span>↗</span></a><a class="button button--small button--dark nav-cta" href="#contact">Start a conversation <span>↗</span></a></div>
</header>
