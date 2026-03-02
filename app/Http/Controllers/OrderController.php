<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Auth\Events\Failed;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\{Auth, DB, Storage, Validator};
use App\Models\{Order, Region, Status, Product, Role, Transaction, User, DeliveryZone};

class OrderController extends Controller
{
    public function makeOrderGet(Product $product)
    {
        $title = "Make Order";
        $product = $product;
        $couponValueMmk = max(appSettingInt('coupon_value_mmk', 1000), 0);

        return view("/order/make_order", compact("title", "product", "couponValueMmk"));
    }


    public function makeOrderPost(Request $request, Product $product)
    {
        $yangonRegionId = Region::where('name', 'Yangon')->value('id');

        $rules = [
            'address' => 'required|max:255',
            'payment_method' => 'required|numeric',
            'quantity' => 'required|numeric|gt:0|lte:' . $product->stock,
            'province' => [
                'required',
                'integer',
                Rule::exists('regions', 'id'),
                function ($attribute, $value, $fail) use ($yangonRegionId) {
                    if (!$yangonRegionId || (int)$value !== (int)$yangonRegionId) {
                        $fail('We currently deliver only in Yangon.');
                    }
                },
            ],
            'city' => [
                'required',
                'integer',
                Rule::exists('townships', 'id')->where(function ($query) use ($yangonRegionId) {
                    $query->where('region_id', $yangonRegionId);
                }),
                function ($attribute, $value, $fail) {
                    $hasRealZone = DeliveryZone::where('township_id', (int) $value)
                        ->where('source', 'osrm_nominatim')
                        ->exists();

                    if (!$hasRealZone) {
                        $fail('Selected township is currently unavailable for delivery.');
                    }
                },
            ],
            'total_price' => 'required|gt:0',
            'shipping_address' => 'required',
            'coupon_used' => 'required|gte:0'
        ];


        $message = [
            'payment_method.required' => 'Please select the payment method',
            'province.gt' => 'Please select the state/region',
            'city.gt' => 'Please select the township',
            'city.exists' => 'Selected township is not in Yangon service area.',
            'city.required' => 'Please select the township',
            'quantity.lte' => 'sorry the current available stock is ' . $product->stock,
        ];

        if ($request->payment_method == 1) {
            $rules['bank_id'] = 'required|numeric';
            $message['bank_id.required'] = 'Please select the bank';
        }

        $validatedData = $request->validate($rules, $message);

        $couponUsed = (int) $validatedData['coupon_used'];
        $quantity = (int) $validatedData['quantity'];
        $couponValueMmk = max(appSettingInt('coupon_value_mmk', 1000), 0);
        $unitPrice = (int) round(((100 - (int) $product->discount) / 100) * (int) $product->price);
        $itemSubtotal = $unitPrice * $quantity;

        $shippingZone = DeliveryZone::query()
            ->where('township_id', (int) $validatedData['city'])
            ->where('source', 'osrm_nominatim')
            ->whereHas('township', function ($query) use ($yangonRegionId) {
                $query->where('region_id', $yangonRegionId);
            })
            ->first();

        if (!$shippingZone) {
            myFlasherBuilder(message: "Selected township is currently unavailable for delivery.", failed: true);
            return back()->withInput();
        }

        $shippingCost = (int) $shippingZone->base_fee + ((int) $shippingZone->fee_per_item * $quantity);

        if ($couponValueMmk <= 0 && $couponUsed > 0) {
            myFlasherBuilder(message: "Coupon discount is currently disabled.", failed: true);
            return back()->withInput();
        }

        $authUserId = auth()->id();
        $user = User::find($authUserId);
        if (!$user) {
            myFlasherBuilder(message: "User not found.", failed: true);
            return back()->withInput();
        }

        if ($couponUsed > (int) $user->coupon) {
            myFlasherBuilder(message: "Coupon used exceeds your available coupon.", failed: true);
            return back()->withInput();
        }

        $maxCouponBySubtotal = $couponValueMmk > 0 ? intdiv($itemSubtotal, $couponValueMmk) : 0;
        if ($couponUsed > $maxCouponBySubtotal) {
            myFlasherBuilder(message: "Coupon used exceeds the allowable discount for this order.", failed: true);
            return back()->withInput();
        }

        $couponDiscount = $couponUsed * $couponValueMmk;
        $expectedTotal = max($itemSubtotal - $couponDiscount, 0) + $shippingCost;
        $submittedTotal = (int) $validatedData['total_price'];
        if ($submittedTotal !== $expectedTotal) {
            myFlasherBuilder(message: "Order total mismatch. Please review your order and try again.", failed: true);
            return back()->withInput();
        }

        try {
            DB::transaction(function () use ($validatedData, $product, $authUserId, $couponUsed, $expectedTotal) {
                $lockedUser = User::whereKey($authUserId)->lockForUpdate()->first();
                if (!$lockedUser) {
                    throw new \RuntimeException("User not found while placing order.");
                }

                if ($couponUsed > (int) $lockedUser->coupon) {
                    throw new \RuntimeException("Coupon used exceeds available coupon.");
                }

                $data = [
                    "product_id" => $product->id,
                    "user_id" => $authUserId,
                    "quantity" => $validatedData["quantity"],
                    "address" => $validatedData["address"],
                    "shipping_address" => $validatedData["shipping_address"],
                    "total_price" => $expectedTotal,
                    "payment_id" => $validatedData["payment_method"],
                    "note_id" => ($validatedData["payment_method"] == 1) ? 2 : 1,
                    "status_id" => 2,
                    "transaction_doc" => ($validatedData["payment_method"] == 1) ? env("IMAGE_PROOF") : null,
                    "is_done" => 0,
                    "coupon_used" => $couponUsed,
                ];

                if ($validatedData["payment_method"] == 1) {
                    $data['bank_id'] = $validatedData["bank_id"];
                }

                if ($couponUsed > 0) {
                    $lockedUser->coupon = (int) $lockedUser->coupon - $couponUsed;
                    $lockedUser->save();
                }

                Order::create($data);
            });

            $message = "Orders has been created!";

            myFlasherBuilder(message: $message, success: true);
            return redirect("/order/order_data");
        } catch (\RuntimeException $exception) {
            myFlasherBuilder(message: $exception->getMessage(), failed: true);
            return back()->withInput();
        } catch (\Illuminate\Database\QueryException $exception) {
            return abort(500);
        }
    }


