<?php

namespace App\Http\Controllers;

use App\Models\SavingsGoal;
use Illuminate\Http\Request;

class SavingsGoalController extends Controller
{
    public function index()
    {
        $goals = SavingsGoal::orderBy('created_at', 'desc')->get();
        return view('savings.index', compact('goals'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'target_amount' => 'required|numeric|min:0',
            'target_date' => 'nullable|date',
            'icon' => 'nullable|string|max:10',
        ]);

        SavingsGoal::create($validated);

        return redirect()->route('savings.index')
            ->with('success', 'Savings goal created successfully!');
    }

    public function addMoney(Request $request, SavingsGoal $goal)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
        ]);

        $goal->current_amount += $validated['amount'];
        $goal->save();

        return redirect()->route('savings.index')
            ->with('success', 'Money added to savings goal!');
    }

    public function destroy(SavingsGoal $goal)
    {
        $goal->delete();

        return redirect()->route('savings.index')
            ->with('success', 'Savings goal deleted successfully!');
    }
}
