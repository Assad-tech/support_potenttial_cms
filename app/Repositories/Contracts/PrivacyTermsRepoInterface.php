<?php

namespace App\Repositories\Contracts;

use App\Models\PrivacyAndTerm;

interface PrivacyTermsRepoInterface
{
    public function getByType(string $type): ?PrivacyAndTerm;

    public function firstOrCreateByType(string $type): PrivacyAndTerm;

    public function save(PrivacyAndTerm $model): void;
}
