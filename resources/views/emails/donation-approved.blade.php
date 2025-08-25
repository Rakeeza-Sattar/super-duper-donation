<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Donation Approved - HARF</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #10b981; color: white; padding: 20px; text-align: center; }
        .content { background: #f9fafb; padding: 30px; }
        .donation-details { background: #fff; border-left: 4px solid #10b981; padding: 20px; margin: 20px 0; }
        .amount { font-size: 24px; font-weight: bold; color: #10b981; }
        .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✅ Donation Approved</h1>
        </div>
        
        <div class="content">
            <p>Dear {{ $donation->donor_name }},</p>
            
            <p>We are pleased to inform you that your {{ $donation->type }} donation has been successfully received and approved.</p>
            
            <div class="donation-details">
                <h3>Donation Details:</h3>
                <p><strong>Donation ID:</strong> {{ $donation->donation_id }}</p>
                <p><strong>Amount:</strong> <span class="amount">${{ number_format($donation->amount, 2) }}</span></p>
                <p><strong>Type:</strong> {{ ucfirst(str_replace('_', ' ', $donation->type)) }}</p>
                <p><strong>Payment Method:</strong> {{ ucfirst(str_replace('_', ' ', $donation->payment_method)) }}</p>
                <p><strong>Date:</strong> {{ $donation->created_at->format('F d, Y') }}</p>
                @if($donation->is_anonymous)
                    <p><strong>Anonymous:</strong> Yes</p>
                @endif
            </div>
            
            <p>Thank you for your generous contribution to HARF. Your donation will help us continue our mission to make a positive impact.</p>
            
            @if($donation->type === 'monthly')
                <p><strong>Next Payment:</strong> We'll send you a reminder before your next monthly donation is due.</p>
            @endif
            
            <p>If you have any questions, please don't hesitate to contact us.</p>
            
            <p>With gratitude,<br>The HARF Team</p>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} HARF. All rights reserved.</p>
        </div>
    </div>
</body>
</html>