    public function orderData()
    {
        $title = "Order Data";
        $activeStatus = null;
        if (auth()->user()->role_id == Role::ADMIN_ID) {
            $orders = Order::with("bank", "note", "payment", "user", "status", "product")->where(["is_done" => 0])->orderBy("id", "ASC")->get();
        } else {
            $orders = Order::with("bank", "note", "payment", "user", "status", "product")->where(["user_id" => auth()->user()->id, "is_done" => 0])->orderBy("id", "ASC")->get();
        }
        $status = Status::all();


        return view("/order/order_data", compact("title", "orders", "status", "activeStatus"));
    }


    public function orderDataFilter(Request $request, $status_id)
    {
        $title = "Order Data";
        $activeStatus = (int)$status_id;

        if (auth()->user()->role_id == Role::ADMIN_ID) {
            $orders = Order::with("bank", "note", "payment", "user", "status", "product")
                ->where("status_id", $status_id)
                ->where("is_done", 0)
                ->orderBy("id", "ASC")
                ->get();
        } else {
            $orders = Order::with("bank", "note", "payment", "user", "status", "product")
                ->where("status_id", $status_id)
                ->where("user_id", auth()->user()->id)
                ->where("is_done", 0)
                ->orderBy("id", "ASC")
                ->get();
        }

        $status = Status::all();
        $statusInfo = Status::find($status_id);
        $is_filtered = $statusInfo ? $statusInfo->order_status : null;

        return view("/order/order_data", compact("title", "orders", "status", "is_filtered", "activeStatus"));
    }


    public function getOrderData(Order $order)
    {
        $order->load("product", "user", "note", "status", "bank", "payment");
        return $order;
    }


