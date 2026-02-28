<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $title = "Transaction List";
        $transactions = Transaction::with("category")->orderBy('created_at', 'desc')->get();

        return view("/transaction/index", compact("title", "transactions"));
    }


    public function addOutcomeGet()
    {
        $title = "Add Outcome";
        $categories = Category::where("id", "!=", 1)->get();

        return view("/transaction/add_outcome", compact("title", "categories"));
    }


    public function addOutcomePost(Request $request)
    {
        $validatedData = $request->validate(
            [
                "category_id" => "required|numeric|gt:0",
                "outcome" => "required|numeric|gt:0",
                "description" => "required"
            ],
            [
                "category_id.gt" => "Please select the category"
            ]
        );

        $transaction = Transaction::create($validatedData);

        $message = "Transaction created successfully!";

        auditLog(
            action: 'transaction.create_outcome',
            description: 'Created outcome transaction',
            entityType: 'Transaction',
            entityId: $transaction->id,
            meta: [
                'category_id' => $transaction->category_id,
                'outcome' => $transaction->outcome,
            ]
        );

        myFlasherBuilder(message: $message, success: true);

        return redirect("/transaction");
    }


    public function editOutcomeGet(Transaction $transaction)
    {
        $title = "Edit Outcome";
        $transaction->load("category");
        $categories = Category::where("id", "!=", 1)->get();

        return view("/transaction/edit_outcome", compact("title", "transaction", "categories"));
    }

    public function editOutcomePost(Request $request, Transaction $transaction)
    {
        $validatedData = $request->validate(
            [
                "category_id" => "required|numeric|gt:0",
                "outcome" => "required|numeric|gt:0",
                "description" => "required"
            ],
            [
                "category_id.gt" => "Please select the category"
            ]
        );

        $old = $transaction->only(['category_id', 'outcome', 'description']);
        $transaction->fill($validatedData);

        if ($transaction->isDirty()) {
            $changes = $transaction->getDirty();
            $transaction->save();

            $message = "Transaction updated successfully!";

            auditLog(
                action: 'transaction.update_outcome',
                description: 'Updated outcome transaction',
                entityType: 'Transaction',
                entityId: $transaction->id,
                meta: [
                    'old' => $old,
                    'new' => array_merge($old, $changes),
                ]
            );

            myFlasherBuilder(message: $message, success: true);

            return redirect("/transaction");
        } else {
            $message = "Action failed, no changes detected!";

            myFlasherBuilder(message: $message, failed: true);

            return back();
        }
    }

    public function report(Request $request)
    {
        $title = 'Transaction Report';

        $validated = $request->validate([
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'export' => 'nullable|in:csv',
        ]);

        $query = Transaction::with('category')->orderBy('created_at', 'desc');

        if (!empty($validated['date_from'])) {
            $query->whereDate('created_at', '>=', $validated['date_from']);
        }

        if (!empty($validated['date_to'])) {
            $query->whereDate('created_at', '<=', $validated['date_to']);
        }

        $transactions = $query->get();

        $summary = [
            'count' => $transactions->count(),
            'income' => (int)$transactions->sum('income'),
            'outcome' => (int)$transactions->sum('outcome'),
        ];
        $summary['net'] = $summary['income'] - $summary['outcome'];

        $categorySummary = $transactions
            ->groupBy(function ($item) {
                return optional($item->category)->category_name ?? 'Uncategorized';
            })
            ->map(function ($rows, $categoryName) {
                return [
                    'category_name' => $categoryName,
                    'entries' => $rows->count(),
                    'income' => (int)$rows->sum('income'),
                    'outcome' => (int)$rows->sum('outcome'),
                ];
            })
            ->values();

        if (($validated['export'] ?? null) === 'csv') {
            $filename = 'transaction-report-' . now()->format('Ymd-His') . '.csv';

            auditLog(
                action: 'transaction.export_csv',
                description: 'Exported transaction report CSV',
                entityType: 'Transaction',
                entityId: null,
                meta: [
                    'date_from' => $validated['date_from'] ?? null,
                    'date_to' => $validated['date_to'] ?? null,
                    'rows' => $transactions->count(),
                ]
            );

            return response()->streamDownload(function () use ($transactions) {
                $handle = fopen('php://output', 'w');
                fputcsv($handle, ['ID', 'Date', 'Category', 'Description', 'Income', 'Outcome']);

                foreach ($transactions as $transaction) {
                    fputcsv($handle, [
                        $transaction->id,
                        optional($transaction->created_at)->format('Y-m-d H:i:s'),
                        optional($transaction->category)->category_name,
                        $transaction->description,
                        $transaction->income,
                        $transaction->outcome,
                    ]);
                }

                fclose($handle);
            }, $filename, [
                'Content-Type' => 'text/csv',
            ]);
        }

        return view('/transaction/report', compact('title', 'transactions', 'summary', 'categorySummary'));
    }
}
