<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Verification Code — Pashupati HR Solution Pvt. Ltd.</title>
</head>
<body style="margin: 0; padding: 28px 16px; background-color: #f1f5f9; font-family: 'Segoe UI', Arial, sans-serif; color: #0f172a;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width: 560px; margin: 0 auto; background-color: #ffffff; border-radius: 18px; overflow: hidden; border: 1px solid #cbd5e1; box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);">
        <!-- Branded Header -->
        <tr>
            <td style="background: linear-gradient(135deg, #064e2c 0%, #0b5f16 55%, #0d47a1 100%); padding: 28px 32px; text-align: center; color: #ffffff;">
                @if(isset($message) && file_exists(public_path('images/phr-logo-transparent.png')))
                    <img src="{{ $message->embed(public_path('images/phr-logo-transparent.png')) }}"
                         alt="Pashupati HR Solution Pvt. Ltd."
                         style="height: 54px; width: auto; display: inline-block; margin-bottom: 10px; background: rgba(255,255,255,0.95); padding: 6px 12px; border-radius: 10px;">
                @else
                    <img src="{{ asset('images/phr-logo-transparent.png') }}"
                         alt="Pashupati HR Solution Pvt. Ltd."
                         style="height: 54px; width: auto; display: inline-block; margin-bottom: 10px; background: rgba(255,255,255,0.95); padding: 6px 12px; border-radius: 10px;">
                @endif
                <h1 style="margin: 6px 0 4px; font-size: 20px; font-weight: 800; letter-spacing: 0.3px;">Pashupati HR Solution Pvt. Ltd.</h1>
                <p style="margin: 0; font-size: 11px; color: #d1fae5; letter-spacing: 0.4px;">
                    Gov. Lic. No: 1400/074/075 &bull; Reg. No: 175331/074/075 &bull; Kathmandu, Nepal
                </p>
            </td>
        </tr>

        <!-- Body -->
        <tr>
            <td style="padding: 30px 32px;">
                <p style="margin: 0 0 8px; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: #0b5f16;">
                    Portal Sign-In Security Verification
                </p>
                <p style="margin: 0 0 16px; font-size: 15px; line-height: 1.6; color: #1e293b;">
                    Namaste <strong>{{ $user->name }}</strong>
                    <span style="display: inline-block; margin-left: 6px; padding: 2px 8px; font-size: 11px; font-weight: 700; border-radius: 999px; background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0;">
                        {{ $user->displayRole() }}
                    </span>,
                </p>
                <p style="margin: 0 0 22px; font-size: 14px; line-height: 1.65; color: #475569;">
                    Please enter the 6-digit verification code below to confirm your sign-in to the Pashupati HR Operations Portal:
                </p>

                <!-- Highlighted Code Box -->
                <div style="margin: 0 0 24px; padding: 20px; background: linear-gradient(180deg, #ecfdf5 0%, #f0fdf4 100%); border: 2px dashed #0b5f16; border-radius: 14px; text-align: center;">
                    <span style="display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.2px; color: #065f46; margin-bottom: 6px;">
                        One-Time Verification Code
                    </span>
                    <span style="font-family: 'Courier New', monospace; font-size: 34px; font-weight: 900; letter-spacing: 8px; color: #064e2c;">
                        {{ $code }}
                    </span>
                </div>

                <!-- Security Notice -->
                <div style="padding: 14px 16px; background-color: #fff7ed; border-left: 4px solid #ff7a2f; border-radius: 8px; font-size: 12px; line-height: 1.6; color: #7c2d12;">
                    <strong>Security Notice:</strong> This code expires in <strong>10 minutes</strong>. Never share your verification code with anyone. If you did not attempt to sign in, change your password immediately and contact the Portal Owner.
                </div>
            </td>
        </tr>

        <!-- Branded Footer -->
        <tr>
            <td style="background-color: #091d0d; padding: 18px 32px; text-align: center; color: #cbd5e1; font-size: 11px; line-height: 1.6;">
                <p style="margin: 0 0 4px; font-weight: 700; color: #ffffff;">Pashupati HR Solution Pvt. Ltd.</p>
                <p style="margin: 0 0 6px;">Head Office: Battisputali-9 (Bijay Chowk), Gaushala, Kathmandu &bull; +977-01-5923100</p>
                <p style="margin: 0; color: #94a3b8;">
                    &copy; {{ date('Y') }} Pashupati HR Solution Pvt. Ltd. &bull; Developed By
                    <a href="https://ayushneupane13.com.np/" style="color: #34d399; font-weight: 700; text-decoration: none;">Ayush Neupane</a> CAO.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
