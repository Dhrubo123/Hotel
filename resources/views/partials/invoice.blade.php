<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Receipt Voucher - {{ is_array($booking) ? $booking['booking_number'] : $booking->booking_number }}</title>
    <style>
        @page { size: A5 landscape; margin: 5mm; }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            color: #003366; 
            margin: 0;
            padding: 7px;
            border: 2px solid #003366;
        }
        .ar {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            direction: rtl;
            display: inline;
            font-size: 8.5px;
            color: #555;
        }

        .ar-inline {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            direction: rtl;
            display: inline;
            font-size: 8px;
            color: #666;
            margin-top: 1px;
        }
        .ar-block {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            direction: rtl;
            display: block;
            font-size: 8px;
            color: #666;
            margin-top: 1px;
        }
        
        /* Layout Grid */
        .container { width: 100%; }
        .row { width: 100%; clear: both; display: block; margin-bottom: 10px; }
        .col-left { width: 35%; float: left; border-right: 1px solid #003366; padding-right: 10px; }
        .col-right { width: 60%; float: right; padding-left: 10px; }
        .clear { clear: both; }

        /* Header Styles */
        .header-top { border-bottom: 2px solid #003366; padding-bottom: 10px; margin-bottom: 10px; }
        .company-name { font-size: 16px; font-weight: bold; text-transform: uppercase; }
        .voucher-title { font-size: 18px; background: #003366; color: white; padding: 5px 15px; text-align: center; display: inline-block; }

        /* Table Styles for Payment Details */
        table.payment-table { width: 100%; border-collapse: collapse; }
        table.payment-table td { border: 1px solid #003366; padding: 4px; font-size: 10px; }
        .bg-grey { background-color: #f1f5f9; font-weight: bold; }

        /* Input Fields look-alike */
        .input-line { border-bottom: 1px dotted #003366; margin-bottom: 8px; padding-bottom: 2px; }
        .label { font-weight: bold; margin-right: 5px; }

        /* Footer / Signatures */
        .signature-box { width: 30%; float: left; text-align: center; border-top: 1px solid #003366; margin-top: 40px; margin-right: 3%; }
        .voucher-header { width: 100%; margin-bottom: 8px; }
        .receipt-payments { width: 100%; table-layout: fixed; border-collapse: collapse; font-size: 8px; margin-bottom: 5px; }
        .receipt-payments td { word-wrap: break-word; }
        .receipt-signature { border: 1px solid #003366; margin-bottom: 6px; text-align: center; }
        .receipt-signature-name { padding: 12px 3px 5px; font-weight: bold; word-wrap: break-word; }
        .receipt-signature-label { border-top: 1px dotted #003366; background: #f9f9f9; padding: 2px 0; font-size: 9px; text-transform: uppercase; }
    </style>
</head>
<body>
    @php
        // Object/Array safety helper
        $b_val = function($key) use ($booking) {
            return is_array($booking) ? ($booking[$key] ?? null) : ($booking->$key ?? null);
        };

        // Calculate the total based on your array data
        $total_amount = $b_val('booking_fare') + $b_val('service_cost') + $b_val('security_deposit') + $b_val('admin_charge') + $b_val('extra_charge') + $b_val('ejari') - $b_val('refund');
        $due = ($b_val('booking_fare') -$b_val('security_deposit')) - $b_val('paid_amount');
        
        // Sum up all payments passed in this array for the Receipt total
        $current_receipt_total = 0;
        $payment_methods = [];
        $latest_date = $b_val('check_in');

        foreach($payments as $pay) {
            $amt = is_array($pay) ? $pay['amount'] : $pay->amount;
            $meth = is_array($pay) ? $pay['payment_method'] : $pay->payment_method;
            $p_date = is_array($pay) ? $pay['payment_date'] : $pay->payment_date;
            
            $current_receipt_total += $amt;
            $payment_methods[] = strtolower($meth);
            $latest_date = $p_date; // Grab the date of the latest payment
        }
        //dd($payment_methods);

        // Split Total Receipt Amount into Dirhams and Fils
        $paidParts = explode('.', number_format($current_receipt_total, 2, '.', ''));
        $dhs = $paidParts[0];
        $fils = $paidParts[1];
        $printedPayments = collect($payments)->take(5);
        $earlierPayments = collect($payments)->slice(5);
        $earlierPaymentTotal = $earlierPayments->sum('amount');
    @endphp

    <div class="voucher-header">
    
    <div class="header-left" style="width: 30%; float: left;">
        <div style="display: table;">
            <div style="display: table-cell; vertical-align: middle; padding-right: 10px;">
                @php
                    // Logo Logic
                    $logoUrl = siteLogo('dark');
                    $logoRelativePath = parse_url($logoUrl, PHP_URL_PATH);
                    $fullPath = public_path(ltrim($logoRelativePath, '/'));
                    $imageData = null;
                    if (file_exists($fullPath) && is_file($fullPath)) {
                        $imageData = base64_encode(file_get_contents($fullPath));
                    }
                @endphp
                {{-- @if($imageData)
                    <img src="data:image/png;base64,{{ $imageData }}" style="height: 40px;" alt="Logo">
                @else
                    <div style="width: 50px; height: 40px; background: #eee;"></div>
                @endif --}}
            </div>
            <div style="display: table-cell; vertical-align: middle;">
                <div style="font-size: 14px; font-weight: bold; color: #003366; text-transform: uppercase;">
                    {{ pdfHotelName() }}
                </div>
                <div style="font-size: 9px; color: #666;">REAL ESTATE LLC</div>
            </div>
        </div>
        
        <!-- Checks boxes if the payment methods exist in the array -->
        <div style="margin-top: 6px; font-size: 8px;">
            <input type="checkbox" {{ in_array('bank transfer', $payment_methods) ? 'checked' : '' }}>Online Bank Transfer &nbsp;
            <input type="checkbox" {{ in_array('bank', $payment_methods) ? 'checked' : '' }}> Bank Deposit <br>
            <input type="checkbox" {{ in_array('cash', $payment_methods) ? 'checked' : '' }}> Cash &nbsp;
            <input type="checkbox" {{ in_array('cheque', $payment_methods) ? 'checked' : '' }}> Cheque &nbsp;
            <input type="checkbox"> Cheque Replacement &nbsp;
        </div>
    </div>

    <div class="header-center" style="width: 40%; float: left; text-align: center;">
        <div style="background: #003366; color: white; padding: 2px; font-size: 16px; font-weight: bold; margin-bottom: 6px;">
            RECEIPT VOUCHER 
        </div>
        <div style="font-size: 10px; color: #003366;">
            <span style="margin-right: 10px;">Booking No: <strong>{{ $b_val('booking_number') }}</strong></span><br>
            <div style="text-align: left; display: inline-block;">
                <input type="checkbox" > Rentals &nbsp;
                <input type="checkbox" checked> Booking &nbsp;
                <input type="checkbox"> Deposit &nbsp;
                <input type="checkbox"> Other
            </div>
        </div>
    </div>

    <div class="header-right" style="width: 25%; float: right;">
        <div style="border: 1px solid #003366; padding: 5px; margin-bottom: 5px; font-size: 10px;">
            Date: <strong>{{ \Carbon\Carbon::parse($latest_date)->format('d / m / Y') }}</strong>
        </div>
        
        <table style="width: 100%; border-collapse: collapse; font-size: 9px;">
    <tr style="background: #003366; color: white;">
        <th style="border: 1px solid #003366; padding: 3px; text-align: center; width: 40%;">Field</th>
        <th style="border: 1px solid #003366; padding: 3px; text-align: center;">Value</th>
    </tr>

    {{-- Building Row --}}
    <tr>
        <td style="border: 1px solid #003366; padding: 5px; text-align: center;">Building</td>
        <td style="border: 1px solid #003366; padding: 5px; text-align: center;">
            {{ $booking->building?->name ?? 'N/A' }}
        </td>
    </tr>

    {{-- Flat Name Row --}}
    <tr>
        <td style="border: 1px solid #003366; padding: 5px; text-align: center;">Flat Name</td>
        <td style="border: 1px solid #003366; padding: 5px; text-align: center;">
            {{ $booking->room?->flat_name ?? 'N/A' }}
        </td>
    </tr>

    {{-- Partition Name Row --}}
    <tr>
        <td style="border: 1px solid #003366; padding: 5px; text-align: center;">Partition Name</td>
        <td style="border: 1px solid #003366; padding: 5px; text-align: center;">
            {{ $booking->partition_id ? ($booking->partition->partition_name ?? 'Partition') : 'N/A' }}
        </td>
    </tr>
</table>
    </div>
    
    <div style="clear: both"></div>
</div>

<table style="width: 100%; table-layout: fixed; border-collapse: collapse;">
<tr>
    <td style="width: 35%; vertical-align: top; border-right: 1px solid #003366; padding-right: 7px;">
        
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 5px;">
            <tr>
                <td style="border: 1px solid #003366; width: 50%; text-align: center; font-size: 10px; font-weight: bold;">
                    {{ gs('cur_text') }}
                </td>
                <td style="border: 1px solid #003366; width: 50%; text-align: center; font-size: 10px; font-weight: bold;">
                    @lang('Fraction')
                </td>
            </tr>
            <tr style="height: 15px; text-align: center; font-weight: bold;">
                <td style="border: 1px solid #003366;">{{ $dhs }}</td>
                <td style="border: 1px solid #003366;">{{ $fils }}</td>
            </tr>
        </table>

        <div style="background: #003366; color: white; text-align: center; padding: 0px; font-weight: bold; font-size: 8px;">
            PAYMENT DETAILS 
        </div>

        <!-- LOOP THROUGH PAYMENTS ARRAY -->
        <table class="receipt-payments">
            <tr style="background: #eee; text-align: center;">
                <th style="border: 1px solid #003366; width: 35%;">Cheque/<span class="ar-inline" dir="rtl">شيك</span></th>
                <th style="border: 1px solid #003366; width: 21%;">Bank/<span class="ar-inline" dir="rtl">البنك</span></th>
                <th style="border: 1px solid #003366; width: 24%;">Amount/<span class="ar-inline" dir="rtl">المبلغ</span></th>
                <th style="border: 1px solid #003366; width: 20%;">Date/<span class="ar-inline" dir="rtl">التاريخ</span></th>
            </tr>
            @forelse($printedPayments as $pay)
                @php
                    $p_amt = is_array($pay) ? $pay['amount'] : $pay->amount;
                    $p_date = is_array($pay) ? $pay['payment_date'] : $pay->payment_date;
                    $p_method = is_array($pay) ? $pay['payment_method'] : $pay->payment_method;
                    $p_cheque = is_array($pay) ? ($pay['cheque_number'] ?? null) : ($pay->cheque_number ?? null);
                    $p_trx = is_array($pay) ? ($pay['transaction_id'] ?? null) : ($pay->transaction_id ?? null);
                    
                    // Prioritize showing cheque number, fallback to TRX ID if empty
                    $ref_no = (string) ($p_cheque ?: ($p_trx ?? 'N/A'));
                    if (mb_strlen($ref_no) > 26) {
                        $ref_no = mb_substr($ref_no, 0, 16) . '…' . mb_substr($ref_no, -8);
                    }
                @endphp
                <tr style="text-align: center;">
                    <td style="border: 1px solid #003366; padding: 2px;">{{ $ref_no }}</td>
                    <td style="border: 1px solid #003366; padding: 2px;">{{ $p_method }}</td>
                    <td style="border: 1px solid #003366; padding: 2px;">{{ number_format($p_amt, 2) }}</td>
                    <td style="border: 1px solid #003366; padding: 2px;">{{ \Carbon\Carbon::parse($p_date)->format('d/m/y') }}</td>
                </tr>
            @empty
                <tr><td colspan="4" style="border: 1px solid #003366; text-align: center; padding: 2px;">No payments found</td></tr>
            @endforelse
            @if($earlierPayments->isNotEmpty())
                <tr style="background: #eee; text-align: center;">
                    <td colspan="2" style="border: 1px solid #003366; padding: 2px;">{{ $earlierPayments->count() }} earlier payments</td>
                    <td style="border: 1px solid #003366; padding: 2px;">{{ number_format($earlierPaymentTotal, 2) }}</td>
                    <td style="border: 1px solid #003366; padding: 2px;">&mdash;</td>
                </tr>
            @endif
        </table>

        <table style="width: 100%; font-size: 9px; line-height: 1.2;">
            <tr><td>Booking Amnt / <span class="ar-inline" dir="rtl">مبلغ الحجز</span></td><td style="text-align: right;">{{ number_format($b_val('booking_fare') -($b_val('service_cost') + $b_val('security_deposit') + $b_val('admin_charge') + $b_val('extra_charge') + $b_val('ejari')), 2) }}</td></tr>
            <tr><td>Service Cost / <span class="ar-inline" dir="rtl">تكلفة الخدمة</span></td><td style="text-align: right;">{{ number_format($b_val('service_cost'), 2) }}</td></tr>
            <tr><td>Security Deposit / <span class="ar-inline" dir="rtl">مبلغ التأمين</span></td><td style="text-align: right;">{{ number_format($b_val('security_deposit'), 2) }}</td></tr>
            <tr><td>Admin Fees / <span class="ar-inline" dir="rtl">الرسوم الإدارية</span></td><td style="text-align: right;">{{ number_format($b_val('admin_charge'), 2) }}</td></tr>
            <tr><td>Extra Fees / <span class="ar-inline" dir="rtl">الرسوم الإضافية</span></td><td style="text-align: right;">{{ number_format($b_val('extra_charge'), 2) }}</td></tr>
            <tr><td>Ejari / <span class="ar-inline" dir="rtl">إيجاري</span></td><td style="text-align: right;">{{ number_format($b_val('ejari'), 2) }}</td></tr>
            <tr><td>Refund / <span class="ar-inline" dir="rtl">استرداد</span></td><td style="text-align: right;">{{ number_format($b_val('refund'), 2) }}</td></tr>
        </table>

        <div style="border: 2px solid #003366; margin-top: 5px; padding: 3px;">
            <table style="width: 100%; font-weight: bold; font-size: 11px;">
                <tr>
                    <td>OUTSTANDING / <span class="ar-inline" dir="rtl">المبلغ المستحق</span></td>
                    <td style="text-align: right; color: red;">{{ number_format($due, 2) }}</td>
                </tr>
            </table>
        </div>
    </td>

    <td style="width: 65%; vertical-align: top; padding-left: 9px;">
        
        <div style="font-size: 11px; margin-bottom: 8px;">
            <div style="margin-bottom: 5px;">
                <span style="font-weight: bold;">Received From / <span class="ar-inline" dir="rtl">تم الاستلام من</span></span>
                <span style="border-bottom: 1px dotted #000; display: inline-block; width: 60%;">
                    {{ is_array($booking) ? 'Walk-In Guest' : (optional($booking->tenant)->tenant_name ?? 'Walk-In Guest') }}
                </span>
            </div>
            <div style="margin-bottom: 5px;">
                <span style="font-weight: bold;">EID/Passport / <span class="ar-inline" dir="rtl">رقم الهوية الإماراتية</span></span>
                <span style="border-bottom: 1px dotted #000; display: inline-block; width: 55%;">
                    {{ is_array($booking) ? '.........................' : (optional($booking->tenant)->emirates_id ?? '.........................') }}
                </span>
            </div>
            <div style="margin-bottom: 5px;">
                <span style="font-weight: bold;">Notes / <span class="ar-inline" dir="rtl">ملاحظات</span></span>
                <span style="border-bottom: 1px dotted #000; display: inline-block; width: 75%;">
                    Payment for unit booking #{{ $b_val('booking_number') }}
                </span>
            </div>
        </div>

        <div style="width: 100%;">
            <div style="width: 45%; float: left; border: 1px solid #003366;">
                <div style="background: #003366; color: white; padding: 3px; font-size: 10px; font-weight: bold; text-align: center;">
                    RENT DETAILS / <span class="ar-inline" dir="rtl">المبلغ المستحق</span>
                </div>
                <div style="padding: 5px; font-size: 9px;">
                    <div style="margin-bottom: 5px; font-size: 9px;">
                        <span style="font-weight: bold;">Rent Type </span>
                        <span style="margin-left: 5px;">
                            <input type="checkbox" {{ $b_val('is_monthly') ? 'checked' : '' }}> Monthly
                        </span>
                        <span style="margin-left: 10px;">
                            <input type="checkbox" {{ !$b_val('is_monthly') ? 'checked' : '' }}> Contract 
                        </span>
                    </div>
                    <div style="font-size:12px;margin-bottom: 5px; font-weight:bold;">Check In: {{ \Carbon\Carbon::parse($b_val('check_in'))->format('d M Y') }}</div>
                    <div style="font-size:12px;margin-bottom: 5px; font-weight:bold;">Check Out: {{ \Carbon\Carbon::parse($booking->final_check_out ?: $booking->check_out)->format('d M Y') }}</div>
                    <div style="font-size:12px; font-weight:bold; color: #003366;">Period: {{ \Carbon\Carbon::parse($b_val('check_in'))->diffInDays($booking->final_check_out ?: $booking->check_out) + 1 }} Days</div>
                </div>
            </div>

           <div style="width: 45%; float: right; font-family: sans-serif;">
    
    <div class="receipt-signature">
            <div class="receipt-signature-name">
                {{ $booking->tenant->tenant_name }}
            </div>
            <div class="receipt-signature-label">
                    Customer Name / Signature
            </div>
    </div>

    <div class="receipt-signature">
            <div class="receipt-signature-name">
                {{ $booking->createdBy->first_name ?? 'N/A' }}
            </div>
            <div class="receipt-signature-label">
                    Receiver Name / Signature
            </div>
    </div>

</div>
<div style="clear: both;"></div>
        </div>
<div class="voucher-body" style="width: 100%; margin-top: 6px; border-top: 1px solid #ccc; padding-top: 5px;">

    <div class="main-left" style="width: 100%;">
        <div style="font-size: 10px; font-weight: bold; color: #003366; margin-bottom: 5px;">
            Transaction Summary / <span class="ar-inline" dir="rtl">إجمالي المبلغ المدفوع حتى تاريخه</span>
        </div>
        <table style="width: 100%; border-collapse: collapse; font-size: 9px;">
            <tr style="background: #eee;">
                <td style="width: 70%; border: 1px solid #ccc; padding: 3px; font-weight: bold;">Total Booking Cost / <span class="ar-inline" dir="rtl">إجمالي قيمة الحجز</span></td>
                <td style="border: 1px solid #ccc; padding: 3px; width: 30%;">{{ number_format($b_val('booking_fare'), 2) }}</td>
            </tr>
            <tr>
                <td style="width:70%;border: 1px solid #ccc; padding: 3px; font-weight: bold;">Total Paid to Date / <span class="ar-inline" dir="rtl">إجمالي المبلغ المدفوع حتى تاريخه</span></td>
                <td style="border: 1px solid #ccc; padding: 3px;">{{ number_format($b_val('paid_amount'), 2) }}</td>
            </tr>
            <tr style="background: #fdf2f2;">
                <td style="width:70%;border: 1px solid #ccc; padding: 3px; font-weight: bold; color: red;">Remaining Balance / <span class="ar-inline" dir="rtl">الرصيد المتبقي</span></td>
                <td style="border: 1px solid #ccc; padding: 3px; font-weight: bold; color: red;">{{ number_format($due, 2) }}</td>
            </tr>
        </table>
    </div>

    <div class="main-right" style="width: 100%; margin-top: 5px;">
        <div style="font-size: 10px; font-weight: bold; color: #003366; margin-bottom: 0px;">
            Terms:
        </div>
        <ul style="font-size: 8px; color: #333; line-height: 1.3; margin: 0; padding-left: 15px;">
            <li>Booking fee paid for blocking any unit is <strong>non-refundable</strong>.</li>
            <li>The checkout time & Date is no later than the contract.</li>
            <li>Notice period is strictly required to refund the security deposit.</li>
        </ul>
    </div>

    <div style="clear: both;"></div>
</div>
    </td>
</tr>
</table>

</body>
</html>
