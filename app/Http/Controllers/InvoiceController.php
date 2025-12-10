<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\InvoiceColumn;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    //

     public function invoice_columns_index(Request $request)
    {
        $adminId = Auth::id();
        $allColumns = InvoiceColumn::where('user_id', $adminId)
            ->where('is_visible', true)
            ->get();

        return response()->json(['columns' => $allColumns]);
    }
    public function updatecolumns(Request $request)
    {
        $userId = Auth::id();
        $columns = $request->input('columns', []);

        foreach ($columns as $key => $data) {
            $existing = InvoiceColumn::where('key', $key)->where('user_id', $userId)->first();
            //   return response()->json(['status' => $existing]);
            if ($existing) {
                // Update existing column
                // if ($existing->is_custom) {
                //     $existing->name = $data['name'];
                //     $existing->type = $data['type'];
                // }
                $existing->name = $data['name'];
                if ($existing->is_custom) {
                    $existing->type = $data['type'];
                }

                $existing->is_visible = isset($data['is_visible']);
                $existing->save();
            } else {
                // Add new custom column
                InvoiceColumn::create([
                    'user_id' => $userId,
                    'name' => $data['name'],
                    'key' => $key,
                    'type' => $data['type'],
                    'is_custom' => true,
                    'is_visible' => isset($data['is_visible']),
                    'position' => InvoiceColumn::where('user_id', $userId)->max('position') + 1,
                ]);
            }
        }

        // Optionally: delete missing custom columns (if user removed row)
        $existingKeys = collect($columns)->keys();
        InvoiceColumn::where('user_id', $userId)
            ->where('is_custom', true)
            ->whereNotIn('key', $existingKeys)
            ->delete();

        // return response()->json(['status' => 'success']);

        $updatedColumns = InvoiceColumn::where('user_id', $userId)->where('is_visible', true)->get();

        return response()->json(['columns' => $updatedColumns]);
        // return response()->json([
        //     'status' => 'success',
        //     'columns' => InvoiceColumn::where('user_id', $userId)
        //         ->orderBy('position')
        //         ->get()
        //         ->map(function ($col) {
        //             return [
        //                 'name' => $col->name,
        //                 'key' => Str::slug(strtolower($col->name), '_'),
        //                 'type' => $col->type,
        //                 'is_custom' => $col->is_custom,
        //                 'is_visible' => $col->is_visible,
        //                 'position' => $col->position,
        //             ];
        //         })
        // return response()->json([
        //     'status' => 'success',
        //     'columns' => InvoiceColumn::where('user_id', Auth::id())
        //         ->where('is_visible', true)
        //         ->orderBy('position')
        //         ->get(['key', 'name', 'type'])
        // ]);
    }
}
