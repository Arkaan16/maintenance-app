<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AssetStatus;

class AssetStatusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $statuses = AssetStatus::all();
        return view('admin.statuses.index', compact('statuses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.statuses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:asset_statuses,name'
        ]);

        AssetStatus::create($request->all());

        return redirect()->route('admin.statuses.index')->with('success', 'Status created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(AssetStatus $status)
    {
        return view('admin.statuses.show', compact('status'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AssetStatus $status)
    {
        return view('admin.statuses.edit', compact('status'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AssetStatus $status)
    {
        $request->validate([
            'name' => 'required|unique:asset_statuses,name,' . $status->id
        ]);

        $status->update($request->all());

        return redirect()->route('admin.statuses.index')->with('success', 'Status updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AssetStatus $status)
    {
        $status->delete();
        return redirect()->route('admin.statuses.index')->with('success', 'Status deleted successfully.');
    }
}
