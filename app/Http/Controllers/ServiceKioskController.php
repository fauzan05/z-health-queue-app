<?php

namespace App\Http\Controllers;

use App\Models\QueueEntry;
use App\Models\Service;
use App\Models\Tenant;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Laravel\Reverb\Loggers\Log;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ServiceKioskController extends Controller
{
    /**
     * Display the service kiosk page (public - for taking tickets).
     */
    public function index(Tenant $tenant): Response
    {
        // Get all services that are visible on kiosk for this tenant
        $services = Service::where('id_tenant', $tenant->id_tenant)
            ->where('is_kiosk_visible', true)
            ->orderBy('name')
            ->get();

        return Inertia::render('Tenant/Services', [
            'tenant' => $tenant,
            'services' => $services,
        ]);
    }

    /**
     * Generate ticket and return ticket ID
     */
    public function generateTicket(Request $request, Tenant $tenant)
    {
        $validated = $request->validate([
            'id_service' => 'required|exists:services,id_service',
            'customer_name' => 'nullable|string|max:100',
            'customer_phone' => 'nullable|string|max:20',
        ]);

        $service = Service::findOrFail($validated['id_service']);

        // Verify service belongs to tenant
        if ($service->id_tenant !== $tenant->id_tenant) {
            abort(403, 'Unauthorized action.');
        }

        DB::beginTransaction();
        try {
            // Get today's date
            $today = now()->toDateString();

            // Get last ticket number for this service today
            $lastTicket = Ticket::where('id_tenant', $tenant->id_tenant)
                ->where('target_service_id', $service->id_service)
                ->where('transaction_date', $today)
                ->orderBy('ticket_number', 'desc')
                ->first();

            $nextNumber = $lastTicket ? $lastTicket->ticket_number + 1 : 1;
            // Use only first letter of letter_code and pad to 3 digits
            $letterCode = strtoupper(substr($service->letter_code, 0, 1));
            $ticketCode = $letterCode . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

            // Create ticket
            $ticket = Ticket::create([
                'id_tenant' => $tenant->id_tenant,
                'transaction_date' => $today,
                'ticket_number' => $nextNumber,
                'ticket_code' => $ticketCode,
                'target_service_id' => $service->id_service,
                'customer_name' => $validated['customer_name'] ?? null,
                'customer_phone' => $validated['customer_phone'] ?? null,
                'created_by' => null, // Kiosk (anonymous)
                'updated_by' => null,
            ]);

            // Determine initial service based on flow_type
            // If 'via_registration', the queue entry should go to Registration service first
            $initialServiceId = $service->flow_type === 'via_registration' 
                ? Service::where('id_tenant', $tenant->id_tenant)
                    ->where('is_registration', true)
                    ->first()->id_service ?? $service->id_service
                : $service->id_service;

            // Create queue entry
            $queueEntry = QueueEntry::create([
                'id_ticket' => $ticket->id_ticket,
                'id_service' => $initialServiceId,
                'status' => 'waiting',
                'priority' => 0,
                'check_in_at' => now(),
                'created_by' => null,
                'updated_by' => null,
            ]);

            DB::commit();

            // Broadcast queue created event
            broadcast(new \App\Events\QueueUpdated($queueEntry, $tenant->slug, 'created'));

            // Redirect to download URL using Inertia external redirect
            return Inertia::location(
                route('tenant.kiosk.download-ticket', [
                    'tenant' => $tenant->slug,
                    'ticket' => $ticket->id_ticket
                ])
            );

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error generating ticket: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Gagal membuat tiket. Silakan coba lagi.']);
        }
    }

    /**
     * Download ticket PDF
     */
    public function downloadTicket(Tenant $tenant, $ticketId)
    {
        $ticket = Ticket::with('targetService')->findOrFail($ticketId);
        // Verify ticket belongs to tenant
        if ($ticket->id_tenant !== $tenant->id_tenant) {
            abort(403, 'Unauthorized action.');
        }

        $queueEntry = QueueEntry::where('id_ticket', $ticket->id_ticket)->first();

        // Generate QR Code
        $qrCodeData = json_encode([
            'ticket_id' => $ticket->id_ticket,
            'ticket_code' => $ticket->ticket_code,
            'service' => $ticket->targetService->name,
            'date' => $ticket->transaction_date,
        ]);
        $qrCode = base64_encode(QrCode::format('png')->size(200)->generate($qrCodeData));

        // Generate PDF
        $pdf = PDF::loadView('pdf.ticket', [
            'tenant' => $tenant,
            'ticket' => $ticket,
            'service' => $ticket->targetService,
            'queueEntry' => $queueEntry,
            'qrCode' => $qrCode,
        ])
        ->setOption('page-width', '80mm')
        ->setOption('page-height', '200mm')
        ->setOption('margin-top', 0)
        ->setOption('margin-right', 0)
        ->setOption('margin-bottom', 0)
        ->setOption('margin-left', 0)
        ->setOption('orientation', 'Portrait');

        return $pdf->download('ticket-' . $ticket->ticket_code . '.pdf');
    }
}
