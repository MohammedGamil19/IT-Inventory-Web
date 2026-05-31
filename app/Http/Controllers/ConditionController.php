<?php

namespace App\Http\Controllers;

use App\Models\Condition;
use Illuminate\Http\Request;

class ConditionController extends Controller
{
    public function index()
{
    $conditions = Condition::orderBy('name')->get();
    return view('conditions.index', compact('conditions'));
}

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:conditions,name',
        ]);

        Condition::create(['name' => trim($request->name)]);

        return back()->with('success', 'Condition added successfully.');
    }

    public function update(Request $request, Condition $condition)
    {
        $request->validate([
            'name' => "required|string|max:255|unique:conditions,name,{$condition->id}",
        ]);

        $condition->update(['name' => trim($request->name)]);

        return back()->with('success', 'Condition updated successfully.');
    }

    public function destroy(Condition $condition)
    {
        if ($condition->assets()->count() > 0) {
            return back()->with('error', "Cannot delete \"{$condition->name}\" — it is used by {$condition->assets()->count()} asset(s).");
        }

        $condition->delete();

        return back()->with('success', 'Condition deleted successfully.');
    }
}