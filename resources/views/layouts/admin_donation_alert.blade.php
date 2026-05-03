<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Donation Alert</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f1f5f9; margin: 0; padding: 20px;">
    
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; padding: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        
        <h2 style="color: #10b981; margin-top: 0; font-size: 22px;">🎉 Good News! A New Donation Just Came In!</h2>
        <p style="color: #475569; font-size: 16px; line-height: 1.6;">
            Here are the details of the latest contribution to Karabati Care Missions:
        </p>

        <!-- Data Table -->
        <table style="width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 15px;">
            <tr>
                <td style="padding: 12px 10px; border-bottom: 1px solid #e2e8f0; font-weight: bold; color: #64748b; width: 35%;">Donor Name:</td>
                <td style="padding: 12px 10px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">{{ $donation->customer_name }}</td>
            </tr>
            <tr>
                <td style="padding: 12px 10px; border-bottom: 1px solid #e2e8f0; font-weight: bold; color: #64748b;">Donor Email:</td>
                <td style="padding: 12px 10px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">
                    <a href="mailto:{{ $donation->email }}" style="color: #0284c7; text-decoration: none;">{{ $donation->email }}</a>
                </td>
            </tr>
            <tr>
                <td style="padding: 12px 10px; border-bottom: 1px solid #e2e8f0; font-weight: bold; color: #64748b;">Amount:</td>
                <td style="padding: 12px 10px; border-bottom: 1px solid #e2e8f0; color: #10b981; font-weight: 900; font-size: 18px;">
                    ${{ number_format($donation->amount, 2) }}
                </td>
            </tr>
            <tr>
                <td style="padding: 12px 10px; border-bottom: 1px solid #e2e8f0; font-weight: bold; color: #64748b;">Type:</td>
                <td style="padding: 12px 10px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">
                    {{ $donation->is_recurring ? 'Recurring Gift' : 'One-Time Donation' }}
                </td>
            </tr>
            <tr>
                <td style="padding: 12px 10px; border-bottom: 1px solid #e2e8f0; font-weight: bold; color: #64748b;">Date:</td>
                <td style="padding: 12px 10px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">
                    {{ $donation->created_at->format('F j, Y \a\t g:i A') }}
                </td>
            </tr>
        </table>
        
        <!-- Action Button -->
        <div style="text-align: center; margin-top: 35px;">
            <a href="{{ url('/admin/donations') }}" style="background-color: #0f172a; color: #ffffff; text-decoration: none; padding: 12px 24px; border-radius: 4px; font-weight: bold; display: inline-block; text-transform: uppercase; font-size: 13px; letter-spacing: 1px;">View in Dashboard</a>
        </div>

    </div>

</body>
</html>