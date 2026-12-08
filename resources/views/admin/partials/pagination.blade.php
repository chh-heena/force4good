@if ($paginator->hasPages())
    <div class="pagination">
        {{ $paginator->onEachSide(1)->links() }}
    </div>
@endif
