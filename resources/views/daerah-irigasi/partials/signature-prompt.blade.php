<style>
    .signature-print-control button,
    .signature-dialog-actions button {
        min-height: 44px;
        padding: 8px 14px;
        border: 1px solid #1b3f8b;
        border-radius: 8px;
        background: #1b3f8b;
        color: #fff;
        font: inherit;
        font-weight: 600;
        cursor: pointer;
    }
    .signature-dialog-actions #close-signature-dialog {
        background: #fff;
        color: #1b3f8b;
    }
    .signature-dialog {
        width: min(92vw, 480px);
        border: 1px solid #dce4f0;
        border-radius: 12px;
        padding: 20px;
        color: #13223d;
    }
    .signature-dialog::backdrop { background: rgb(16 38 92 / 45%); }
    .signature-fields { display: grid; gap: 12px; margin-bottom: 16px; }
    .signature-fields input {
        width: 100%;
        min-height: 44px;
        box-sizing: border-box;
        padding: 8px 10px;
        border: 1px solid #c2cfe2;
        border-radius: 8px;
    }
    .signature-dialog-actions { display: flex; justify-content: flex-end; flex-wrap: wrap; gap: 8px; }
    @media print {
        @page { margin: 12mm; }
        table { page-break-inside: auto; }
        tr, img { page-break-inside: avoid; }
        img { max-width: 100%; }
    }
</style>
<div class="signature-print-control no-print">
    <button id="open-signature-dialog" type="button">Cetak / Simpan PDF</button>
</div>

<dialog id="signature-dialog" class="signature-dialog no-print" aria-labelledby="signature-dialog-title">
    <form id="signature-form">
        <h2 id="signature-dialog-title">Data Penanda Tangan</h2>
        <div class="signature-fields">
            <div>
                <label for="signature-name">Nama Penanda Tangan</label>
                <input id="signature-name" type="text" maxlength="150" autocomplete="name">
            </div>
            <div>
                <label for="signature-nip">NIP (18 digit)</label>
                <input id="signature-nip" type="text" inputmode="numeric" pattern="[0-9]{18}" maxlength="18">
            </div>
        </div>
        <div class="signature-dialog-actions">
            <button id="print-report" type="button">Cetak / Simpan PDF</button>
            <button id="close-signature-dialog" type="button">Batal</button>
        </div>
    </form>
</dialog>

<script>
    const signatureDialog = document.getElementById('signature-dialog');
    const signatureForm = document.getElementById('signature-form');
    const nameInput = document.getElementById('signature-name');
    const nipInput = document.getElementById('signature-nip');

    document.getElementById('open-signature-dialog').addEventListener('click', function () {
        signatureDialog.showModal();
    });

    document.getElementById('close-signature-dialog').addEventListener('click', function () {
        signatureDialog.close();
    });

    document.getElementById('print-report').addEventListener('click', function () {
        nipInput.setCustomValidity(
            nipInput.value === '' || /^[0-9]{18}$/.test(nipInput.value)
                ? ''
                : 'NIP harus terdiri dari 18 digit angka.'
        );

        if (!signatureForm.reportValidity()) {
            return;
        }

        const nameOutput = document.getElementById('signature-name-output');
        const nipOutput = document.getElementById('signature-nip-output');
        const trimmedName = nameInput.value.trim();

        nameOutput.textContent = trimmedName ? '(' + trimmedName + ')' : '';
        nipOutput.textContent = nipInput.value ? 'NIP. ' + nipInput.value : '';
        signatureDialog.close();
        window.print();
    });
</script>
