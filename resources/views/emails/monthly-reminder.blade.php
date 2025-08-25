<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Monthly Donation Reminder - HARF</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #f59e0b; color: white; padding: 20px; text-align: center; }
        .content { background: #f9fafb; padding: 30px; }
        .pledge-details { background: #fff; border-left: 4px solid #f59e0b; padding: 20px; margin: 20px 0; }
        .amount { font-size: 24px; font-weight: bold; color: #f59e0b; }
        .cta-button { display: inline-block; background: #4f46e5; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
        .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔔 Monthly Donation Reminder</h1>
        </div>
        
        <div class="content">
            <p>Dear {{ $user->name }},</p>
            
            <p>This is a friendly reminder that your monthly donation to HARF is due soon.</p>
            
            <div class="pledge-details">
                <h3>Your Monthly Pledge:</h3>
                <p><strong>Amount:</strong> <span class="amount">${{ number_format($pledge->monthly_amount, 2) }}</span></p>
                <p><strong>Due Date:</strong> {{ $pledge->next_due_date->format('F d, Y') }}</p>
                <p><strong>Status:</strong> {{ ucfirst($pledge->status) }}</p>
            </div>
            
            <p>Your continued support helps us make a meaningful difference. Thank you for being a valued monthly donor!</p>
            
            <p>To make your donation, please visit our donation portal:</p>
            <a href="{{ config('app.url') }}/donate" class="cta-button">Make Donation</a>
            
            <p>If you need to update your pledge amount or have any questions, please contact us.</p>
            
            <p>With appreciation,<br>The HARF Team</p>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} HARF. All rights reserved.</p>
            <p>You're receiving this because you have an active monthly donation pledge.</p>
        </div>
    </div>
</body>
</html>