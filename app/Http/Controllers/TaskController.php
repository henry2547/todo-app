<?php

namespace App\Http\Controllers;

use App\Models\Tasks;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){
        $tasks = Tasks::where('user_id', Auth::id())->latest()->get();
        return view('dashboard', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {
        return view('tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request){
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'in:pending,done,urgent',
            'due_date'    => 'nullable|date',
        ]);

        $task = new Tasks();
        $task->user_id = Auth::id();
        $task->title = $request->input('title');
        $task->description = $request->input('description');
        $task->status = $request->input('status', 'pending');
        $task->due_date = $request->input('due_date');
        $task->save();

        return redirect()->route('dashboard')->with('success', 'Task created successfully.');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id){
        $task = Tasks::where('id', $id)
            ->where('user_id', Auth::user()->id)
            ->firstOrFail();

        return view('dashboard', compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id){
        $task = Tasks::where('id', $id)
            ->where('user_id', Auth::user()->id)
            ->firstOrFail();

        return view('tasks.edit', compact('task'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id){
        // Validate input
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:pending,done,urgent',
            'due_date'    => 'nullable|date',
        ]);

        $task = Tasks::where('id', $id)
            ->where('user_id', Auth::user()->id)
            ->firstOrFail();

        $task->update($validated);

        return redirect()->route('dashboard')
            ->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id){
        $task = Tasks::where('id', $id)
            ->where('user_id', Auth::user()->id)
            ->firstOrFail();

        // Delete the task
        $task->delete();

        return redirect()->route('dashboard')
            ->with('success', 'Task deleted successfully.');
    }
}
