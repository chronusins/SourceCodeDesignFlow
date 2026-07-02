<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Http\Requests\UploadResultRequest;
use App\Http\Requests\RevisionRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $user = Auth::user();
        if ($user->hasRole('Admin')) {
            $orders = Order::with(['user', 'service'])->latest()->get();
        } else {
            $orders = Order::with(['service'])->where('user_id', $user->id)->latest()->get();
        }
        return view('orders.index', compact('orders'));
    }

    public function create(Request $request)
    {
        $service_id = $request->get('service_id');
        $service = Service::findOrFail($service_id);
        return view('orders.create', compact('service'));
    }

    public function store(StoreOrderRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();
        
        if ($request->hasFile('brief_file')) {
            $data['brief_file'] = $request->file('brief_file')->store('briefs', 'local'); // 'local' is private
        }

        $order = Order::create($data);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Create Order',
            'description' => "Order #{$order->id} created for Service ID {$order->service_id}",
        ]);

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dibuat!');
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);
        return view('orders.show', compact('order'));
    }

    public function update(UpdateOrderRequest $request, Order $order)
    {
        $this->authorize('update', $order);
        
        if ($request->has('status') && Auth::user()->hasRole('Admin')) {
            $order->update(['status' => $request->status]);
            
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'Update Order Status',
                'description' => "Order #{$order->id} status updated to {$request->status}",
            ]);
        }

        return redirect()->back()->with('success', 'Order updated successfully.');
    }

    public function uploadResult(UploadResultRequest $request, Order $order)
    {
        $this->authorize('update', $order);

        $data = $request->validated();
        if ($request->hasFile('result_file')) {
            $data['result_file'] = $request->file('result_file')->store('results', 'local');
        }
        
        $order->update($data);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Upload Result',
            'description' => "Result uploaded for Order #{$order->id}",
        ]);

        return redirect()->back()->with('success', 'Hasil desain berhasil diunggah.');
    }

    public function requestRevision(RevisionRequest $request, Order $order)
    {
        $this->authorize('update', $order);
        
        $order->update([
            'revision_notes' => $request->revision_notes,
            'status' => 'Revision',
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Request Revision',
            'description' => "Revision requested for Order #{$order->id}",
        ]);

        return redirect()->back()->with('success', 'Permintaan revisi berhasil dikirim.');
    }

    public function downloadBrief(Order $order)
    {
        $this->authorize('download', $order);
        if (!$order->brief_file || !Storage::disk('local')->exists($order->brief_file)) {
            abort(404, 'File not found.');
        }
        return Storage::disk('local')->download($order->brief_file);
    }

    public function downloadResult(Order $order)
    {
        $this->authorize('download', $order);
        if (!$order->result_file || !Storage::disk('local')->exists($order->result_file)) {
            abort(404, 'File not found.');
        }
        return Storage::disk('local')->download($order->result_file);
    }
}