    public function cancelOrder(Order $order)
    {
        if ($order->status_id == 5) {
            $message = "Your order is already canceled!";

            myFlasherBuilder(message: $message, failed: true);
            return redirect("/order/order_data");
        }

        if ((int)$order->status_id !== 2) {
            $message = "Cancel failed. Only pending orders can be canceled before admin approval.";

            myFlasherBuilder(message: $message, failed: true);
            return redirect("/order/order_data");
        }

        $updated_data = [
            "status_id" => 5,
            "note_id" => 6,
            "refusal_reason" => null,
        ];

        $order->fill($updated_data);

        if ($order->isDirty()) {
            $order->save();

            $this->couponBack($order);

            $message = "Your order has been canceled!";

            myFlasherBuilder(message: $message, success: true);
            return redirect("/order/order_data");
        }
    }


    public function archiveOrder(Order $order)
    {
        if (auth()->user()->role_id != Role::ADMIN_ID) {
            abort(403);
        }

        if ((int)$order->status_id !== 5) {
            $message = "Archive failed. Only canceled orders can be archived.";
            myFlasherBuilder(message: $message, failed: true);
            return redirect("/order/order_data");
        }

        if ((int)$order->is_done === 1) {
            $message = "Order is already archived.";
            myFlasherBuilder(message: $message, failed: true);
            return redirect("/order/order_data");
        }

        $order->is_done = 1;
        $order->save();

        auditLog(
            action: "order.archive_canceled",
            description: "Archived canceled order",
            entityType: "Order",
            entityId: $order->id,
            meta: ["status_id" => $order->status_id]
        );

        $message = "Canceled order archived to history.";
        myFlasherBuilder(message: $message, success: true);
        return redirect("/order/order_data");
    }


    private function couponBack(Order $order)
    {
        // return the user's coupon if using a coupon
        $user = Auth::user();

        $new_coupon = (int)$user->coupon + (int)$order->coupon_used;

        $user->coupon = $new_coupon;

        if ($user->isDirty()) {
            $user->save();
        }
    }


    public function rejectOrder(Request $request, Order $order, Product $product)
    {
        if ($request->refusal_reason == "") {
            $message = "Refusal reason cannot be empty!";

            myFlasherBuilder(message: $message, failed: true);
            return redirect("/order/order_data");
        }

        if ($order->status_id == 4) {
            $message = "Order status is already succeded by admin";

            myFlasherBuilder(message: $message, failed: true);
            return redirect("/order/order_data");
        }

        if ($order->status_id == 5) {
            $message = "Order status is already canceled by user";

            myFlasherBuilder(message: $message, failed: true);
            return redirect("/order/order_data");
        }

        if ($order->status_id == 3) {
            $message = "Order status is already rejected";

            myFlasherBuilder(message: $message, failed: true);
            return redirect("/order/order_data");
        }

        $updated_data = [
            "status_id" => 3,
            "refusal_reason" => $request->refusal_reason
        ];

        $order->fill($updated_data);

        if ($order->isDirty()) {
            if ($order->getOriginal("status_id") == 1) {
                $this->stockReturn($order, $product);
            }

            $order->save();

            $this->couponBack($order);

            auditLog(
                action: "order.rejected_by_admin",
                description: "Order rejected by admin",
                entityType: "Order",
                entityId: $order->id,
                meta: ["refusal_reason" => $request->refusal_reason]
            );

            $message = "Order rejected successfully!";

            myFlasherBuilder(message: $message, success: true);
            return redirect("/order/order_data");
        }
    }


    private function stockReturn(Order $order, Product $product)
    {
        $product->stock = $product->stock + $order->quantity;

        if ($product->isDirty()) {
            $product->save();
        }
    }


