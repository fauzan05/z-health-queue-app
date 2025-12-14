<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tiket Antrian</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            width: 80mm;
            padding: 10mm;
            font-size: 10pt;
        }
        
        .ticket {
            text-align: center;
        }
        
        .header {
            margin-bottom: 5mm;
            border-bottom: 2px dashed #000;
            padding-bottom: 5mm;
        }
        
        .logo {
            width: 40mm;
            height: 40mm;
            margin: 0 auto 3mm;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f0f0f0;
            border-radius: 10px;
        }
        
        .logo-text {
            font-size: 24pt;
            font-weight: bold;
            color: #333;
        }
        
        .tenant-name {
            font-size: 14pt;
            font-weight: bold;
            margin-bottom: 2mm;
        }
        
        .ticket-label {
            font-size: 10pt;
            margin: 5mm 0 2mm;
            color: #666;
        }
        
        .ticket-number {
            font-size: 48pt;
            font-weight: bold;
            letter-spacing: 8px;
            margin: 5mm 0;
            line-height: 1;
        }
        
        .divider {
            border-top: 2px dashed #000;
            margin: 5mm 0;
        }
        
        .info-section {
            text-align: left;
            margin: 5mm 0;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 2mm 0;
            font-size: 9pt;
        }
        
        .info-label {
            font-weight: bold;
            color: #333;
        }
        
        .info-value {
            color: #666;
        }
        
        .service-name {
            font-size: 12pt;
            font-weight: bold;
            margin: 3mm 0;
            padding: 3mm;
            background: #f5f5f5;
            border-radius: 5px;
        }
        
        .footer {
            margin-top: 5mm;
            border-top: 2px dashed #000;
            padding-top: 5mm;
            font-size: 9pt;
            line-height: 1.6;
        }
        
        .footer-note {
            color: #666;
            margin-bottom: 2mm;
        }
        
        .qr-code {
            width: 30mm;
            height: 30mm;
            margin: 5mm auto;
            display: block;
        }
    </style>
</head>
<body>
    <div class="ticket">
        <!-- Header -->
        <div class="header">
            @if($tenant->logo_path && file_exists(storage_path('app/public/' . $tenant->logo_path)))
                @php
                    $logoPath = storage_path('app/public/' . $tenant->logo_path);
                    $logoData = base64_encode(file_get_contents($logoPath));
                    $logoMime = mime_content_type($logoPath);
                @endphp
                <img src="data:{{ $logoMime }};base64,{{ $logoData }}" alt="Logo" style="width: 40mm; height: auto; margin-bottom: 3mm;">
            @else
                <div class="logo">
                    <div class="logo-text">{{ strtoupper(substr($tenant->name, 0, 1)) }}</div>
                </div>
            @endif
            <div class="tenant-name">{{ $tenant->name }}</div>
            @if($tenant->address)
                <div style="font-size: 8pt; color: #666;">{{ $tenant->address }}</div>
            @endif
        </div>
        
        <!-- Ticket Number -->
        <div class="ticket-label">NOMOR ANTRIAN</div>
        <div class="ticket-number">{{ $ticket->ticket_code }}</div>
        
        <!-- Service Info -->
        <div class="service-name">{{ $service->name }}</div>
        
        <div class="divider"></div>
        
        <!-- Details -->
        <div class="info-section">
            <div class="info-row">
                <span class="info-label">Tanggal:</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($ticket->transaction_date)->format('d M Y') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Waktu:</span>
                <span class="info-value">{{ $ticket->created_at->format('H:i') }} WIB</span>
            </div>
            @if($ticket->customer_name)
                <div class="info-row">
                    <span class="info-label">Nama:</span>
                    <span class="info-value">{{ $ticket->customer_name }}</span>
                </div>
            @endif
        </div>
        
        <div class="divider"></div>
        
        <!-- QR Code -->
        <img src="data:image/png;base64,{{ $qrCode }}" alt="QR Code" class="qr-code">
        
        <!-- Footer -->
        <div class="footer">
            <div class="footer-note" style="font-weight: bold;">
                Harap tunggu panggilan di layar monitor
            </div>
            <div class="footer-note" style="margin-top: 3mm;">
                Scan QR Code di atas
            </div>
            <div class="footer-note">
                untuk melihat status antrian
            </div>
            @if($tenant->phone)
            <div class="footer-note" style="margin-top: 3mm; font-weight: bold;">
                CS: {{ $tenant->phone }}
            </div>
            @endif
            <div class="footer-note" style="margin-top: 3mm;">
                Simpan tiket ini dengan baik
            </div>
            <div class="footer-note" style="margin-top: 3mm; font-size: 8pt;">
                Terima kasih atas kunjungan Anda
            </div>
        </div>
    </div>
</body>
</html>
