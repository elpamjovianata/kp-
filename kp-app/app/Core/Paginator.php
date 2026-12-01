<?php
declare(strict_types=1);

namespace App\Core;

final class Paginator
{
    public readonly int $page;
    public readonly int $pages;
    public readonly int $perPage;

    public function __construct(public readonly int $total, int $requested)
    {
        $this->perPage = (int) config('per_page');
        $this->pages = max(1, (int) ceil($total / $this->perPage));
        $this->page = min(max(1, $requested), $this->pages);
    }

    public function offset(): int
    {
        return ($this->page - 1) * $this->perPage;
    }
}
