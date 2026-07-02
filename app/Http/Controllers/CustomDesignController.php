<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ActivityLog;

class CustomDesignController extends Controller
{
    /**
     * Show the custom design request form.
     */
    public function showForm()
    {
        return view('custom_design');
    }

    /**
     * Handle the form submission and redirect to WhatsApp.
     */
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'full_name'       => 'required|string|max:255',
            'email'           => 'required|email|max:255',
            'whatsapp'        => ['required', 'regex:/^\+?[\d\s\-]{9,15}$/'],
            'project_name'    => 'required|string|max:255',
            'design_type'     => 'required|in:Branding Kit,Packaging Design,Merchandise Design,Social Media Design,Website Design,Mobile App Design,Streaming Assets,Lainnya',
            'description'     => 'required|string|max:2000',
            'target_audience' => 'required|in:Mahasiswa,UMKM,Content Creator,Gamers,Perusahaan',
            'reference_link'  => 'nullable|string|max:500',
            'deadline'        => 'required|date|after:today',
            'budget'          => 'required|in:< Rp100.000,Rp100.000 - Rp500.000,Rp500.000 - Rp1.000.000,> Rp1.000.000',
            'reference_files' => 'nullable|array|max:5',
            'reference_files.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        // Handle uploaded reference files
        $fileNames = [];
        if ($request->hasFile('reference_files')) {
            foreach ($request->file('reference_files') as $file) {
                $file->store('custom_design_refs', 'public');
                $fileNames[] = $file->getClientOriginalName();
            }
        }

        // Build WhatsApp message
        $referenceInfo = '';
        if (!empty($validated['reference_link'])) {
            $referenceInfo .= "Link Referensi: {$validated['reference_link']}\n";
        }
        if (!empty($fileNames)) {
            $referenceInfo .= "File Referensi: " . implode(', ', $fileNames) . "\n";
        }
        if (empty($referenceInfo)) {
            $referenceInfo = "Referensi: -\n";
        }

        $message =
            "Halo Admin DesignFlow 👋\n\n" .
            "Saya ingin mengajukan Custom Design.\n\n" .
            "Nama: {$validated['full_name']}\n" .
            "Email: {$validated['email']}\n" .
            "WhatsApp: {$validated['whatsapp']}\n\n" .
            "Nama Project: {$validated['project_name']}\n" .
            "Jenis Desain: {$validated['design_type']}\n" .
            "Deskripsi Brief: {$validated['description']}\n" .
            "Target Audiens: {$validated['target_audience']}\n" .
            $referenceInfo .
            "Deadline: {$validated['deadline']}\n" .
            "Budget: {$validated['budget']}\n\n" .
            "Mohon informasi terkait estimasi biaya dan proses pengerjaan.\n\n" .
            "Terima kasih.";

        // Log activity if user is logged in
        if (Auth::check()) {
            ActivityLog::create([
                'user_id'     => Auth::id(),
                'action'      => 'Custom Design Request',
                'description' => "Submitted custom design brief for project: {$validated['project_name']}",
            ]);
        }

        $waUrl = 'https://wa.me/' . env('WHATSAPP_NUMBER') . '?text=' . urlencode($message);

        return redirect()->away($waUrl);
    }
}
