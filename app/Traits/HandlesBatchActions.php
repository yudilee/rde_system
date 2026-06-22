<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

trait HandlesBatchActions
{
    public function batchDestroy(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }
        $ids = explode(',', $request->input('ids', ''));
        $modelClass = $this->getModelClass();
        $modelClass::whereIn('id', $ids)->delete();
        return redirect()->back()->with('success', count($ids) . ' items deleted.');
    }

    abstract protected function getModelClass(): string;
}
