<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Extension Receipt - {{ $booking->booking_number }}</title>
    <style>
        @page { margin: 20px; size: A5 landscape; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 11px; color: #003366; margin: 0; padding: 10px; border: 2px solid #003366; }
        .voucher-header { width: 100%; border-bottom: 2px solid #003366; padding-bottom: 10px; margin-bottom: 20px; }
        .header-left { width: 30%; float: left; }
        .header-center { width: 40%; text-align: center; float: left; }
        .header-right { width: 25%; float: right; }
        table { width: 100%; border-collapse: collapse; }
        td { border: 1px solid #003366; padding: 4px; }
    </style>
</head>
<body>

    <div class="voucher-header">
        <div class="header-left">
            <img src="{{ pdfLogoPath() }}" alt="Vista Hotel LLC Logo" style="max-height: 38px; max-width: 110px;"><br>
            <div style="font-size: 14px; font-weight: bold; text-transform: uppercase;">{{ pdfHotelName() }}</div>
        </div>

        <div class="header-center">
            <div style="background: #003366; color: white; padding: 5px; font-size: 14px; font-weight: bold;">
                EXTENSION RECEIPT VOUCHER
            </div>
            <div style="font-size: 10px; margin-top: 5px;">
                Booking: <strong>{{ $booking->booking_number }}</strong> | Ext ID: <strong>#{{ $extension->id }}</strong>
            </div>
        </div>

        <div class="header-right">
            <div style="border: 1px solid #003366; padding: 5px; font-size: 10px;">
                Date: <strong>{{ \Carbon\Carbon::parse($extension->created_at)->format('d / m / Y') }}</strong>
            </div>
        </div>
        <div style="clear: both;"></div>
    </div>

    <div class="voucher-body">
        <div style="width: 55%; float: left;">
            <table style="width: 100%; margin-bottom: 15px;">
                <tr style="background: #eee;">
                    <th>Description</th>
                    <th>Details</th>
                </tr>
                <tr>
                    <td>Check In</td>
                    <td>{{ \Carbon\Carbon::parse($extension->check_in)->format('d-m-Y') }}</td>
                </tr>
                <tr>
                    <td>Check Out</td>
                    <td>{{ \Carbon\Carbon::parse($extension->check_out)->format('d-m-Y') }}</td>
                </tr>
                <tr>
                    <td>Fare Amount</td>
                    <td>{{ showAmount($extension->booking_fare) }}</td>
                </tr>
                @if($extension->extra_charge > 0)
                <tr>
                    <td>Extra Charges</td>
                    <td>{{ showAmount($extension->extra_charge) }}</td>
                </tr>
                @endif
                <tr style="font-weight: bold; background: #f1f5f9;">
                    <td>Total Payable</td>
                    <td>{{ showAmount($extension->booking_fare + ($extension->extra_charge ?? 0)) }}</td>
                </tr>
            </table>
        </div>

        <div style="width: 40%; float: right; font-size: 11px;">
            <div style="margin-bottom: 10px;"><strong>Received From:</strong> {{ $booking->tenant->tenant_name }}</div>
            <div style="margin-bottom: 10px;"><strong>Emirates ID:</strong> {{ $booking->tenant->emirates_id }}</div>
            <div style="margin-bottom: 10px;"><strong>Property:</strong> {{ $booking->building->name ?? 'N/A' }} - {{ $booking->room->flat_name }}</div>
            
            <div style="margin-top: 30px; border-top: 1px solid #003366; text-align: center; padding-top: 5px; font-size: 9px;">
                Authorized Signature
            </div>
        </div>
        <div style="clear: both;"></div>
    </div>

</body>
</html>
