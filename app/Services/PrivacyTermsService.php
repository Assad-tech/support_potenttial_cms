<?php

namespace App\Services;

use Illuminate\Http\Request;
use App\Repositories\Contracts\PrivacyTermsRepoInterface;

class PrivacyTermsService
{
    protected $repository;

    public function __construct(PrivacyTermsRepoInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getContentByType(string $type)
    {
        return $this->repository->getByType($type);
    }

    public function updateContent(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|in:terms_and_conditions,privacy_policy',
            'heading' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $entry = $this->repository->firstOrCreateByType($validated['type']);
        $entry->heading = $validated['heading'];
        $entry->content = $validated['description'];

        $this->repository->save($entry);

        return ucwords(str_replace('_', ' ', $validated['type'])) . ' updated successfully!';
    }
}
