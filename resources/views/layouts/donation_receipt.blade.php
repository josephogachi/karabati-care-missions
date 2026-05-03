<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Donation Receipt - Karabati Care Missions</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f3f4f6; margin: 0; padding: 20px;">
    
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        
        <!-- Header -->
        <div style="background-color: #0284c7; padding: 30px; text-align: center; border-bottom: 4px solid #ea580c;">
            <h1 style="color: #ffffff; margin: 0; font-size: 24px; letter-spacing: 1px;">KARABATI CARE MISSIONS</h1>
        </div>

        <!-- Body -->
        <div style="padding: 40px 30px;">
            <h2 style="color: #1e293b; margin-top: 0;">Dear {{ $donation->customer_name }},</h2>
            
            <p style="color: #475569; font-size: 16px; line-height: 1.6;">
                Thank you so much for your generous gift. Your support directly changes the lives of vulnerable children, providing them with the shelter, education, and love they deserve.
            </p>

            <!-- Receipt Box -->
            <div style="background-color: #f8fafc; border-left: 4px solid #10b981; padding: 20px; margin: 30px 0; border-radius: 0 4px 4px 0;">
                <h3 style="margin-top: 0; color: #0f172a; font-size: 14px; text-transform: uppercase; letter-spacing: 1px;">Donation Summary</h3>
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 8px 0; color: #64748b; font-weight: bold;">Amount:</td>
                        <td style="padding: 8px 0; color: #0f172a; font-weight: bold; text-align: right;">${{ number_format($donation->amount, 2) }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; color: #64748b; border-top: 1px solid #e2e8f0;">Date:</td>
                        <td style="padding: 8px 0; color: #0f172a; text-align: right; border-top: 1px solid #e2e8f0;">{{ $donation->created_at->format('F j, Y') }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; color: #64748b; border-top: 1px solid #e2e8f0;">Transaction ID:</td>
                        <td style="padding: 8px 0; color: #0f172a; text-align: right; border-top: 1px solid #e2e8f0;">{{ $donation->transaction_reference ?? 'N/A' }}</td>
                    </tr>
                    
                    <!-- Automatically shows if it is a recurring donation -->
                    @if($donation->is_recurring)
                    <tr>
                        <td style="padding: 8px 0; color: #64748b; border-top: 1px solid #e2e8f0;">Type:</td>
                        <td style="padding: 8px 0; color: #10b981; font-weight: bold; text-align: right; border-top: 1px solid #e2e8f0;">Recurring Gift</td>
                    </tr>
                    @endif
                </table>
            </div>

            <p style="color: #475569; font-size: 16px; line-height: 1.6;">
                Because of you, hope is being restored. We will keep you updated on the incredible impact your contribution is making.
            </p>

            <!-- Call to Action Button -->
            <div style="text-align: center; margin: 35px 0;">
                <a href="{{ url('/') }}" style="background-color: #0284c7; color: #ffffff; text-decoration: none; padding: 14px 28px; border-radius: 4px; font-weight: bold; display: inline-block; text-transform: uppercase; font-size: 14px; letter-spacing: 1px;">Visit Our Website</a>
            </div>

            <p style="color: #475569; font-size: 16px; line-height: 1.6; margin-bottom: 0;">
                With deep gratitude,<br>
                <strong>The Karabati Team</strong>
            </p>
        </div>

        <!-- Footer -->
        <div style="background-color: #f1f5f9; padding: 24px; text-align: center; border-top: 1px solid #e2e8f0;">
            <p style="color: #64748b; font-size: 12px; margin: 0; line-height: 1.5;">
                <strong>Karabati Care Missions</strong><br>
                A registered non-profit organization.<br>
                Please keep this email for your tax records.
            </p>
        </div>
    </div>

</body>
</html>