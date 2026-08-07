<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Visit Route Ticket</title>
<style>
    @page { margin: 8mm; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 7pt; color: #333; line-height: 1.4; margin: 0; padding: 0; }

    .header {
        border-top: 2.5pt solid #00225f;
        border-bottom: 2.5pt solid #d71a20;
        padding: 8px 0 6px;
        margin-bottom: 12px;
        text-align: center;
    }
    .header h1 { font-size: 13pt; font-weight: 700; color: #00225f; margin: 0; text-transform: uppercase; letter-spacing: 1px; }
    .header .subtitle { font-size: 7pt; color: #666; margin: 3px 0 0; }

    .ticket-box {
        border: 1.5pt dashed #00225f;
        padding: 14px;
        margin: 12px 0;
        text-align: center;
        background: #fafafa;
    }
    .ticket-box .ticket-number { font-size: 14pt; font-weight: 700; color: #00225f; margin: 6px 0; letter-spacing: 2px; }
    .ticket-box .ticket-label { margin: 0; font-size: 6.5pt; color: #999; text-transform: uppercase; }

    .qr-section { text-align: center; margin: 14px 0; }
    .qr-section img { width: 100px; height: 100px; }
    .qr-section .qr-label { margin: 4px 0 0; font-size: 6pt; color: #999; }

    h3 { font-size: 8pt; color: #039be5; margin: 10px 0 4px; padding-bottom: 2px; border-bottom: 1pt solid #039be5; }

    .info-table { width: 100%; border-collapse: collapse; margin: 4px 0; }
    .info-table td { padding: 2px 6px; font-size: 7pt; vertical-align: top; }
    .info-table td:first-child { font-weight: 700; color: #555; width: 120px; }

    .data-table { width: 100%; border-collapse: collapse; margin: 4px 0; }
    .data-table th { background: #F5F5F5; color: #333; font-weight: 700; font-size: 6.5pt; padding: 4px 6px; text-align: left; border: 0.5pt solid #666; text-transform: uppercase; }
    .data-table td { padding: 3px 6px; border: 0.5pt solid #666; font-size: 7pt; }

    .terms { margin: 12px 0 0; font-size: 6pt; color: #999; line-height: 1.6; }

    .footer {
        position: fixed;
        bottom: 6px;
        left: 0;
        right: 0;
        text-align: center;
        font-size: 6pt;
        color: #999;
    }
</style>
</head>
<body>

<div class="header">
    <h1>Visit Route Ticket</h1>
    <p class="subtitle">{{ $booking->visitRoute->title }}</p>
</div>

<div class="ticket-box">
    <p class="ticket-label">Ticket Number</p>
    <p class="ticket-number">{{ $booking->ticket_number }}</p>
    @if($isExpired ?? false)
        <p class="ticket-label" style="color:#d71a20;">Status: Expired — This ticket is no longer valid</p>
    @else
        <p class="ticket-label">Status: {{ ucfirst($booking->status) }}</p>
    @endif
</div>

@if($qrCode)
<div class="qr-section">
    <img src="{{ $qrCode }}" alt="QR Code">
    <p class="qr-label">Scan to verify your booking</p>
</div>
@endif

<h3>Route Details</h3>
<table class="info-table">
    <tr><td>Property:</td><td>{{ $booking->visitRoute->property->name ?? 'N/A' }}</td></tr>
    <tr><td>Date:</td><td>{{ $booking->visitRoute->scheduled_date?->format('d M Y') ?? 'N/A' }}</td></tr>
    <tr><td>Time:</td><td>{{ $booking->visitRoute->scheduled_time?->format('H:i') ?? 'N/A' }}</td></tr>
    <tr><td>Pickup Point:</td><td>{{ $booking->visitRoute->pickup_point }} @ {{ $booking->visitRoute->pickup_time?->format('H:i') ?? 'N/A' }}</td></tr>
    <tr><td>Capacity:</td><td>{{ $booking->visitRoute->booked_count }} / {{ $booking->visitRoute->capacity }}</td></tr>
</table>

@if($booking->visitRoute->notes)
<h3>Additional Notes</h3>
<p style="font-size:7pt;color:#666;margin:2px 0;">{{ $booking->visitRoute->notes }}</p>
@endif

<h3>Client Details</h3>
<table class="info-table">
    <tr><td>Name:</td><td>{{ $client->full_name ?? $client->first_name ?? 'N/A' }}</td></tr>
    <tr><td>Email:</td><td>{{ $client->email ?? 'N/A' }}</td></tr>
    <tr><td>Phone:</td><td>{{ $client->phone ?? $client->phone_number ?? 'N/A' }}</td></tr>
</table>

<div class="terms">
    Please arrive at the pickup point 15 minutes before the scheduled departure time.
    This ticket is valid only for the registered client. Present this ticket (digital or printout) upon boarding.
</div>

<div class="footer">Global Grid Surveyor Limited (GGS) — Generated {{ now()->format('d M Y H:i') }}</div>
</body>
</html>
