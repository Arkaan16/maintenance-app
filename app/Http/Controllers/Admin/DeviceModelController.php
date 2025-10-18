<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DeviceModel;
use App\Models\Manufacturer;

class DeviceModelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $deviceModels = DeviceModel::with('manufacturer')->paginate(10);
        return view('admin.device-models.index', compact('deviceModels'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $manufacturers = Manufacturer::all();
        return view('admin.device-models.create', compact('manufacturers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'manufacturer_id' => 'required|exists:manufacturers,id'
        ]);

        DeviceModel::create($request->all());

        return redirect()->route('admin.device-models.index')->with('success', 'Device Model created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(DeviceModel $deviceModel)
    {
        $deviceModel->load('manufacturer');
        return view('admin.device-models.show', compact('deviceModel'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DeviceModel $deviceModel)
    {
        $manufacturers = Manufacturer::all();
        return view('admin.device-models.edit', compact('deviceModel', 'manufacturers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DeviceModel $deviceModel)
    {
        $request->validate([
            'name' => 'required',
            'manufacturer_id' => 'required|exists:manufacturers,id'
        ]);

        $deviceModel->update($request->all());

        return redirect()->route('admin.device-models.index')->with('success', 'Device Model updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DeviceModel $deviceModel)
    {
        $deviceModel->delete();
        return redirect()->route('admin.device-models.index')->with('success', 'Device Model deleted successfully.');
    }
}
