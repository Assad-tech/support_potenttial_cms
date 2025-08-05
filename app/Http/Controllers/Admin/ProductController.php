<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        return view('backend.product.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('backend.product.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'sub_heading' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'documents.*' => 'nullable|file|mimes:pdf,doc,docx',
        ]);

        $imagePaths = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $extension = $image->getClientOriginalExtension();
                $uniqueName = uniqid('img_', true) . '.' . $extension;
                $destinationPath = public_path('front/assets/images/products');

                $image->move($destinationPath, $uniqueName);
                $imagePaths[] = $uniqueName;
            }
        }

        $docPaths = [];

        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $doc) {
                $extension = $doc->getClientOriginalExtension();
                $uniqueName = uniqid('doc_', true) . '.' . $extension;
                $destinationPath = public_path('front/assets/documents');

                $doc->move($destinationPath, $uniqueName);
                $docPaths[] = $uniqueName;
            }
        }

        Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'sub_heading' => $request->sub_heading,
            'description' => $request->description,
            'price' => $request->price ?? 0,
            'slug' => $request->slug ?? Str::slug($request->name),
            'images' => $imagePaths,
            'documents' => $docPaths,
            'status' => '1',
        ]);

        ToastMagic::success('Product saved successfully.');
        return redirect()->route('admin.manage.products');
    }

    public function edit($id)
    {
        $categories = Category::all();
        $product = Product::with('category')->findOrFail($id);
        // dd($product);
        return view('backend.product.edit', compact('product', 'categories'));
    }
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        // Validate
        $request->validate([
            'name' => 'required|string',
            'sub_heading' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'documents.*' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        // Get existing media arrays
        $existingImages = $product->images ?? [];
        $existingDocs = $product->documents ?? [];

        // Handle removals
        $removeImages = json_decode($request->remove_images, true) ?? [];
        $removeDocs = json_decode($request->remove_documents, true) ?? [];

        foreach ($removeImages as $img) {
            if (($key = array_search($img, $existingImages)) !== false) {
                unset($existingImages[$key]);
                @unlink(public_path('front/assets/images/products/' . $img));
            }
        }

        foreach ($removeDocs as $doc) {
            if (($key = array_search($doc, $existingDocs)) !== false) {
                unset($existingDocs[$key]);
                @unlink(public_path('front/assets/documents/' . $doc));
            }
        }

        // Handle new uploads
        $newImages = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $extension = $image->getClientOriginalExtension();
                $uniqueName = uniqid('img_', true) . '.' . $extension;
                $image->move(public_path('front/assets/images/products'), $uniqueName);
                $newImages[] = $uniqueName;
            }
        }

        $newDocs = [];
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $doc) {
                $extension = $doc->getClientOriginalExtension();
                $uniqueName = uniqid('doc_', true) . '.' . $extension;
                $doc->move(public_path('front/assets/documents'), $uniqueName);
                $newDocs[] = $uniqueName;
            }
        }

        // Merge media arrays
        $finalImages = array_values(array_merge($existingImages, $newImages));
        $finalDocs = array_values(array_merge($existingDocs, $newDocs));

        // Update product
        $product->update([
            'name' => $request->name,
            'sub_heading' => $request->sub_heading,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'price' => $request->price ?? 0,
            'images' => $finalImages,
            'documents' => $finalDocs,
        ]);

        ToastMagic::success('Product updated successfully.');
        return redirect()->route('admin.manage.products');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        ToastMagic::success('Product deleted successfully.');
        return redirect()->route('admin.manage.products');
    }
}
