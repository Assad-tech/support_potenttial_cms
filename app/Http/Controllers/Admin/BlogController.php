<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::with('category')->latest()->get();
        return view('backend.blog.index', compact('blogs'));
    }

    public function create()
    {
        $categories = BlogCategory::where('status', '1')->latest()->get();
        return view('backend.blog.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $data = $request->validate([
            'name'        => 'required|string',
            'category_id' => 'required|exists:blog_categories,id',
            'description' => 'required|string',
            'summary' => 'required|string',
            'image'       => 'nullable|image',
        ]);

        if ($request->hasFile('image')) {
            $extension = $request->file('image')->getClientOriginalExtension();
            $uniqueName = uniqid('blog_img_', true) . '.' . $extension;
            $destinationPath = public_path('front/assets/images/blogs');
            $request->file('image')->move($destinationPath, $uniqueName);
            $image = $uniqueName;
        }

        Blog::create([
            'title'        => $data['name'],
            'slug'         => Str::slug($data['name']),
            'blog_category_id' => $data['category_id'],
            'body'         => $data['description'],
            'summary'         => $data['summary'],
            'image'   => $image,
            'status' => 1,
        ]);
        ToastMagic::success('Blog post created successfully.');
        return redirect()
            ->route('admin.manage.blogs');
    }

    public function edit($id)
    {
        $categories = BlogCategory::where('status', '1')->latest()->get();
        $content = Blog::with('category')->find($id);
        return view('backend.blog.edit', compact('content', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name'        => 'required|string',
            'category_id' => 'required|exists:blog_categories,id',
            'description' => 'required|string',
            'summary' => 'required|string',
            'image'       => 'nullable|image',
        ]);

        $blog = Blog::findOrFail($id);

        if ($request->hasFile('image')) {
            $oldImagePath = public_path('front/assets/images/blogs/' . $blog->image);
            if ($blog->image && file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }

            $extension   = $request->file('image')->getClientOriginalExtension();
            $uniqueName  = uniqid('blog_img_', true) . '.' . $extension;
            $uploadPath  = public_path('front/assets/images/blogs');
            $request->file('image')->move($uploadPath, $uniqueName);

            $data['image'] = $uniqueName;
        } else {
            $data['image'] = $blog->image;
        }

        $blog->update([
            'title'            => $data['name'],
            'slug'             => Str::slug($data['name']),
            'blog_category_id' => $data['category_id'],
            'body'             => $data['description'],
            'summary'             => $data['summary'],
            'image'            => $data['image'],
            'status'           => 1,
        ]);
        
        ToastMagic::success('Blog post updated successfully.');
        return redirect()
            ->route('admin.manage.blogs');
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->delete();
        ToastMagic::success('Blog post deleted successfully.');
        return redirect()
            ->route('admin.manage.blogs');
    }
}
