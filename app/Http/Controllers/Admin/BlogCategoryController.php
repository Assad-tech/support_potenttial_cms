<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogCategoryController extends Controller
{
    public function index()
    {
        $categories = BlogCategory::where('status', '1')->latest()->paginate(10);
        return view('backend.blog.category.index',compact('categories'));
    }

    public function create()
    {
        return view('backend.blog.category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required|string|unique:blog_categories,name',
        ]);

        BlogCategory::create([
            'name' => $request->category,
            'slug' => Str::slug($request->category,),
            'status' => 1
        ]);
        ToastMagic::success('Category created successfully.');
        return redirect()->route('admin.manage.blog-categories');
    }

    public function edit($id)
    {
        $category = BlogCategory::findOrFail($id);
        return view('backend.blog.category.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'category' => 'required|string|unique:blog_categories,name,' . $id,
        ]);

        $category = BlogCategory::findOrFail($id);
        $category->update([
            'name' => $request->category,
            'slug' => Str::slug($request->category),
        ]);
        ToastMagic::success('Category updated successfully.');
        return redirect()->route('admin.manage.blog-categories');
    }

    public function destroy($id)
    {
        $category = BlogCategory::findOrFail($id);
        $category->status = 0;
        $category->save();
        ToastMagic::success('Category deleted successfully.');
        return redirect()->route('admin.manage.blog-categories');
    }
}
