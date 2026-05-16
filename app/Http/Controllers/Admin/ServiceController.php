<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Service;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Hash;

class ServiceController extends Controller
{
    public function Grid()
    {
        $services = Service::orderByDesc('id')->get();
        $totalCount = Service::count();
        $activeCount = Service::where('status', '1')->count();
        $InactiveCount = Service::where('status', '2')->count();
        return view('admin.pages.services.grid', compact('services', 'totalCount', 'activeCount', 'InactiveCount'));
    }


    public function Add(Request $request)
    {
        $validated = $request->validate([
            'service_name'          => 'required|string|max:255',
            'service_icon'          => 'required|string|max:255',
            'service_description'   => 'required|string',
            'status'                => 'required|in:0,1',
        ], [
            'service_name.required'             => 'Please enter Sevice Name.',
            'service_icon.required'             => 'Please enter Sevice Icon.',
            'service_description.required'      => 'Please enter Sevice Description.',
            'status.required'                   => 'Please select a Status.',
        ]);

        DB::beginTransaction();

        try {
            Service::create([
                'service_name'                 => $validated['service_name'],
                'service_icon'                 => $validated['service_icon'],
                'service_description'          => $validated['service_description'],
                'status'                       => $validated['status'],
                'added_by'                     => Auth::user()->username,
            ]);

            logHistory(Auth::user()->username, $request->ip(), 'Service Added ' . $request->service_name);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Service added successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function View(Request $request)
    {
        $service = Service::findOrFail($request->id);
        return view('admin.pages.services.view', compact('service'));
    }

    public function Edit(Request $request)
    {
        $service = Service::findOrFail($request->id);
        return view('admin.pages.services.edit', compact('service'));
    }

    public function Update(Request $request)
{
    $validated = $request->validate([
        'serviceicon'        => 'required|string|max:255',
        'servicedescription' => 'required|string',
        'ser_status'              => 'required|in:0,1',
    ]);

    DB::beginTransaction();
    try {
        $service = Service::findOrFail($request->id);

        $service->update([
            'service_icon'        => $validated['serviceicon'],
            'service_description' => $validated['servicedescription'],
            'status'              => $validated['ser_status'],
            'updated_by'          => Auth::user()->username,
        ]);

        logHistory(Auth::user()->username, $request->ip(), 'Service Updated ' . $request->service_name);

        DB::commit();
        return response()->json(['success' => true, 'message' => 'Service updated successfully!']);
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
    }
}


public function Delete(Request $request)
{
    $validated = $request->validate([
        'id' => 'required|exists:services,id',
    ]);

    DB::beginTransaction();
    try {
        $service = Service::findOrFail($request->id);

        $serviceName = $service->service_name;

        $service->delete();

        logHistory(Auth::user()->username, $request->ip(), 'Service Deleted ' . $serviceName);

        DB::commit();
        return response()->json(['success' => true, 'message' => 'Service deleted successfully!']);
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
    }
}

}
