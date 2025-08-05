<?php

use App\Models\BlogCategory;
use Illuminate\Support\Facades\Cache;
use App\Models\SiteContent;
use App\Models\Category;
use App\Models\KnowledgeHub;
use App\Models\Service;

if (!function_exists('getSiteContent')) {
    function getSiteContent($type)
    {
        return SiteContent::where('type', $type)->first();
    }
}

if (!function_exists('getBlogCategories')) {
    function getBlogCategories()
    {
        return BlogCategory::select('id', 'name', 'slug')
            ->has('blogs') // make sure BlogCategory has a 'blogs' relationship defined
            ->orderBy('id', 'asc')
            ->get();
    }
}

if (!function_exists('getTopServices')) {
    function getTopServices($limit = 7)
    {
        return Service::select('id', 'heading', 'slug')
            ->orderBy('id', 'asc')
            ->take($limit)
            ->get();
    }

}

if (!function_exists('getKnowledgeHub')) {
    function getKnowledgeHub()
    {
        return KnowledgeHub::select('id', 'heading', 'slug')
            ->orderBy('id', 'asc')
            ->get();
    }
}

