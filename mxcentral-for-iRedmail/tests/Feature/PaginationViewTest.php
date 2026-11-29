<?php

namespace Tests\Feature;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Tests\TestCase;

final class PaginationViewTest extends TestCase
{
    public function test_numbered_pagination_uses_standalone_styles_and_preserves_query_parameters(): void
    {
        foreach (['/mxcentral/activities/received', '/mxcentral/system/audit-log'] as $path) {
            $rows = new LengthAwarePaginator(range(1, 20), 100, 20, 2, ['path' => $path]);
            $html = $rows->appends(['search' => 'example.com'])->links()->toHtml();

            $this->assertStringContainsString('class="pagination-nav"', $html);
            $this->assertStringContainsString('aria-current="page"', $html);
            $this->assertStringContainsString($path.'?search=example.com&amp;page=3', $html);
            $this->assertStringContainsString('rel="prev"', $html);
            $this->assertStringContainsString('rel="next"', $html);
            $this->assertStringNotContainsString('<svg', $html);
        }
    }

    public function test_first_and_last_pages_disable_the_correct_control(): void
    {
        $first = (new LengthAwarePaginator([1], 3, 1, 1))->links()->toHtml();
        $last = (new LengthAwarePaginator([3], 3, 1, 3))->links()->toHtml();
        $this->assertStringContainsString('aria-disabled="true">Previous', $first);
        $this->assertStringNotContainsString('rel="prev"', $first);
        $this->assertStringContainsString('aria-disabled="true">Next', $last);
        $this->assertStringNotContainsString('rel="next"', $last);
        $this->assertSame('', trim((new LengthAwarePaginator([], 0, 20))->links()->toHtml()));
    }

    public function test_simple_pagination_uses_the_same_standalone_controls(): void
    {
        $html = (new Paginator(range(1, 21), 20, 2))->links()->toHtml();
        $this->assertStringContainsString('class="pagination-nav"', $html);
        $this->assertStringContainsString('rel="prev"', $html);
        $this->assertStringContainsString('rel="next"', $html);
        $this->assertStringNotContainsString('<svg', $html);
    }
}
