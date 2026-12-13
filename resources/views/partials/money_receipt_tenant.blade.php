<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Receipt - {{ is_array($booking) ? $booking['booking_number'] : $booking->booking_number }}</title>
    <style>
        @page { margin: 10px; size: A5 landscape; }
        body {
            font-family: 'DejaVu Sans', 'Helvetica', sans-serif;
            font-size: 10px;
            color: #2c3e50;
            margin: 0;
            padding: 15px;
            position: relative;
        }

        .ar {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            direction: rtl;
            display: inline;
            font-size: 8.5px;
            color: #555;
        }

        .ar-block {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            direction: rtl;
            display: block;
            font-size: 8px;
            color: #666;
            margin-top: 1px;
        }

        /* Premium Outer Border */
        .outer-border {
            border: 3px double #003366;
            padding: 15px;
            height: 92%;
            position: relative;
            z-index: 2;
        }

        /* Watermark Logo */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 80px;
            color: rgba(0, 51, 102, 0.04);
            z-index: 1;
            font-weight: bold;
            text-transform: uppercase;
            width: 100%;
            text-align: center;
            pointer-events: none;
        }

        /* PAID Stamp */
        .paid-stamp {
            position: absolute;
            top: 40%;
            left: 15%;
            border: 4px double #e11d48;
            color: #e11d48;
            font-size: 30px;
            font-weight: bold;
            padding: 5px 20px;
            transform: rotate(-15deg);
            opacity: 0.2;
            z-index: 10;
            border-radius: 10px;
            text-transform: uppercase;
        }

        .text-navy { color: #003366; }
        .text-gold { color: #b8860b; }

        .header-table {
            width: 100%;
            border-bottom: 2px solid #003366;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .voucher-title {
            background: #003366;
            color: white;
            padding: 8px 25px;
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .voucher-title-ar {
            display: block;
            font-size: 11px;
            font-weight: bold;
            direction: rtl;
            margin-top: 3px;
            letter-spacing: 1px;
        }

        /* Panels */
        .main-content { display: table; width: 100%; }
        .left-col { display: table-cell; width: 35%; border-right: 1px dotted #003366; padding-right: 15px; vertical-align: top; }
        .right-col { display: table-cell; width: 65%; padding-left: 15px; vertical-align: top; }

        /* Financial Box */
        .financial-box { border: 2px solid #003366; background: #f8fafc; padding: 10px; text-align: center; margin-top: 10px; }
        .total-amount { font-size: 18px; font-weight: bold; color: #003366; margin: 5px 0; }

        /* Data Tables */
        table.trx-table { width: 100%; border-collapse: collapse; margin-top: 5px; font-size: 8px; }
        table.trx-table th { background: #003366; color: white; border: 1px solid #003366; padding: 4px; }
        table.trx-table td { border: 1px solid #cbd5e1; padding: 4px; text-align: center; }

        /* Signatures */
        .sig-container { margin-top: 30px; width: 100%; }
        .sig-line { width: 40%; border-top: 1px solid #003366; text-align: center; padding-top: 5px; font-size: 8.5px; }
    </style>
</head>
<body>
    @php
        $b_val = function($key) use ($booking) {
            return is_array($booking) ? ($booking[$key] ?? null) : ($booking->$key ?? null);
        };
        $total_paid = 0;
        foreach($payments as $p) { $total_paid += (is_array($p) ? $p['amount'] : $p->amount); }
        $due = $b_val('booking_fare') - $b_val('paid_amount');
    @endphp

    <div class="watermark">{{ pdfHotelName() }}</div>

    <div class="outer-border">
        @if($due <= 0)
            <div class="paid-stamp">Payment Received / <span class="ar" style="font-size:20px;">تم الاستلام</span></div>
        @endif

        {{-- ── HEADER ── --}}
        <table class="header-table">
            <tr>
                <td style="width: 30%;">
                    <img src="{{ pdfLogoPath() }}" alt="Vista Hotel LLC Logo" style="max-height: 40px; max-width: 120px;"><br>
                    <div style="font-size: 18px; font-weight: bold; letter-spacing: 2px;" class="text-navy uppercase">{{ pdfHotelName() }}</div>
                    <div style="font-size: 8px; color: #666;">PREMIUM HOSPITALITY SERVICES</div>
                    <div class="ar-block" style="font-size:8px;">خدمات الضيافة المتميزة</div>
                </td>
                <td style="width: 30%;text-align: center">
                    <span class="voucher-title uppercase">
                        Receipt Voucher
                      
                    </span>
                </td>
                <td style="width: 30%; text-align: right;">
                    <div class="bold text-navy" style="font-size: 11px;"># {{ $b_val('booking_number') }}</div>
                    <div style="font-size: 9px;">
                        Date / <span class="ar">التاريخ</span>: {{ date('d M, Y') }}
                    </div>
                </td>
            </tr>
        </table>

        {{-- ── BODY ── --}}
        <div class="main-content">

            {{-- LEFT COLUMN --}}
            <div class="left-col">

                <div class="bold text-navy uppercase" style="font-size: 8.5px;">
                    Summary of Charges / <span class="ar" style="font-size:8px;">ملخص الرسوم</span>
                </div>

                <table style="width: 100%; font-size: 9px; line-height: 1.8; margin-top: 5px;">
                    <tr>
                        <td>
                            Total Room Rent
                            <span class="ar-block">إجمالي إيجار الغرفة</span>
                        </td>
                        <td style="text-align: right;">{{ number_format($b_val('booking_fare'), 2) }}</td>
                    </tr>
                    <tr>
                        <td>
                            Security Deposit
                            <span class="ar-block">وديعة التأمين</span>
                        </td>
                        <td style="text-align: right;">{{ number_format($b_val('security_deposit'), 2) }}</td>
                    </tr>
                    <tr class="bold text-gold">
                        <td>
                            Total Payable
                            <span class="ar-block" style="color:#b8860b;">إجمالي المستحق</span>
                        </td>
                        <td style="text-align: right;">{{ number_format($b_val('booking_fare')  + $b_val('security_deposit'), 2) }}</td>
                    </tr>
                    <tr class="bold text-gold">
                        <td>
                            Paid Amount
                            <span class="ar-block" style="color:#b8860b;">المبلغ المدفوع</span>
                        </td>
                        <td style="text-align: right;">{{ number_format($b_val('paid_amount'), 2) }}</td>
                    </tr>
                </table>

                <div class="financial-box">
                    <div style="font-size: 8px; color: #64748b;">
                        AMOUNT COLLECTED / <span class="ar">المبلغ المحصل</span>
                    </div>
                    <div class="total-amount">{{ showAmount($payments[0]->amount) }}</div>
                </div>

                <div style="margin-top: 15px; color: #e11d48; font-weight: bold; font-size: 10px;">
                    DUE BALANCE / <span class="ar" style="color:#e11d48;">الرصيد المستحق</span>: {{ number_format($due, 2) }}
                </div>
            </div>

            {{-- RIGHT COLUMN --}}
            <div class="right-col">

                <div style="margin-bottom: 12px;">
                    <span style="color: #64748b; font-size: 8px;" class="uppercase bold">
                        Received From / <span class="ar">تم الاستلام من</span>:
                    </span><br>
                    <span style="font-size: 12px; font-weight: bold; border-bottom: 1px solid #ccc; display: block; width: 100%;">
                        {{ optional($booking->tenant)->tenant_name ?? 'Walk-In Guest' }}
                    </span>
                </div>

                <div style="margin-bottom: 15px; font-size: 9px;">
                    <span style="color: #64748b; font-size: 8px;" class="uppercase bold">
                        Unit Information / <span class="ar">معلومات الوحدة</span>:
                    </span><br>
                    <span class="bold">{{ $booking->activeBookedRooms->first()?->room?->building?->name }}</span> |
                    Unit / <span class="ar">وحدة</span>: <span class="bold">{{ optional(optional($booking->activeBookedRooms)->first()->room)->flat_name }}</span>
                </div>

                <div class="bold text-navy uppercase" style="font-size: 8.5px;">
                    Transaction History / <span class="ar" style="font-size:8px;">سجل المعاملات</span>
                </div>

                <table class="trx-table">
                    <thead>
                        <tr>
                            <th>
                                Method
                                <span class="ar-block" style="color:#ccc;">طريقة الدفع</span>
                            </th>
                            <th>
                                Ref No. / Cheque
                                <span class="ar-block" style="color:#ccc;">رقم المرجع / الشيك</span>
                            </th>
                            <th>
                                Amount
                                <span class="ar-block" style="color:#ccc;">المبلغ</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payments as $pay)
                        <tr>
                            <td>{{ is_array($pay) ? $pay['payment_method'] : $pay->payment_method }}</td>
                            <td>{{ (is_array($pay) ? ($pay['cheque_number'] ?? $pay['transaction_id']) : ($pay->cheque_number ?? $pay->transaction_id)) ?: '-' }}</td>
                            <td class="bold">{{ number_format(is_array($pay) ? $pay['amount'] : $pay->amount, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Signatures --}}
                <table style="width: 100%; margin-top: 30px;">
                    <tr>
                        <td class="sig-line">
                            Guest Signature
                            <span class="ar-block">توقيع الضيف</span>
                        </td>
                        <td style="width: 20%; text-align: center;">
                            <div style="width: 35px; height: 35px; border: 1px solid #eee; margin: 0 auto;"></div>
                            <div style="font-size: 6px; color: #ccc; margin-top: 2px;">DIGITAL VERIFIED</div>
                        </td>
                        <td class="sig-line">
                            Authorized By
                            <span class="ar-block">معتمد من قبل</span>
                        </td>
                    </tr>
                </table>

            </div>
        </div>

        {{-- ── FOOTER ── --}}
        <div style="margin-top: 15px; font-size: 7px; color: #94a3b8; text-align: center; border-top: 1px solid #f1f5f9; padding-top: 5px;">
            This document is a confirmation of payment and is issued subject to the terms and conditions of the lease agreement.
            <span class="ar-block" style="color:#94a3b8; text-align:center;">هذه الوثيقة تأكيد للدفع وتصدر وفقاً لشروط وأحكام عقد الإيجار.</span>
        </div>

    </div>
</body>
</html>
