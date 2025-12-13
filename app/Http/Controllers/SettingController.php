<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;

class SettingController extends Controller
{
    public function index(Request $request, Tenant $tenant)
    {
        return Inertia::render('Tenant/Settings/Index', [
            'tenant' => $tenant,
        ]);
    }

    public function update(Request $request, Tenant $tenant)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:tenants,slug,' . $tenant->id_tenant . ',id_tenant',
            'address' => 'nullable|string|max:500',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'video_link_path' => 'nullable|url|max:500',
            'timezone' => 'required|string|max:50',
            'ticket_padding_digits' => 'required|integer|min:2|max:6',
            'printer_width' => 'nullable|integer|min:200|max:800',
            'is_active' => 'required|boolean',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = [
            'name' => $validated['name'],
            'slug' => Str::slug($validated['slug']),
            'address' => $validated['address'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'video_link_path' => $validated['video_link_path'],
            'timezone' => $validated['timezone'],
            'ticket_padding_digits' => $validated['ticket_padding_digits'],
            'printer_width' => $validated['printer_width'] ?? 384,
            'is_active' => $validated['is_active'],
            'updated_by' => $request->user()->id_user,
        ];

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($tenant->logo_path && Storage::disk('public')->exists($tenant->logo_path)) {
                Storage::disk('public')->delete($tenant->logo_path);
            }

            // Store new logo
            $logoPath = $request->file('logo')->store('logos', 'public');
            $data['logo_path'] = $logoPath;
        }

        $tenant->update($data);

        return redirect()->back()->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
