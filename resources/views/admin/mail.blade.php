<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Payment Receipt</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 20px;
        }

        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border-top: 5px solid #003366;
        }

        .header {
            text-align: center;
            border-bottom: 1px solid #eaeaea;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .header h2 {
            color: #003366;
            margin: 0;
            font-size: 24px;
        }

        .header p {
            color: #888;
            font-size: 14px;
            margin-top: 5px;
        }

        .content {
            color: #444444;
            line-height: 1.6;
            font-size: 15px;
        }

        .receipt-table {
            width: 100%;
            border-collapse: collapse;
            margin: 25px 0;
        }

        .receipt-table th,
        .receipt-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eaeaea;
            text-align: left;
        }

        .receipt-table th {
            background-color: #f8f9fa;
            color: #555555;
            width: 40%;
            font-weight: 600;
        }

        .receipt-table td {
            color: #222222;
        }

        .amount {
            font-size: 18px;
            font-weight: bold;
            color: #28a745;
        }

        .footer {
            text-align: center;
            margin-top: 35px;
            padding-top: 20px;
            border-top: 1px solid #eaeaea;
            color: #999999;
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div class="email-container">
        <div class="header">
            <h2>Payment Successful</h2>
            <p>Thank you for your business</p>
        </div>

        <div class="content">
            <p>Dear <strong>{{ $paymentData['tenant_name'] }}</strong>,</p>
            <p>We are pleased to inform you that your recent payment has been successfully received and credited to your account. Below is the summary of your transaction:</p>

            <table class="receipt-table">
                <tr>
                    <th>Booking Number</th>
                    <td>#{{ $paymentData['booking_number'] }}</td>
                </tr>
                <tr>
                    <th>Date & Time</th>
                    <td>{{ $paymentData['date'] }}</td>
                </tr>
                <tr>
                    <th>Payment Method</th>
                    <td>{{ $paymentData['method'] }}</td>
                </tr>
                <tr>
                    <th>Amount Paid</th>
                    <td class="amount">{{ $paymentData['amount'] }}</td>
                </tr>
            </table>

            <p>If you have any questions or notice any discrepancies regarding this transaction, please feel free to reach out to our management office.</p>
            <br>
            <p>Best regards,<br><strong>Vista Hotel</strong></p>
        </div>

        <div class="footer">
            <p>This is an automated message, please do not reply directly to this email.</p>
            <p>&copy; {{ date('Y') }} Hotel Management System. All rights reserved.</p>
        </div>
    </div>
</body>

</html>