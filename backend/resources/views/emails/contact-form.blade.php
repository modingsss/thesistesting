<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #dc2626, #b91c1c); color: white; padding: 24px; border-radius: 12px 12px 0 0; }
        .header h1 { margin: 0; font-size: 20px; }
        .content { background: #f9fafb; padding: 24px; border: 1px solid #e5e7eb; border-top: none; border-radius: 0 0 12px 12px; }
        .field { margin-bottom: 16px; }
        .field-label { font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; color: #6b7280; margin-bottom: 4px; }
        .field-value { font-size: 15px; color: #111827; }
        .message-box { background: white; border: 1px solid #e5e7eb; border-radius: 8px; padding: 16px; margin-top: 8px; white-space: pre-wrap; }
        .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #9ca3af; }
    </style>
</head>
<body>
    <div class="header">
        <h1>New Contact Form Submission</h1>
        <p style="margin: 4px 0 0; opacity: 0.9; font-size: 14px;">CombatPro Platform</p>
    </div>
    <div class="content">
        <div class="field">
            <div class="field-label">Name</div>
            <div class="field-value">{{ $data['name'] }}</div>
        </div>
        <div class="field">
            <div class="field-label">Email</div>
            <div class="field-value"><a href="mailto:{{ $data['email'] }}">{{ $data['email'] }}</a></div>
        </div>
        @if(!empty($data['phone']))
        <div class="field">
            <div class="field-label">Contact Number</div>
            <div class="field-value">{{ $data['phone'] }}</div>
        </div>
        @endif
        <div class="field">
            <div class="field-label">User Type</div>
            <div class="field-value">{{ str_replace('_', ' ', ucfirst($data['user_type'])) }}</div>
        </div>
        <div class="field">
            <div class="field-label">Subject</div>
            <div class="field-value">{{ str_replace('_', ' ', ucfirst($data['subject'])) }}</div>
        </div>
        <div class="field">
            <div class="field-label">Message</div>
            <div class="message-box">{{ $data['message'] }}</div>
        </div>
    </div>
    <div class="footer">
        This message was sent from the CombatPro contact form.
    </div>
</body>
</html>
