<?php

namespace App\Repositories;

use App\Models\PrivacyAndTerm;
use App\Repositories\Contracts\PrivacyTermsRepoInterface;

class PrivacyTermsRepository implements PrivacyTermsRepoInterface
{
    public function getByType(string $type): ?PrivacyAndTerm
    {
        return PrivacyAndTerm::where('type', $type)->first();
    }

    public function firstOrCreateByType(string $type): PrivacyAndTerm
    {
        return PrivacyAndTerm::firstOrCreate(
            ['type' => $type],
            ['heading' => '', 'content' => '']
        );
    }

    public function save(PrivacyAndTerm $model): void
    {
        $model->save();
    }
}
