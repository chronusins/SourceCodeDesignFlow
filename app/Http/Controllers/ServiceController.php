<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $services = Service::all();
        return view('services.index', compact('services'));
    }

    public function create()
    {
        $this->authorize('create', Service::class);
        return view('services.create');
    }

    public function store(StoreServiceRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('services', 'public');
        }

        $service = Service::create($data);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Create Service',
            'description' => "Service {$service->name} created.",
        ]);

        return redirect()->route('services.index')->with('success', 'Service created successfully.');
    }

    public function edit(Service $service)
    {
        $this->authorize('update', $service);
        return view('services.edit', compact('service'));
    }

    public function update(UpdateServiceRequest $request, Service $service)
    {
        $data = $request->validated();
        if ($request->hasFile('image')) {
            if ($service->image) {
                Storage::disk('public')->delete($service->image);
            }
            $data['image'] = $request->file('image')->store('services', 'public');
        }

        $service->update($data);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Update Service',
            'description' => "Service {$service->name} updated.",
        ]);

        return redirect()->route('services.index')->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service)
    {
        $this->authorize('delete', $service);
        if ($service->image) {
            Storage::disk('public')->delete($service->image);
        }
        $service->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Delete Service',
            'description' => "Service {$service->name} deleted.",
        ]);

        return redirect()->route('services.index')->with('success', 'Service deleted successfully.');
    }
}