    public function approveOrder(Order $order, Product $product)
    {
        if ($order->status_id == 1) {
            $message = "Order status is already approved by admin";
            myFlasherBuilder(message: $message, failed: true);

            return redirect("/order/order_data");
        }

        if ($order->status_id == 3) {
            $message = "Can't approve the order that have been rejected before";
            myFlasherBuilder(message: $message, failed: true);

            return redirect("/order/order_data");
        }

        if ($order->status_id == 5) {
            $message = "Can't approve the order that have been canceled by user";
            myFlasherBuilder(message: $message, failed: true);

            return redirect("/order/order_data");
        }

        if ($order->transaction_doc == env("IMAGE_PROOF")) {
            $message = "No transfer proof uploaded!";
            myFlasherBuilder(message: $message, failed: true);

            return redirect("/order/order_data");
        }

        if ($product->stock - $order->quantity < 0) {
            $message = "Quantity order is out of stock";
            myFlasherBuilder(message: $message, failed: true);

            return redirect("/order/order_data");
        }

        // Approve order
        $updated_data = [
            "status_id" => 1,
            "refusal_reason" => null,
            "note_id" => ($order->payment_id == 1) ? 4 : 1,
        ];

        $order->fill($updated_data);

        if ($order->isDirty()) {
            $order->save();
        }

        // Reduce product stock
        $product->stock = $product->stock - $order->quantity;

        if ($product->isDirty()) {
            $product->save();
        }

        auditLog(
            action: "order.approved_by_admin",
            description: "Order approved by admin",
            entityType: "Order",
            entityId: $order->id,
            meta: [
                "product_id" => $product->id,
                "quantity" => $order->quantity,
                "remaining_stock" => $product->stock,
            ]
        );

        $message = "Order approved successfully!";
        myFlasherBuilder(message: $message, success: true);

        return redirect("/order/order_data");
    }


    public function endOrder(Order $order, Product $product)
    {
        if ((int)$order->product_id !== (int)$product->id) {
            $message = "Action failed: order and product do not match.";
            myFlasherBuilder(message: $message, failed: true);

            return redirect("/order/order_data");
        }

        if ($order->status->order_status == "done") {
            $message = "The order has already succeded by admin!";
            myFlasherBuilder(message: $message, failed: true);

            return redirect("/order/order_data");
        }

        if ($order->status->order_status != "approve") {
            $message = "Order has not been approved by the admin!";
            myFlasherBuilder(message: $message, failed: true);

            return redirect("/order/order_data");
        }

        // change order status
        $updated_data = [
            "status_id" => 4,
            "note_id" => 5,
            "is_done" => 1,
            "refusal_reason" => null,
        ];

        $order->fill($updated_data);

        if ($order->isDirty()) {
            $order->save();
        }

        $point_rules = [
            1 => 3,
            2 => 4,
            3 => 5,
        ];

        // add point to user
        $user = User::find($order->user_id);
        $point_per_unit = $point_rules[(int)$order->product_id] ?? 1;
        $points_added = $point_per_unit * (int)$order->quantity;
        $point_total = $points_added + (int)$user->point;
        $user->point = $point_total;
        $user->save();

        $transactional_data = [
            "category_id" => 1,
            "description" => "sales of {$order->quantity} unit of product {$product->product_name}",
            "income" => $order->total_price,
            "outcome" => null,
        ];

        // add transactional data
        $transaction = Transaction::create($transactional_data);

        auditLog(
            action: "order.ended_by_admin",
            description: "Order completed by admin",
            entityType: "Order",
            entityId: $order->id,
            meta: [
                "user_id" => $order->user_id,
                "points_added" => $points_added,
                "transaction_id" => $transaction->id,
            ]
        );

        $message = "Order has been ended by admin";
        myFlasherBuilder(message: $message, success: true);

        return redirect("/order/order_history");
    }


    public function orderHistory()
    {
        $title = "History Data";
        $activeStatus = null;
        if (auth()->user()->role_id == Role::ADMIN_ID) {
            $orders = Order::with("bank", "note", "payment", "user", "status", "product")->where(["is_done" => 1])->orderBy("id", "ASC")->get();
        } else {
            $orders = Order::with("bank", "note", "payment", "user", "status", "product")->where(["user_id" => auth()->user()->id, "is_done" => 1])->orderBy("id", "ASC")->get();
        }
        $status = Status::all();

        return view("/order/order_data", compact("title", "orders", "status", "activeStatus"));
    }


    public function getProofOrder(Order $order)
    {
        $order->load("status");
        return  $order;
    }


