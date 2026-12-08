@if ($paginator->hasPages())
<nav class="f4g-pagination" role="navigation" aria-label="Pagination">
  <p class="f4g-pagination-meta">
    Showing
    <strong>{{ $paginator->firstItem() }}</strong>
    to
    <strong>{{ $paginator->lastItem() }}</strong>
    of
    <strong>{{ $paginator->total() }}</strong>
    results
  </p>

  <div class="f4g-pagination-links">
    @if ($paginator->onFirstPage())
      <span class="f4g-page-btn is-disabled" aria-disabled="true">« Previous</span>
    @else
      <a class="f4g-page-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev">« Previous</a>
    @endif

    @foreach ($elements as $element)
      @if (is_string($element))
        <span class="f4g-page-btn is-disabled" aria-disabled="true">{{ $element }}</span>
      @endif

      @if (is_array($element))
        @foreach ($element as $page => $url)
          @if ($page == $paginator->currentPage())
            <span class="f4g-page-btn is-current" aria-current="page">{{ $page }}</span>
          @else
            <a class="f4g-page-btn" href="{{ $url }}">{{ $page }}</a>
          @endif
        @endforeach
      @endif
    @endforeach

    @if ($paginator->hasMorePages())
      <a class="f4g-page-btn" href="{{ $paginator->nextPageUrl() }}" rel="next">Next »</a>
    @else
      <span class="f4g-page-btn is-disabled" aria-disabled="true">Next »</span>
    @endif
  </div>
</nav>
@endif
