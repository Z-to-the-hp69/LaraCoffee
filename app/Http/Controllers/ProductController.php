<?php

namespace App\Http\Controllers;

use App\Models\{Product, Role};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $title = "Product";
        $isAdmin = auth()->user()->role_id == Role::ADMIN_ID;
        $currentView = $request->query('view', 'active');

        $query = Product::query();
        if ($isAdmin) {
            if ($currentView === 'archived') {
                $query->where('is_archived', true);
            } elseif ($currentView !== 'all') {
                $query->where('is_archived', false);
            }
        } else {
            $query->where('is_archived', false);
            $currentView = 'active';
        }

        $product = $query->orderBy('id', 'DESC')->get();
        $lowStockThreshold = 5;
        $lowStockProducts = $isAdmin
            ? Product::where('is_archived', false)->where('stock', '<=', $lowStockThreshold)->orderBy('stock')->get()
            : collect();

        return view('/product/index', compact("title", "product", "lowStockProducts", "currentView", "lowStockThreshold"));
    }


    public function getProductData($id)
    {
        $product = Product::find($id);

        return $product;
    }


    public function addProductGet()
    {
        $title = "Add Product";

        return view('/product/add_product', compact("title"));
    }


    public function addProductPost(Request $request)
    {
        $validatedData = $request->validate([
            "product_name" => "required|max:25",
            "stock" => "required|numeric|gt:0",
            "price" => "required|numeric|gt:0",
            "discount" => "required|numeric|gte:0|lt:100",
            "orientation" => "required",
            "description" => "required",
            "image" => "image|max:5120"
        ]);

        if (!isset($validatedData["image"])) {
            $validatedData["image"] = env("IMAGE_PRODUCT");
        } else {
            $validatedData["image"] = $request->file("image")->store("product", "public");
        }

        try {
            $newProduct = Product::create($validatedData);
            $message = "Product has been added!";

            auditLog(
                action: 'product.create',
                description: 'Created new product',
                entityType: 'Product',
                entityId: $newProduct->id,
                meta: [
                    'product_name' => $newProduct->product_name,
                    'stock' => $newProduct->stock,
                    'price' => $newProduct->price,
                ]
            );

            myFlasherBuilder(message: $message, success: true);

            return redirect('/product');
        } catch (\Illuminate\Database\QueryException $exception) {
            return abort(500);
        }
    }


    public function editProductGet(Product $product)
    {
        $data["title"] = "Edit Product";
        $data["product"] = $product;

        return view("/product/edit_product", $data);
    }


    public function editProductPost(Request $request, Product $product)
    {
        $rules = [
            'orientation' => 'required',
            'description' => 'required',
            'price' => 'required|numeric|gt:0',
            'stock' => 'required|numeric|gt:0',
            'discount' => 'required|numeric|gte:0|lt:100',
            'image' => 'image|file|max:5120'
        ];


        if ($product->product_name != $request->product_name) {
            $rules['product_name'] = 'required|max:25|unique:products,product_name';
        } else {
            $rules['product_name'] = 'required|max:25';
        }

        $validatedData = $request->validate($rules);

        try {
            if ($request->file("image")) {
                if ($request->oldImage != env("IMAGE_PRODUCT")) {
                    Storage::disk("public")->delete($request->oldImage);
                    Storage::disk("local")->delete($request->oldImage);
                }

                $validatedData["image"] = $request->file("image")->store("product", "public");
            }

            $oldValues = $product->only(['product_name', 'stock', 'price', 'discount', 'is_archived']);
            $product->fill($validatedData);


            if ($product->isDirty()) {
                $changes = $product->getDirty();
                $product->save();

                $message = "Product has been updated!";

                auditLog(
                    action: 'product.update',
                    description: 'Updated product details',
                    entityType: 'Product',
                    entityId: $product->id,
                    meta: [
                        'old' => $oldValues,
                        'new' => array_merge($oldValues, $changes),
                    ]
                );

                myFlasherBuilder(message: $message, success: true);
                return redirect("/product");
            } else {
                $message = "Action <strong>failed</strong>, no changes detected!";

                myFlasherBuilder(message: $message, failed: true);
                return back();
            }
        } catch (\Illuminate\Database\QueryException $exception) {
            return abort(500);
        }
    }

    public function archiveProduct(Product $product)
    {
        if ($product->is_archived) {
            myFlasherBuilder(message: 'Product is already archived.', failed: true);
            return redirect('/product?view=archived');
        }

        $product->is_archived = true;
        $product->archived_at = now();
        $product->save();

        auditLog(
            action: 'product.archive',
            description: 'Archived product',
            entityType: 'Product',
            entityId: $product->id,
            meta: ['product_name' => $product->product_name]
        );

        myFlasherBuilder(message: 'Product archived successfully.', success: true);
        return redirect('/product?view=active');
    }

    public function restoreProduct(Product $product)
    {
        if (!$product->is_archived) {
            myFlasherBuilder(message: 'Product is already active.', failed: true);
            return redirect('/product?view=active');
        }

        $product->is_archived = false;
        $product->archived_at = null;
        $product->save();

        auditLog(
            action: 'product.restore',
            description: 'Restored archived product',
            entityType: 'Product',
            entityId: $product->id,
            meta: ['product_name' => $product->product_name]
        );

        myFlasherBuilder(message: 'Product restored successfully.', success: true);
        return redirect('/product?view=archived');
    }
}
