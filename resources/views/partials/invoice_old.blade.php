<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>{{ gs()->siteName('Invoice') }}</title>
    <style>
        /* PDF specific resets */
        @page { margin: 40px; }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            color: #334155;
            line-height: 1.5;
            margin: 0;
        }

        /* Helpers */
        .float-left { float: left; }
        .float-right { float: right; }
        .clear { clear: both; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .primary-text { color: #2563eb; }

        /* Header Section */
        header {
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo-img { height: 50px; }
        .invoice-label {
            font-size: 24px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0;
        }

        /* Info Grid */
        .info-section { margin-bottom: 40px; }
        .info-box { width: 48%; }
        .info-title {
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 1px;
            color: #64748b;
            margin-bottom: 8px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 4px;
        }
        .info-content p { margin: 2px 0; }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background-color: #f8fafc;
            color: #475569;
            text-align: left;
            padding: 10px;
            font-size: 11px;
            text-transform: uppercase;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #f1f5f9;
        }
        .subhead {
            background-color: #f1f5f9;
            font-weight: bold;
            font-size: 11px;
        }

        /* Summary Area */
        .summary-container {
            width: 40%;
            float: right;
            margin-top: 20px;
        }
        .summary-row {
            padding: 6px 0;
            border-bottom: 1px solid #f1f5f9;
        }
        .summary-row.total {
            border-bottom: none;
            font-size: 14px;
            color: #2563eb;
            font-weight: bold;
        }

        .badge-due {
            color: #ef4444;
            font-weight: bold;
        }

        /* Page break prevention */
        .avoid-break { page-break-inside: avoid; }
    </style>
</head>

<body>
    @php
        $premiumServiceCount = count($booking->usedPremiumService);
        $due = $booking->total_amount - $booking->paid_amount;
        $activeBookedRooms = $booking->activeBookedRooms->groupBy('booked_for');
        $totalFare = $booking->activeBookedRooms->sum('fare');
    @endphp

    <header>
       <div class="logo float-left">
    @php
        // 1. Get the full URL from your helper (e.g., http://127.0.0.1:8000/assets/images/logo.png)
        $logoUrl = siteLogo('dark');
        
        // 2. Parse the URL to get only the path part (/assets/images/logo.png)
        $logoRelativePath = parse_url($logoUrl, PHP_URL_PATH);
        
        // 3. Convert that to a physical disk path (F:\laragon\www\Hotel\public\assets\...)
        // We use ltrim to remove the leading slash so public_path() works correctly
        $fullPath = public_path(ltrim($logoRelativePath, '/'));
        
        // 4. Default fallback if file is missing
        $imageData = null;
        if (file_exists($fullPath) && is_file($fullPath)) {
            $imageData = base64_encode(file_get_contents($fullPath));
        }
    @endphp

    @if($imageData)
        <img src="data:image/png;base64,{{ $imageData }}" style="height: 100px;" alt="Logo">
    @else
        {{-- Fallback to Site Name text if the image file isn't found on disk --}}
        <h3 class="primary-text">{{ gs()->siteName }}</h3>
    @endif
</div>
        <div class="float-right text-end">
            <h1 class="invoice-label primary-text">Invoice</h1>
            <p style="margin:0">#{{ $booking->booking_number }}</p>
            <p style="margin:0; color: #64748b;">Date: {{ date('d M, Y') }}</p>
        </div>
        <div class="clear"></div>
    </header>

    <main>
        <div class="info-section">
            <div class="info-box float-left">
                <div class="info-title">Invoice To</div>
                <div class="info-content">
                    <p class="fw-bold">{{ $booking->tenant->tenant_name }}</p>
                    <p>{{ $booking->tenant->email }}</p>
                    <p>+{{ $booking->tenant->mobile }}</p>
                </div>
            </div>
            <div class="info-box float-right text-end">
                <div class="info-title">Payment Status</div>
                <div class="info-content">
                    <p>Total: {{ showAmount($booking->total_amount) }}</p>
                    <p>Paid: {{ showAmount($booking->paid_amount) }}</p>
                    @if($due > 0)
                        <p class="badge-due">Balance Due: {{ showAmount($due) }}</p>
                    @else
                        <p style="color: #22c55e">Status: Fully Paid</p>
                    @endif
                </div>
            </div>
            <div class="clear"></div>
        </div>

        <h3 class="primary-text" style="font-size: 14px; margin-bottom: 10px;">Room Details</h3>
        <table>
            <thead>
                <tr>
                    <th>Room No.</th>
                    <th>Date</th>
                    <th class="text-end">Fare</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($activeBookedRooms as $date => $rooms)
                    @foreach ($rooms as $booked)
                        <tr>
                            <td>{{ $booked->room->room_number }}</td>
                            <td style="color: #64748b;">{{ showDateTime($date, 'd M, Y') }}</td>
                            <td class="text-end">{{ showAmount($booked->fare) }}</td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>

        @if ($premiumServiceCount)
            <div class="avoid-break">
                <h3 class="primary-text" style="font-size: 14px; margin-top: 30px; margin-bottom: 10px;">Additional Services</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Service</th>
                            <th>Room</th>
                            <th>Qty x Price</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($booking->usedPremiumService as $service)
                            <tr>
                                <td>{{ $service->premiumService->name }}</td>
                                <td>{{ $service->room->room_number }}</td>
                                <td>{{ $service->qty }} x {{ showAmount($service->unit_price) }}</td>
                                <td class="text-end">{{ showAmount($service->total_amount) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <div class="summary-container avoid-break">
            <div class="summary-row">
                <span class="float-left">Subtotal Fare</span>
                <span class="float-right">{{ showAmount($totalFare) }}</span>
                <div class="clear"></div>
            </div>
            
            @if ($booking->tax_charge > 0)
            <div class="summary-row">
                <span class="float-left">{{ gs()->tax_name }}</span>
                <span class="float-right">+{{ showAmount($booking->tax_charge) }}</span>
                <div class="clear"></div>
            </div>
            @endif

            @if ($booking->service_cost > 0)
            <div class="summary-row">
                <span class="float-left">Service Charges</span>
                <span class="float-right">+{{ showAmount($booking->service_cost) }}</span>
                <div class="clear"></div>
            </div>
            @endif

            @if ($booking->extraCharge() > 0)
            <div class="summary-row">
                <span class="float-left">Other Charges</span>
                <span class="float-right">+{{ showAmount($booking->extraCharge()) }}</span>
                <div class="clear"></div>
            </div>
            @endif

            <div class="summary-row total">
                <span class="float-left">Grand Total</span>
                <span class="float-right">{{ showAmount($booking->total_amount) }}</span>
                <div class="clear"></div>
            </div>
        </div>
        <div class="clear"></div>
    </main>

    <footer style="position: fixed; bottom: 0; width: 100%; text-align: center; color: #cbd5e1; font-size: 10px;">
        Generated by {{ gs()->siteName }} | Thank you for your business.
    </footer>
</body>
</html>