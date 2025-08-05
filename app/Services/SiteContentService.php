<?php

namespace App\Services;

use App\Repositories\SiteContentRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Repositories\Contracts\SiteContentInterface;

class SiteContentService
{
    protected $repository;

    public function __construct(SiteContentInterface $repository)
    {
        $this->repository = $repository;
    }

    public function updateContent(Request $request)
    {
        foreach ($request->content as $type => $value) {
            $isFile = in_array($type, ['logo', 'footer_logo']);
            $hasFile = $request->hasFile("content.$type");

            if ($isFile && !$hasFile) {
                continue;
            }

            $siteContent = $this->repository->firstOrNew($type);

            if ($isFile && $hasFile) {
                // Delete old file
                if ($siteContent->content && File::exists(public_path($siteContent->content))) {
                    File::delete(public_path($siteContent->content));
                }

                $file = $request->file("content.$type");
                $fileName = now()->format('YmdHis') . "_" . $file->getClientOriginalName();
                $file->move(public_path('front/assets/images/'), $fileName);
                $siteContent->content = $fileName;
            } else {
                $siteContent->content = $value ?? '';
            }

            $this->repository->save($siteContent);
        }
    }
}
