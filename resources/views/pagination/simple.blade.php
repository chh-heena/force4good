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

    @if ($paginator->hasMorePages())
      <a class="f4g-page-btn" href="{{ $paginator->nextPageUrl() }}" rel="next">Next »</a>
    @else
      <span class="f4g-page-btn is-disabled" aria-disabled="true">Next »</span>
    @endif
  </div>
</nav>
@endif
