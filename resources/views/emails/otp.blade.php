<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $purpose }} OTP - HARF</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #4f46e5; color: white; padding: 20px; text-align: center; }
        .content { background: #f9fafb; padding: 30px; }
        .otp-code { background: #fff; border: 2px dashed #4f46e5; padding: 20px; text-align: center; margin: 20px 0; }
        .otp-number { font-size: 32px; font-weight: bold; color: #4f46e5; letter-spacing: 5px; }
        .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>HARF Donation System</h1>
        </div>
        
        <div class="content">
            <h2>{{ $purpose }} OTP</h2>
            <p>Hello,</p>
            <p>You have requested a {{ $purpose }} OTP. Please use the following code:</p>
            
            <div class="otp-code">
                <div class="otp-number">{{ $otp }}</div>
            </div>
            
            <p><strong>Important:</strong> This OTP is valid for 10 minutes only.</p>
            <p>If you didn't request this OTP, please ignore this email.</p>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} HARF. All rights reserved.</p>
        </div>
    </div>
</body>
</html>