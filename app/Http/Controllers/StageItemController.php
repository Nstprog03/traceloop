<?php

namespace App\Http\Controllers;

use App\Models\StageItem;
use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Stage;

class StageItemController extends Controller
{
    public function assign(Request $request)
    {
        $stageId = $request->stage_id;

        // Delete existing stage items
        StageItem::where('stage_id', $stageId)->delete();

        // Re-insert new stage items
        if ($request->items) {
            foreach ($request->items as $itemId) {
                StageItem::create([
                    'stage_id' => $stageId,
                    'item_id' => $itemId,
                    'value' => $request->values[$itemId]
                ]);
            }
        }

        return response()->json(['status' => 'success']);
    }
    public function getItems(Request $request)
    {
        $stageId = $request->input('stage_id');

        // // Fetch the items assigned to the given stage
        $items = StageItem::where('stage_id', $stageId)
                          ->join('consumable_items_for_batch', 'stage_items.item_id', '=', 'consumable_items_for_batch.id')
                          ->select('stage_items.value', 'consumable_items_for_batch.id as item_id', 'consumable_items_for_batch.fields as item_name')
                          ->get();

        // Return a JSON response with the correct HTTP status code

        return response()->json($items, 200); // 200 is the success status code
    }
    public function add(Request $request)
    {
        $stageId = $request->input('stage_id');
        $itemId = $request->input('item_id');
        $value = $request->input('value');

        // Save the item to the stage
        StageItem::create([
            'stage_id' => $stageId,
            'item_id' => $itemId,
            'value' => $value,
        ]);

        return response()->json(['status' => 'success']);
    }

    // Method to remove item from the stage
    public function remove(Request $request)
    {
        $stageId = $request->input('stage_id');
        $itemId = $request->input('item_id');

        // Delete the item from the stage
        StageItem::where('stage_id', $stageId)
                 ->where('item_id', $itemId)
                 ->delete();

        return response()->json(['status' => 'success']);
    }
}
