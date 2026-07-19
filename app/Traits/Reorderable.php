<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

trait Reorderable
{
    public function reorder(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|integer|exists:' . app($this->getModelClass())->getTable() . ',id',
            'items.*.sort_order' => 'required|integer|min:0',
        ]);

        foreach ($request->items as $item) {
            $model = app($this->getModelClass())->findOrFail($item['id']);
            $model->update(['sort_order' => $item['sort_order']]);
        }

        if (method_exists($this, 'logCustom')) {
            $this->logCustom('reorder', 'Reordered ' . class_basename($this->getModelClass()));
        }

        clear_frontend_cache();

        return response()->json(['message' => 'Order updated']);
    }

    abstract protected function getModelClass(): string;
}
