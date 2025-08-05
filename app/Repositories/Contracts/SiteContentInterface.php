<?php

namespace App\Repositories\Contracts;

use App\Models\SiteContent;

interface SiteContentInterface
{
    public function getByType(string $type): ?SiteContent;

    public function firstOrNew(string $type): SiteContent;

    public function save(SiteContent $siteContent): void;
}
