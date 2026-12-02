<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Laporan') — UKSkatelizer</title>
    <style>
        @page {
            margin: 18mm 14mm;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10.5px;
            color: #1e293b;
            line-height: 1.4;
        }
        .header {
            border-bottom: 2px solid #0f766e;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .brand {
            font-size: 17px;
            font-weight: bold;
            color: #0f766e;
            margin: 0;
        }
        .subtitle {
            font-size: 10px;
            color: #64748b;
            margin: 2px 0 0 0;
        }
        .report-title {
            font-size: 14px;
            font-weight: bold;
            color: #0f172a;
            margin: 8px 0 4px 0;
        }
        .meta {
            width: 100%;
            margin-bottom: 12px;
            font-size: 9.5px;
            color: #475569;
        }
        .meta td {
            padding: 2px 0;
            border: none;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        table.data-table th {
            background-color: #0f766e;
            color: #ffffff;
            font-weight: bold;
            text-align: left;
            padding: 7px 8px;
            border: 1px solid #0f766e;
            font-size: 9.5px;
        }
        table.data-table td {
            padding: 6px 8px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
            font-size: 9.5px;
        }
        table.data-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 8.5px;
            font-weight: bold;
        }
        .badge-ok {
            background-color: #dcfce7;
            color: #166534;
        }
        .badge-warn {
            background-color: #fef3c7;
            color: #92400e;
        }
        .badge-danger {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .footer {
            margin-top: 22px;
            width: 100%;
            font-size: 9.5px;
            color: #475569;
        }
        .signature-box {
            text-align: right;
            padding-top: 10px;
        }
        .signature-space {
            height: 45px;
        }
    </style>
</head>
<body>
    <div class="header">
        <p class="brand">UKSkatelizer</p>
        <p class="subtitle">Sistem Informasi Unit Kesehatan Sekolah &bull; Laporan Resmi</p>
        <p class="report-title">@yield('report-title')</p>
    </div>

    <table class="meta">
        <tr>
            <td><strong>Dicetak pada:</strong> {{ ($generatedAt ?? now())->translatedFormat('d F Y, H:i') }} WIB</td>
            <td class="text-right"><strong>Total Data:</strong> @yield('total-count', 0) baris</td>
        </tr>
        @hasSection('filter-summary')
            <tr>
                <td colspan="2"><strong>Filter Aktif:</strong> @yield('filter-summary')</td>
            </tr>
        @endif
    </table>

    @yield('content')

    <table class="footer">
        <tr>
            <td style="border: none; vertical-align: bottom;">
                Dokumen dihasilkan otomatis oleh sistem UKSkatelizer.
            </td>
            <td class="signature-box" style="border: none;">
                Petugas Unit Kesehatan Sekolah
                <div class="signature-space"></div>
                <strong>( ________________________ )</strong>
            </td>
        </tr>
    </table>
</body>
</html>
