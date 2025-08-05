<?php

namespace App\Repositories;

use App\Models\SiteContent;
use App\Repositories\Contracts\SiteContentInterface;

class SiteContentRepository implements SiteContentInterface
{
    public function getByType(string $type): ?SiteContent
    {
        return SiteContent::where('type', $type)->first();
    }

    public function firstOrNew(string $type): SiteContent
    {
        return SiteContent::firstOrNew(['type' => $type]);
    }

    public function save(SiteContent $siteContent): void
    {
        $siteContent->save();
    }
}
