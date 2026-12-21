<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title></title>
</head>
<body style="margin:0; padding:0; background-color:#f4f4f4; font-family:Arial, sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f4f4; padding: 20px;">
    <tr>
      <td align="center">
        <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden;">
          <tr>
            <td align="center" style="padding: 0;">
              <img src="https://www.hsconsultants.net/images/logo/header.png" alt="HS Consultants (Pvt) Ltd." width="600" style="display:block; margin: 0 auto;" />
            </td>
          </tr>
          <tr>
            <td style="padding: 20px;">
              <p><strong>Dear {{ $assignment->employee_name }},</strong></p>
              <p>The following company asset has been issued to you. Please read and keep the attached Company Asset Policy document, which sets out your responsibilities as the custodian of this asset.</p>

              <table width="100%" cellpadding="6" cellspacing="0" style="border-collapse: collapse; margin: 16px 0;">
                <tr>
                  <td style="border:1px solid #e0e0e0; background:#f8f8f8;"><strong>Asset Code</strong></td>
                  <td style="border:1px solid #e0e0e0;">{{ $asset->asset_code }}</td>
                </tr>
                <tr>
                  <td style="border:1px solid #e0e0e0; background:#f8f8f8;"><strong>Type</strong></td>
                  <td style="border:1px solid #e0e0e0;">{{ ucfirst($asset->asset_type) }}</td>
                </tr>
                <tr>
                  <td style="border:1px solid #e0e0e0; background:#f8f8f8;"><strong>Brand</strong></td>
                  <td style="border:1px solid #e0e0e0;">{{ $asset->brand }}</td>
                </tr>
                <tr>
                  <td style="border:1px solid #e0e0e0; background:#f8f8f8;"><strong>Model</strong></td>
                  <td style="border:1px solid #e0e0e0;">{{ $asset->model }}</td>
                </tr>
                <tr>
                  <td style="border:1px solid #e0e0e0; background:#f8f8f8;"><strong>Serial Number</strong></td>
                  <td style="border:1px solid #e0e0e0;">{{ $asset->serial_number }}</td>
                </tr>
                <tr>
                  <td style="border:1px solid #e0e0e0; background:#f8f8f8;"><strong>Assigned Date</strong></td>
                  <td style="border:1px solid #e0e0e0;">{{ optional($assignment->assigned_date)->format('d-M-Y') }}</td>
                </tr>
              </table>

              <p>Please find the Company Asset Policy attached to this email.</p>

              <p>
                Thanks,<br>
                Best Regards,<br>
                {{ config('app.name') }}
              </p>
            </td>
          </tr>
          <tr>
            <td align="center" style="padding: 20px;">
              <div class="footer">
                <div style="color: #575757; font-size:11px">
                  &copy; {{ now()->year }} HS Consultants (Pvt.) Ltd, All rights reserved.
                </div>
              </div>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
