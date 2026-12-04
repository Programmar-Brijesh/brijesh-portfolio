<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', $websiteName ?? 'Programmer Brijesh')</title>
    <style type="text/css">
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { -ms-interpolation-mode: bicubic; border: 0; outline: none; text-decoration: none; }
        body { margin: 0; padding: 0; width: 100% !important; background-color: #07080a; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }
        @media only screen and (max-width: 600px) {
            .mobile-container { width: 100% !important; max-width: 100% !important; }
            .mobile-padding { padding-left: 20px !important; padding-right: 20px !important; }
            .mobile-stack { display: block !important; width: 100% !important; }
        }
    </style>
</head>
<body style="margin: 0; padding: 0; background-color: #07080a; color: #1e293b;">
    <!-- Preheader text for email preview -->
    <div style="display: none; font-size: 1px; color: #07080a; line-height: 1px; max-height: 0px; max-width: 0px; opacity: 0; overflow: hidden;">
        @yield('preheader', '')
    </div>

    <!-- Outer Table Wrapper -->
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #07080a;">
        <tr>
            <td align="center" style="padding: 40px 15px;">
                <!-- Main Container (600px) -->
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="600" class="mobile-container" style="max-width: 600px; width: 100%; background-color: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid rgba(255, 255, 255, 0.12); box-shadow: 0 20px 40px rgba(0,0,0,0.7);">
                    
                    <!-- Header -->
                    <tr>
                        <td align="center" style="background-color: #0a0d14; background: linear-gradient(180deg, #07080a 0%, #0d121d 100%); padding: 32px 36px; border-bottom: 2px solid #00d2ff;">
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="left" style="vertical-align: middle;">
                                        <table role="presentation" border="0" cellpadding="0" cellspacing="0">
                                            <tr>
                                                @if(!empty($websiteLogoUrl))
                                                    <td style="padding-right: 14px; vertical-align: middle;">
                                                        <img src="{{ $websiteLogoUrl }}" alt="{{ $websiteName }}" width="38" height="38" style="display: block; border-radius: 6px; max-width: 38px; max-height: 38px; object-fit: contain;" />
                                                    </td>
                                                @else
                                                    <td style="padding-right: 14px; vertical-align: middle;">
                                                        <div style="background: linear-gradient(135deg, #00d2ff 0%, #0047ff 100%); color: #ffffff; font-weight: 800; font-family: monospace; font-size: 15px; width: 34px; height: 34px; line-height: 34px; text-align: center; border-radius: 6px;">
                                                            PB
                                                        </div>
                                                    </td>
                                                @endif
                                                <td style="vertical-align: middle;">
                                                    <span style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: 16px; font-weight: 700; color: #ffffff; letter-spacing: 0.05em; text-transform: uppercase;">
                                                        {{ $brandText ?? $websiteName }}
                                                    </span>
                                                    <span style="color: #00d2ff; font-weight: 800;">.</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td align="right" style="vertical-align: middle;">
                                        <span style="display: inline-block; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: #00d2ff; background-color: rgba(0, 210, 255, 0.12); padding: 5px 12px; border-radius: 9999px; border: 1px solid rgba(0, 210, 255, 0.3);">
                                            @yield('badge', 'Notification')
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td class="mobile-padding" style="padding: 36px; background-color: #ffffff; color: #1e293b; font-size: 15px; line-height: 1.65;">
                            @yield('content')
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" style="background-color: #0a0d14; padding: 28px 36px; border-top: 1px solid #1e293b; color: #94a3b8; font-size: 12px; line-height: 1.6;">
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center" style="padding-bottom: 12px;">
                                        <a href="{{ $websiteUrl }}" target="_blank" style="color: #00d2ff; text-decoration: none; font-weight: 600; font-size: 13px;">
                                            {{ $websiteName }} &bull; {{ preg_replace('#^https?://#', '', rtrim($websiteUrl, '/')) }}
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" style="color: #64748b; font-size: 12px;">
                                        &copy; {{ date('Y') }} {{ $ownerName ?? 'Brijesh Verma' }} ({{ $websiteName }}). All rights reserved.
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" style="color: #475569; font-size: 11px; padding-top: 8px;">
                                        Automated message generated by the portfolio communication engine.
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>