    public function uploadProof(Request $request, Order $order)
    {
        $validator = Validator::make($request->all(), [
            'old_image_proof' => 'required',
            'image_upload_proof' => 'required|image|file|max:5120',
        ]);

        if ($validator->fails()) {
            $message = "Failed when upload an image";
            myFlasherBuilder(message: $message, failed: true);

            return redirect("/order/order_data");
        }

        if ($request->file("image_upload_proof")) {
            $oldProof = ltrim((string) $validator->validated()["old_image_proof"], "/");
            $oldProof = preg_replace('/^storage\//', '', $oldProof);

            if ($oldProof != env("IMAGE_PROOF")) {
                Storage::disk("public")->delete($oldProof);
                Storage::disk("local")->delete($oldProof);
            }

            $new_image = $request->file("image_upload_proof")->store("proof", "public");
        }

        $order->transaction_doc = $new_image;
        $order->note_id = 3;
        $order->save();

        $message = "Proof transfer uploaded successfully";
        myFlasherBuilder(message: $message, success: true);

        return redirect("/order/order_data");
    }


    public function editOrderGet(Order $order)
    {
        if ($order->status_id == 5) {
            $message = "Action failed, order is already canceled by the user";
            myFlasherBuilder(message: $message, failed: true);

            return redirect("/order/order_data/");
        }

        $title = "Edit Order";
        $order->load("product", "user", "note", "status", "bank", "payment");

        return view("/order/edit_order", compact("title", "order"));
    }

    public function editOrderPost(Request $request, Order $order)
    {
        $yangonRegionId = Region::where('name', 'Yangon')->value('id');

        $rules = [
            'address' => 'required|max:255',
            'quantity' => 'required|numeric|gt:0|lte:' . $order->product->stock,
            'province' => [
                'required',
                'integer',
                Rule::exists('regions', 'id'),
                function ($attribute, $value, $fail) use ($yangonRegionId) {
                    if (!$yangonRegionId || (int)$value !== (int)$yangonRegionId) {
                        $fail('We currently deliver only in Yangon.');
                    }
                },
            ],
            'city' => [
                'required',
                'integer',
                Rule::exists('townships', 'id')->where(function ($query) use ($yangonRegionId) {
                    $query->where('region_id', $yangonRegionId);
                }),
                function ($attribute, $value, $fail) {
                    $hasRealZone = DeliveryZone::where('township_id', (int) $value)
                        ->where('source', 'osrm_nominatim')
                        ->exists();

                    if (!$hasRealZone) {
                        $fail('Selected township is currently unavailable for delivery.');
                    }
                },
            ],
            'total_price' => 'required|gt:0',
            'shipping_address' => 'required',
            'coupon_used' => 'required|gte:0'
        ];


        $message = [
            'province.gt' => 'Please select the province',
            'city.gt' => 'Please select the city',
            'city.exists' => 'Selected township is not in Yangon service area.',
            'quantity.lte' => 'sorry the current available stock is ' . $order->product->stock,
        ];

        if ($request->file("image_proof_edit")) {
            $rules["image_proof_edit"] = "image|file|max:5120";
        }

        $validatedData = $request->validate($rules, $message);

        if ($request->file("image_proof_edit")) {
            if ($order->transaction_doc != env("IMAGE_PROOF")) {
                Storage::disk("public")->delete($order->transaction_doc);
                Storage::disk("local")->delete($order->transaction_doc);
            }

            $validatedData["transaction_doc"] = $request->file("image_proof_edit")->store("proof", "public");
        }

        $order->fill($validatedData);

        if ($order->isDirty()) {

            $order->save();

            $message = "Order has beed updated!";
            myFlasherBuilder(message: $message, success: true);

            return redirect("/order/order_data");
        } else {
            $message = "Action failed, no changes detected";
            myFlasherBuilder(message: $message, failed: true);

            return redirect("/order/edit_order/" . $order->id);
        }
    }


    public function deleteProof(Order $order)
    {
        if ($order->transaction_doc != env("IMAGE_PROOF")) {
            Storage::disk("public")->delete($order->transaction_doc);
            Storage::disk("local")->delete($order->transaction_doc);
        }

        $order->transaction_doc = env("IMAGE_PROOF");

        $order->save();

        $message = "Transfer proof removed successfully!";
        myFlasherBuilder(message: $message, success: true);

        return redirect("/order/edit_order/" . $order->id);
    }
}
