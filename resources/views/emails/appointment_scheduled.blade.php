<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Appointment Update</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f5f6fa; margin:0; padding:20px; color:#1f2e4e;">
    <div style="max-width:560px; margin:0 auto; background:#ffffff; border-radius:14px; overflow:hidden; box-shadow:0 6px 20px rgba(31,46,78,0.08);">
        <div style="background:linear-gradient(135deg,#7a1f23 0%,#d41d22 100%); color:#fff; padding:22px 26px;">
            <h2 style="margin:0; font-size:22px;">Al Burhan Healthcare</h2>
            <p style="margin:6px 0 0; opacity:0.9;">Your appointment has been updated</p>
        </div>

        <div style="padding:24px 26px;">
            <p>Dear {{ $appointment->first_name }} {{ $appointment->last_name }},</p>

            <p>This is a confirmation regarding your appointment request with us. Please review the latest details below:</p>

            <table cellpadding="8" cellspacing="0" style="width:100%; border-collapse:collapse; margin-top:10px; font-size:14px;">
                <tr style="background:#f9fafc;">
                    <td style="width:40%; color:#6b7280;">Patient Name</td>
                    <td>{{ $appointment->first_name }} {{ $appointment->last_name }}</td>
                </tr>
                <tr>
                    <td style="color:#6b7280;">Phone</td>
                    <td>{{ $appointment->phone_no }}</td>
                </tr>
                <tr style="background:#f9fafc;">
                    <td style="color:#6b7280;">Email</td>
                    <td>{{ $appointment->email }}</td>
                </tr>
                <tr>
                    <td style="color:#6b7280;">Doctor</td>
                    <td><strong>{{ $doctorName ?? $appointment->requested_doctor ?? 'To be assigned' }}</strong></td>
                </tr>
                <tr style="background:#f9fafc;">
                    <td style="color:#6b7280;">Scheduled At</td>
                    <td><strong>{{ $scheduledAt ?? $appointment->requested_slot ?? 'To be confirmed' }}</strong></td>
                </tr>
                <tr>
                    <td style="color:#6b7280;">Status</td>
                    <td style="text-transform:capitalize;">{{ $appointment->status }}</td>
                </tr>
                @if(!empty($appointment->admin_notes))
                <tr style="background:#f9fafc;">
                    <td style="color:#6b7280;">Notes</td>
                    <td>{{ $appointment->admin_notes }}</td>
                </tr>
                @endif
            </table>

            <p style="margin-top:18px;">If you need to reschedule, please call our helpline at <strong>+92 314 1110800</strong>.</p>

            <p style="margin-top:24px; color:#6b7280; font-size:13px;">
                Regards,<br>Al Burhan Healthcare Team
            </p>
        </div>
    </div>
</body>
</html>
