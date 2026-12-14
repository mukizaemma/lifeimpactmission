<!DOCTYPE html>
<html lang="en">
<body style="margin:0;padding:24px;background:#faf6f1;font-family:Arial,Helvetica,sans-serif;color:#1a1410">
    <table role="presentation" width="100%" style="max-width:600px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden">
        <tr><td style="background:#b87030;color:#fff;padding:18px 24px;font-size:18px;font-weight:bold">New message from the website</td></tr>
        <tr><td style="padding:24px">
            <p style="margin:0 0 6px;color:#6b5e52;font-size:13px">From</p>
            <p style="margin:0 0 16px;font-size:16px"><strong>{{ $senderName }}</strong> &lt;<a href="mailto:{{ $senderEmail }}" style="color:#b87030">{{ $senderEmail }}</a>&gt;</p>
            <p style="margin:0 0 6px;color:#6b5e52;font-size:13px">Message</p>
            <div style="padding:16px;background:#faf6f1;border-left:3px solid #b87030;white-space:pre-line;line-height:1.6">{{ $body }}</div>
            <p style="margin:20px 0 0;color:#6b5e52;font-size:13px">Reply to this email to answer {{ $senderName }} directly.</p>
        </td></tr>
    </table>
</body>
</html>
