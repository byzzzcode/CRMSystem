<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Customer;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('customer')->get();

        return view('projects.index', compact('projects'));
    }

public function create()
{
    $customers = Customer::all();
    $selectedCustomer = request('customer_id');

    return view('projects.create', compact('customers', 'selectedCustomer'));
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'name' => 'required|string|max:255',
            'deadline' => 'nullable|date',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:New,In Progress,Completed,On Hold',
            'priority' => 'required|in:Low,Normal,High',
            'budget' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        Project::create($validated);

        return redirect()->route('projects.index');
    }

    public function show(string $id)
    {
        $project = Project::with('customer')->findOrFail($id);

        return view('projects.show', compact('project'));
    }

    public function edit(string $id)
    {
        $project = Project::findOrFail($id);
        $customers = Customer::all();

        return view('projects.edit', compact('project', 'customers'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'name' => 'required|string|max:255',
            'deadline' => 'nullable|date',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:New,In Progress,Completed,On Hold',
            'priority' => 'required|in:Low,Normal,High',
            'budget' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $project = Project::findOrFail($id);
        $project->update($validated);

        return redirect()->route('projects.index');
    }

    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);
        $project->delete();

        return redirect()->route('projects.index');
    }
}