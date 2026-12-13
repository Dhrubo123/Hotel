<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Voucher - {{ $booking->contract_number }}</title>
    <style>
        @page { margin: 10px; size: A5 landscape; }

        body {
            margin: 0;
            padding: 15px;
            position: relative;
            color: #2c3e50;
            font-family: "DejaVu Sans", Helvetica, sans-serif;
            font-size: 10px;
        }

        .bold { font-weight: bold; }
        .uppercase { text-transform: uppercase; }
        .text-navy { color: #003366; }
        .text-gold { color: #b8860b; }

        .ar {
            display: inline;
            direction: rtl;
            color: #555;
            font-family: "DejaVu Sans", Arial, sans-serif;
            font-size: 8.5px;
        }

        .ar-block {
            display: block;
            margin-top: 1px;
            direction: rtl;
            color: #666;
            font-family: "DejaVu Sans", Arial, sans-serif;
            font-size: 8px;
        }

        .outer-border {
            height: 92%;
            padding: 15px;
            position: relative;
            z-index: 2;
            border: 3px double #003366;
        }

        .watermark {
            width: 100%;
            position: absolute;
            top: 50%;
            left: 50%;
            z-index: 1;
            transform: translate(-50%, -50%) rotate(-30deg);
            color: rgba(0, 51, 102, 0.04);
            font-size: 80px;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
        }

        .paid-stamp {
            padding: 5px 20px;
            position: absolute;
            top: 40%;
            left: 15%;
            z-index: 10;
            transform: rotate(-15deg);
            opacity: 0.2;
            color: #16803c;
            border: 4px double #16803c;
            border-radius: 10px;
            font-size: 30px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .header-table {
            width: 100%;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #003366;
        }

        .voucher-title {
            padding: 8px 25px;
            color: #fff;
            background: #003366;
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .main-content {
            display: table;
            width: 100%;
        }

        .left-col {
            display: table-cell;
            width: 35%;
            padding-right: 15px;
            vertical-align: top;
            border-right: 1px dotted #003366;
        }

        .right-col {
            display: table-cell;
            width: 65%;
            padding-left: 15px;
            vertical-align: top;
        }

        .financial-box {
            margin-top: 10px;
            padding: 10px;
            text-align: center;
            background: #f8fafc;
            border: 2px solid #003366;
        }

        .total-amount {
            margin: 5px 0;
            color: #003366;
            font-size: 18px;
            font-weight: bold;
        }

        table.trx-table {
            width: 100%;
            margin-top: 5px;
            border-collapse: collapse;
            font-size: 8px;
        }

        table.trx-table th {
            padding: 4px;
            color: #fff;
            background: #003366;
            border: 1px solid #003366;
        }

        table.trx-table td {
            padding: 4px;
            text-align: center;
            border: 1px solid #cbd5e1;
        }

        .sig-line {
            width: 40%;
            padding-top: 5px;
            text-align: center;
            border-top: 1px solid #003366;
            font-size: 8.5px;
        }
    </style>
</head>
<body>
    @php
        $currentPayment = $payments->first();
        $totalAmount = (float) $booking->total_amount;
        $paidAmount = (float) $booking->paid_amount;
        $dueAmount = max($totalAmount - $paidAmount, 0);
        $voucherAmount = (float) ($currentPayment?->amount ?? 0);
        $room = $booking->room;
        $owner = $booking->owner;
    @endphp

    <div class="watermark">{{ pdfHotelName() }}</div>

    <div class="outer-border">
        @if($currentPayment && (int) $currentPayment->status === 1)
            <div class="paid-stamp">
                Paid / <span class="ar" style="font-size: 20px;">مدفوع</span>
            </div>
        @endif

        <table class="header-table">
            <tr>
                <td style="width: 32%;">
                    <img src="{{ pdfLogoPath() }}" alt="Vista Hotel LLC Logo" style="max-height: 40px; max-width: 120px;"><br>
                    <div class="text-navy uppercase" style="font-size: 18px; font-weight: bold; letter-spacing: 2px;">
                        {{ pdfHotelName() }}
                    </div>
                    <div style="color: #666; font-size: 8px;">PREMIUM HOSPITALITY SERVICES</div>
                    <div class="ar-block" style="font-size: 8px;">خدمات الضيافة المتميزة</div>
                </td>
                <td style="width: 36%; text-align: center;">
                    <span class="voucher-title uppercase">Payment Voucher</span>
                </td>
                <td style="width: 32%; text-align: right;">
                    <div class="bold text-navy" style="font-size: 11px;">
                        {{ $currentPayment?->voucher_no ?? $booking->contract_number }}
                    </div>
                    <div style="font-size: 9px;">
                        Date / <span class="ar">التاريخ</span>:
                        {{ $currentPayment?->received_date
                            ? \Carbon\Carbon::parse($currentPayment->received_date)->format('d M, Y')
                            : now()->format('d M, Y') }}
                    </div>
                </td>
            </tr>
        </table>

        <div class="main-content">
            <div class="left-col">
                <div class="bold text-navy uppercase" style="font-size: 8.5px;">
                    Contract Summary / <span class="ar" style="font-size: 8px;">ملخص العقد</span>
                </div>

                <table style="width: 100%; margin-top: 5px; font-size: 9px; line-height: 1.8;">
                    <tr>
                        <td>
                            Contract Amount
                            <span class="ar-block">قيمة العقد</span>
                        </td>
                        <td style="text-align: right;">{{ showAmount($totalAmount) }}</td>
                    </tr>
                    <tr>
                        <td>
                            Total Paid
                            <span class="ar-block">إجمالي المدفوع</span>
                        </td>
                        <td style="text-align: right;">{{ showAmount($paidAmount) }}</td>
                    </tr>
                    <tr class="bold text-gold">
                        <td>
                            Due Balance
                            <span class="ar-block" style="color: #b8860b;">الرصيد المستحق</span>
                        </td>
                        <td style="text-align: right;">{{ showAmount($dueAmount) }}</td>
                    </tr>
                    <tr>
                        <td>
                            Contract Period
                            <span class="ar-block">مدة العقد</span>
                        </td>
                        <td style="text-align: right;">
                            {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}<br>
                            to {{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}
                        </td>
                    </tr>
                </table>

                <div class="financial-box">
                    <div style="color: #64748b; font-size: 8px;">
                        AMOUNT PAID / <span class="ar">المبلغ المدفوع</span>
                    </div>
                    <div class="total-amount">{{ showAmount($voucherAmount) }}</div>
                </div>
            </div>

            <div class="right-col">
                <div style="margin-bottom: 10px;">
                    <span class="uppercase bold" style="color: #64748b; font-size: 8px;">
                        Paid To / <span class="ar">دفع إلى</span>:
                    </span><br>
                    <span style="display: block; width: 100%; border-bottom: 1px solid #ccc; font-size: 12px; font-weight: bold;">
                        {{ $owner?->owner_name ?? 'N/A' }}
                    </span>
                    <span style="font-size: 8px; color: #64748b;">
                        {{ $owner?->phone ?? '' }}
                        @if($owner?->email)
                            | {{ $owner->email }}
                        @endif
                    </span>
                </div>

                <div style="margin-bottom: 12px; font-size: 9px;">
                    <span class="uppercase bold" style="color: #64748b; font-size: 8px;">
                        Contract &amp; Unit / <span class="ar">العقد والوحدة</span>:
                    </span><br>
                    Contract: <span class="bold">{{ $booking->contract_number }}</span><br>
                    Building: <span class="bold">{{ $room?->building?->name ?? 'N/A' }}</span>
                    | Unit: <span class="bold">{{ $room?->flat_name ?? $room?->room_number ?? 'N/A' }}</span>
                </div>

                <div class="bold text-navy uppercase" style="font-size: 8.5px;">
                    Payment Details / <span class="ar" style="font-size: 8px;">تفاصيل الدفع</span>
                </div>

                <table class="trx-table">
                    <thead>
                        <tr>
                            <th>Voucher No.<span class="ar-block" style="color: #ccc;">رقم القسيمة</span></th>
                            <th>Method<span class="ar-block" style="color: #ccc;">طريقة الدفع</span></th>
                            <th>Account / Cheque<span class="ar-block" style="color: #ccc;">الحساب / الشيك</span></th>
                            <th>Amount<span class="ar-block" style="color: #ccc;">المبلغ</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                            <tr>
                                <td>{{ $payment->voucher_no ?? '-' }}</td>
                                <td>{{ $payment->payment_type ?? '-' }}</td>
                                <td>{{ $payment->cheque_number ?: ($payment->receipt_account ?: '-') }}</td>
                                <td class="bold">{{ showAmount((float) $payment->amount) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">No payment information found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                @if($currentPayment?->note)
                    <div style="margin-top: 8px; font-size: 8px;">
                        <span class="bold">Note:</span> {{ $currentPayment->note }}
                    </div>
                @endif

                <table style="width: 100%; margin-top: 30px;">
                    <tr>
                        <td class="sig-line">
                            Owner Signature
                            <span class="ar-block">توقيع المالك</span>
                        </td>
                        <td style="width: 20%; text-align: center;">
                            <div style="width: 35px; height: 35px; margin: 0 auto; border: 1px solid #eee;"></div>
                            <div style="margin-top: 2px; color: #ccc; font-size: 6px;">DIGITAL VERIFIED</div>
                        </td>
                        <td class="sig-line">
                            Authorized By
                            <span class="ar-block">معتمد من قبل</span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div style="margin-top: 15px; padding-top: 5px; color: #94a3b8; border-top: 1px solid #f1f5f9; font-size: 7px; text-align: center;">
            This voucher confirms payment to the owner under the referenced unit contract.
            <span class="ar-block" style="color: #94a3b8; text-align: center;">
                تؤكد هذه القسيمة الدفع للمالك بموجب عقد الوحدة المشار إليه.
            </span>
        </div>
    </div>
</body>
</html>
