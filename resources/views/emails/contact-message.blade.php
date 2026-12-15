<div style="font-family: Arial, Helvetica, sans-serif; color: #161310; max-width: 600px; margin: 0 auto;">
    <h2 style="margin-bottom: 4px;">New contact message — Pili Pili Chicken</h2>
    <p style="color: #666; margin-top: 0;">Someone sent a message through the website contact form. Replying to this email goes straight to them.</p>

    <table style="border-collapse: collapse; width: 100%; margin-top: 16px;">
        <tr>
            <td style="padding: 8px 12px; background: #fff6e9; font-weight: bold; width: 90px; border: 1px solid #ead9bd;">Name</td>
            <td style="padding: 8px 12px; border: 1px solid #ead9bd;">{{ $contactMessage->name }}</td>
        </tr>
        <tr>
            <td style="padding: 8px 12px; background: #fff6e9; font-weight: bold; border: 1px solid #ead9bd;">Email</td>
            <td style="padding: 8px 12px; border: 1px solid #ead9bd;">
                <a href="mailto:{{ $contactMessage->email }}">{{ $contactMessage->email }}</a>
            </td>
        </tr>
        <tr>
            <td style="padding: 8px 12px; background: #fff6e9; font-weight: bold; border: 1px solid #ead9bd;">Subject</td>
            <td style="padding: 8px 12px; border: 1px solid #ead9bd;">{{ $contactMessage->subject ?: '—' }}</td>
        </tr>
        @if($contactMessage->location)
        <tr>
            <td style="padding: 8px 12px; background: #fff6e9; font-weight: bold; border: 1px solid #ead9bd;">Restaurant</td>
            <td style="padding: 8px 12px; border: 1px solid #ead9bd;">{{ $contactMessage->location }}</td>
        </tr>
        @endif
        <tr>
            <td style="padding: 8px 12px; background: #fff6e9; font-weight: bold; border: 1px solid #ead9bd; vertical-align: top;">Message</td>
            <td style="padding: 8px 12px; border: 1px solid #ead9bd;">{!! nl2br(e($contactMessage->message)) !!}</td>
        </tr>
    </table>

    <p style="color: #999; font-size: 12px; margin-top: 16px;">This message is also saved in Admin → Messages on the website.</p>
</div>
