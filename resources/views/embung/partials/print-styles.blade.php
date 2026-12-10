<style>
    @page {
        size: A4 {{ $printOrientation }};
        margin: 12mm;
    }

    body {
        margin: 20px;
        color: #1f2937;
        font-family: Arial, sans-serif;
        font-size: 10px;
    }

    .print-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 2px solid #0d6efd;
    }

    .print-logo {
        width: auto;
        height: 56px;
        flex: 0 0 auto;
        object-fit: contain;
    }

    .print-title {
        flex: 1;
        text-align: center;
    }

    .print-title h1,
    .print-title h2,
    .print-title p {
        margin: 0;
    }

    .print-title h1 {
        font-size: 14px;
        font-weight: bold;
    }

    .print-title h2 {
        margin-top: 3px;
        font-size: 12px;
    }

    .print-title p {
        margin-top: 3px;
        font-size: 10px;
    }

    .print-date {
        flex: 0 0 auto;
        font-size: 9px;
        font-weight: bold;
        text-align: right;
    }

    .record-title {
        margin: 18px 0 12px;
        font-size: 15px;
        text-align: center;
        text-transform: uppercase;
        overflow-wrap: anywhere;
    }

    .section-title {
        margin: 16px 0 5px;
        padding: 5px 7px;
        border-left: 3px solid #0d6efd;
        background: #eaf1f8;
        color: #12345a;
        font-size: 12px;
        page-break-after: avoid;
        break-after: avoid;
    }

    .report-table {
        width: 100%;
        margin: 0 0 8px;
        border-collapse: collapse;
    }

    .report-table,
    .report-table th,
    .report-table td {
        border: 1px solid #64748b;
    }

    .report-table th,
    .report-table td {
        padding: 5px 7px;
        text-align: left;
        vertical-align: top;
        overflow-wrap: anywhere;
    }

    .report-table thead {
        display: table-header-group;
    }

    .report-table thead th {
        background: #f2f2f2;
        font-weight: bold;
    }

    .detail-table tbody th {
        width: 34%;
        background: #f2f2f2;
    }

    .list-table {
        table-layout: fixed;
        font-size: 8px;
    }

    .list-table th,
    .list-table td {
        padding: 4px 3px;
        overflow-wrap: anywhere;
    }

    .list-table th {
        text-align: center;
        vertical-align: middle;
    }

    .list-table .number,
    .list-table .numeric,
    .list-table .center {
        text-align: center;
    }

    .report-table tr,
    .signature-wrap {
        page-break-inside: avoid;
        break-inside: avoid;
    }

    .empty-state {
        padding: 14px;
        text-align: center;
        color: #64748b;
    }

    .signature-wrap {
        display: flex;
        justify-content: flex-end;
        margin: 34px 0 12px;
    }

    .signature-box {
        width: 285px;
        max-width: 100%;
        text-align: left;
    }

    .signature-role,
    .signature-name,
    .signature-nip {
        text-align: center;
    }

    .signature-role,
    .signature-name {
        font-weight: bold;
    }

    .signature-space {
        height: 90px;
    }

    .signature-name,
    .signature-nip {
        overflow-wrap: anywhere;
        line-height: 1.4;
    }

    .signature-print-control {
        margin: 12px 0;
        text-align: right;
    }

    .signature-print-control button,
    .signature-dialog-actions button {
        padding: 7px 12px;
        cursor: pointer;
    }

    .signature-dialog {
        width: min(90vw, 480px);
        padding: 20px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
    }

    .signature-dialog::backdrop {
        background: rgb(0 0 0 / 35%);
    }

    .signature-fields {
        display: grid;
        gap: 12px;
        margin-bottom: 16px;
    }

    .signature-fields label {
        display: block;
        margin-bottom: 4px;
        font-weight: bold;
    }

    .signature-fields input {
        box-sizing: border-box;
        width: 100%;
        padding: 6px 8px;
    }

    .signature-dialog-actions {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }

    .no-print {
        margin: 12px 0;
        text-align: right;
    }

    .no-print button {
        padding: 7px 12px;
        cursor: pointer;
    }

    @media print {
        body {
            margin: 0;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        .no-print {
            display: none !important;
        }
    }
</style>
