@extends('layouts.petugas')

@section('content')

<style>
    /* =========================================================
       HALAMAN
    ========================================================= */

    .gate-entry-page {
        width: 100%;
        color: #e5e7eb;
    }

    /* =========================================================
       HEADER
    ========================================================= */

    .entry-header {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #17202b 0%, #1f2937 55%, #27364a 100%);
        border: 1px solid #374151;
        border-radius: 18px;
        padding: 30px 32px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        box-shadow: 0 10px 28px rgba(15, 23, 42, .12);
    }

    .entry-header::after {
        content: "";
        position: absolute;
        width: 260px;
        height: 260px;
        right: -100px;
        top: -170px;
        border: 1px solid rgba(255,255,255,.07);
        border-radius: 50%;
        pointer-events: none;
    }

    .entry-header-left {
        position: relative;
        z-index: 1;
        min-width: 0;
    }

    .entry-title-row {
        display: flex;
        align-items: center;
        gap: 13px;
        flex-wrap: wrap;
    }

    .entry-header-left h1 {
        margin: 0;
        font-size: 30px;
        line-height: 1.2;
        font-weight: 800;
        color: #ffffff;
        letter-spacing: -.7px;
    }

    .entry-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 13px;
        border-radius: 8px;
        background: rgba(234, 88, 12, .15);
        border: 1px solid rgba(251, 146, 60, .35);
        color: #fdba74;
        font-size: 11px;
        font-weight: 800;
    }

    .entry-header-left p {
        margin: 10px 0 0;
        color: #9ca3af;
        font-size: 13px;
        line-height: 1.6;
    }

    .officer-info {
        position: relative;
        z-index: 1;
        flex-shrink: 0;
        text-align: right;
        font-size: 12px;
        color: #9ca3af;
        line-height: 1.7;
    }

    .officer-info strong {
        color: #f9fafb;
        font-weight: 800;
    }

    .officer-status {
        margin-top: 5px;
        color: #4ade80;
        font-size: 11px;
        font-weight: 700;
    }

    .officer-status i {
        font-size: 7px;
        vertical-align: middle;
        margin-right: 4px;
    }

    /* =========================================================
       ALERT
    ========================================================= */

    .entry-alert {
        padding: 13px 16px;
        margin-bottom: 20px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 600;
    }

    .entry-alert-danger {
        color: #fca5a5;
        background: #3b2025;
        border: 1px solid #7f3038;
    }

    .entry-alert-success {
        color: #86efac;
        background: #17352c;
        border: 1px solid #28634b;
    }

    /* =========================================================
       LAYOUT
    ========================================================= */

    .entry-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.4fr) minmax(330px, .9fr);
        gap: 22px;
        align-items: start;
    }

    .entry-card {
        background: #1f2937;
        border: 1px solid #374151;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 5px 18px rgba(15, 23, 42, .10);
    }

    /* =========================================================
       FORM
    ========================================================= */

    .entry-form {
        padding: 30px;
    }

    .form-section {
        margin-bottom: 23px;
    }

    .form-label-custom {
        display: block;
        margin-bottom: 9px;
        color: #e5e7eb;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .required {
        color: #fb923c;
    }

    .form-control-custom {
        width: 100%;
        height: 46px;
        padding: 0 14px;
        border: 1px solid #4b5563;
        border-radius: 9px;
        outline: none;
        background: #111827;
        color: #f9fafb;
        font-size: 13px;
        transition: all .2s ease;
        box-sizing: border-box;
    }

    .form-control-custom::placeholder {
        color: #6b7280;
    }

    .form-control-custom:focus {
        border-color: #f97316;
        background: #17202b;
        color: #ffffff;
        box-shadow: 0 0 0 3px rgba(249, 115, 22, .13);
    }

    /* =========================================================
       NOMOR PLAT
    ========================================================= */

    .plate-input {
        height: 62px;
        border: 2px solid #ea580c;
        background: #17202b;
        font-size: 21px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        color: #ffffff;
    }

    .plate-input:focus {
        border-color: #fb923c;
        background: #111827;
        color: #ffffff;
        box-shadow: 0 0 0 4px rgba(234, 88, 12, .14);
    }

    .plate-help {
        margin-top: 7px;
        color: #9ca3af;
        font-size: 10px;
        line-height: 1.5;
    }

    /* =========================================================
       JENIS KENDARAAN
    ========================================================= */

    .vehicle-types {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 9px;
    }

    .vehicle-type-option {
        position: relative;
    }

    .vehicle-type-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .vehicle-type-option label {
        min-height: 43px;
        padding: 0 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        border: 1px solid #4b5563;
        border-radius: 8px;
        background: #111827;
        color: #cbd5e1;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: all .2s ease;
    }

    .vehicle-type-option label:hover {
        border-color: #f97316;
        background: rgba(234, 88, 12, .10);
        color: #fdba74;
    }

    .vehicle-type-option input:checked + label {
        border-color: #ea580c;
        background: #ea580c;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(234, 88, 12, .20);
    }

    .vehicle-type-option input:focus-visible + label {
        outline: 2px solid #fdba74;
        outline-offset: 3px;
    }

    /* =========================================================
       TWO COLUMN
    ========================================================= */

    .form-two-column {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 17px;
    }

    .readonly-field {
        background: #273449;
        border-color: #374151;
        color: #9ca3af;
        cursor: not-allowed;
    }

    .readonly-field:focus {
        background: #273449;
        border-color: #374151;
        color: #9ca3af;
        box-shadow: none;
    }

    textarea.form-control-custom {
        height: 82px;
        padding-top: 12px;
        padding-bottom: 12px;
        resize: vertical;
        line-height: 1.5;
    }

    /* =========================================================
       BUTTON
    ========================================================= */

    .save-button {
        width: 100%;
        min-height: 51px;
        margin-top: 3px;
        border: 1px solid #ea580c;
        border-radius: 10px;
        background: #ea580c;
        color: #ffffff;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 6px 15px rgba(234, 88, 12, .20);
        transition: all .2s ease;
    }

    .save-button:hover {
        background: #c2410c;
        border-color: #c2410c;
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(194, 65, 12, .25);
    }

    .save-button:disabled {
        background: #4b5563;
        border-color: #4b5563;
        color: #9ca3af;
        box-shadow: none;
        cursor: not-allowed;
        transform: none;
    }

    .save-note {
        margin-top: 10px;
        text-align: center;
        color: #9ca3af;
        font-size: 10px;
        line-height: 1.6;
    }

    .save-note strong {
        color: #4ade80;
    }

    /* =========================================================
       SIDEBAR - ALUR
    ========================================================= */

    .flow-card {
        padding: 24px;
        background: linear-gradient(145deg, #273449 0%, #1f2937 100%);
    }

    .flow-title {
        margin: 0 0 7px;
        color: #f9fafb;
        font-size: 16px;
        font-weight: 800;
    }

    .flow-subtitle {
        margin: 0 0 17px;
        color: #9ca3af;
        font-size: 10px;
        line-height: 1.6;
    }

    .flow-list {
        margin: 0;
        padding-left: 21px;
    }

    .flow-list li {
        margin-bottom: 12px;
        padding-left: 3px;
        color: #cbd5e1;
        font-size: 11px;
        line-height: 1.6;
    }

    .flow-list li:last-child {
        margin-bottom: 0;
    }

    .flow-list li::marker {
        color: #fb923c;
        font-weight: 800;
    }

    .flow-list strong {
        color: #fdba74;
    }

    /* =========================================================
       RECENT
    ========================================================= */

    .recent-card {
        margin-top: 20px;
    }

    .recent-header {
        padding: 19px 21px 15px;
        border-bottom: 1px solid #374151;
        background: #273449;
    }

    .recent-title {
        margin: 0;
        color: #f9fafb;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .recent-subtitle {
        margin: 5px 0 0;
        color: #9ca3af;
        font-size: 10px;
    }

    .recent-list {
        padding: 0 21px;
    }

    .recent-item {
        min-height: 64px;
        display: grid;
        grid-template-columns: 1fr auto;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid #374151;
    }

    .recent-item:last-child {
        border-bottom: 0;
    }

    .recent-plate {
        color: #f9fafb;
        font-family: monospace;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: .5px;
    }

    .recent-detail {
        margin-top: 4px;
        color: #9ca3af;
        font-size: 10px;
    }

    .recent-right {
        text-align: right;
    }

    .recent-time {
        color: #e5e7eb;
        font-family: monospace;
        font-size: 12px;
        font-weight: 800;
    }

    .recent-status {
        display: inline-flex;
        margin-top: 4px;
        padding: 4px 8px;
        border: 1px solid #28634b;
        border-radius: 5px;
        background: #17352c;
        color: #86efac;
        font-size: 9px;
        font-weight: 800;
    }

    .empty-recent {
        padding: 30px 10px;
        text-align: center;
        color: #9ca3af;
        font-size: 10px;
    }

    .empty-recent i {
        display: block;
        margin-bottom: 8px;
        font-size: 23px;
        color: #6b7280;
    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 1100px) {
        .entry-layout {
            grid-template-columns: 1fr;
        }

        .entry-header-left h1 {
            font-size: 27px;
        }
    }

    @media (max-width: 760px) {
        .entry-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 23px;
        }

        .officer-info {
            width: 100%;
            text-align: left;
        }

        .entry-header-left h1 {
            font-size: 24px;
        }

        .vehicle-types {
            grid-template-columns: repeat(3, 1fr);
        }

        .form-two-column {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .entry-form {
            padding: 23px;
        }
    }

    @media (max-width: 480px) {
        .entry-header {
            padding: 19px;
            border-radius: 14px;
        }

        .entry-header-left h1 {
            font-size: 21px;
        }

        .entry-header-left p {
            font-size: 11px;
        }

        .entry-title-row {
            align-items: flex-start;
            flex-direction: column;
            gap: 9px;
        }

        .entry-form {
            padding: 18px;
        }

        .entry-card {
            border-radius: 12px;
        }

        .vehicle-types {
            grid-template-columns: repeat(2, 1fr);
        }

        .plate-input {
            height: 57px;
            font-size: 18px;
        }

        .flow-card {
            padding: 18px;
        }

        .recent-header {
            padding-left: 16px;
            padding-right: 16px;
        }

        .recent-list {
            padding-left: 16px;
            padding-right: 16px;
        }
    }
</style>

<div class="gate-entry-page">

    {{-- =====================================================
         HEADER
    ====================================================== --}}

    <div class="entry-header">

        <div class="entry-header-left">

            <div class="entry-title-row">

                <h1>
                    Catat Kendaraan Masuk
                </h1>

                <span class="entry-badge">
                    <i class="bi bi-geo-alt-fill"></i>
                    Pos Gate Utama
                </span>

            </div>

            <p>
                Input kendaraan yang tiba di palang pintu Gate Utama
                untuk masuk ke Area Wisata.
            </p>

        </div>

        <div class="officer-info">

            <div>
                Petugas Bertugas:
                <strong>{{ auth()->user()->name }}</strong>
            </div>

            <div class="officer-status">
                <i class="bi bi-circle-fill"></i>
                Jalur Masuk Gate Utama Normal
            </div>

        </div>

    </div>

    {{-- =====================================================
         ALERT
    ====================================================== --}}

    @if ($errors->any())

        <div class="entry-alert entry-alert-danger">

            <i class="bi bi-exclamation-circle me-1"></i>

            {{ $errors->first() }}

        </div>

    @endif

    @if (session('success'))

        <div class="entry-alert entry-alert-success">

            <i class="bi bi-check-circle me-1"></i>

            {{ session('success') }}

        </div>

    @endif

    {{-- =====================================================
         MAIN CONTENT
    ====================================================== --}}

    <div class="entry-layout">

        {{-- =================================================
             FORM KENDARAAN MASUK
        ================================================== --}}

        <div class="entry-card">

            <form
                action="{{ route('gate-logs.store') }}"
                method="POST"
                class="entry-form"
                id="gateEntryForm"
            >

                @csrf

                {{-- NOMOR PLAT --}}

                <div class="form-section">

                    <label
                        for="plate_number"
                        class="form-label-custom"
                    >
                        Nomor Plat Kendaraan
                        <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="plate_number"
                        id="plate_number"
                        class="form-control-custom plate-input"
                        value="{{ old('plate_number') }}"
                        placeholder="CONTOH: S 1234 AB"
                        autocomplete="off"
                        required
                        autofocus
                    >

                    <div class="plate-help">
                        Ketik nomor plat kendaraan secara manual.
                    </div>

                </div>

                {{-- JENIS KENDARAAN --}}

                <div class="form-section">

                    <label class="form-label-custom">
                        Jenis Kendaraan
                        <span class="required">*</span>
                    </label>

                    <div class="vehicle-types">

                        @php
                            $types = [
                                'Mobil',
                                'Motor',
                                'Bus',
                                'Minibus',
                                'Truk',
                                'Lainnya',
                            ];
                        @endphp

                        @foreach ($types as $type)

                            @php
                                $typeId = 'type_' . \Illuminate\Support\Str::slug($type);
                            @endphp

                            <div class="vehicle-type-option">

                                <input
                                    type="radio"
                                    name="vehicle_type"
                                    id="{{ $typeId }}"
                                    value="{{ $type }}"
                                    {{ old('vehicle_type') === $type ? 'checked' : '' }}
                                    required
                                >

                                <label for="{{ $typeId }}">
                                    {{ $type }}
                                </label>

                            </div>

                        @endforeach

                    </div>

                    <div class="plate-help">
                        Pilih jenis kendaraan sesuai kendaraan yang masuk.
                    </div>

                </div>

                {{-- PENGEMUDI + TUJUAN --}}

                <div class="form-two-column">

                    <div class="form-section">

                        <label
                            for="driver_name"
                            class="form-label-custom"
                        >
                            Nama Pengemudi
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="driver_name"
                            id="driver_name"
                            class="form-control-custom"
                            value="{{ old('driver_name') }}"
                            placeholder="Masukkan nama pengemudi"
                            required
                        >

                    </div>

                    <div class="form-section">

                        <label
                            for="purpose"
                            class="form-label-custom"
                        >
                            Tujuan di Area
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="purpose"
                            id="purpose"
                            class="form-control-custom"
                            value="{{ old('purpose', 'Area Wisata') }}"
                            placeholder="Contoh: Area Wisata"
                            required
                        >

                    </div>

                </div>

                {{-- WAKTU + PETUGAS --}}

                <div class="form-two-column">

                    <div class="form-section">

                        <label
                            for="gate_in_display"
                            class="form-label-custom"
                        >
                            Waktu Masuk
                        </label>

                        <input
                            type="text"
                            id="gate_in_display"
                            class="form-control-custom readonly-field"
                            value="{{ now()->format('d/m/Y H:i') }}"
                            readonly
                        >

                        <div class="plate-help">
                            Waktu masuk dicatat otomatis saat data disimpan.
                        </div>

                    </div>

                    <div class="form-section">

                        <label
                            for="officer_display"
                            class="form-label-custom"
                        >
                            Petugas Gate
                        </label>

                        <input
                            type="text"
                            id="officer_display"
                            class="form-control-custom readonly-field"
                            value="{{ auth()->user()->name }}"
                            readonly
                        >

                    </div>

                </div>

                {{-- CATATAN --}}

                <div class="form-section">

                    <label
                        for="notes"
                        class="form-label-custom"
                    >
                        Catatan (Opsional)
                    </label>

                    <textarea
                        name="notes"
                        id="notes"
                        class="form-control-custom"
                        placeholder="Misal: Kunjungan keluarga, rombongan pariwisata, kirim bahan resto..."
                    >{{ old('notes') }}</textarea>

                </div>

                {{-- BUTTON --}}

                <button
                    type="submit"
                    class="save-button"
                    id="saveButton"
                >

                    <i class="bi bi-box-arrow-in-right me-1"></i>

                    Simpan Kendaraan Masuk

                </button>

                <div class="save-note">

                    Setelah disimpan, status kendaraan otomatis menjadi

                    <strong>Di Dalam</strong>

                    Area Wisata.

                </div>

            </form>

        </div>

        {{-- =================================================
             SIDEBAR KANAN
        ================================================== --}}

        <div>

            {{-- ALUR MASUK --}}

            <div class="entry-card flow-card">

                <h3 class="flow-title">
                    Alur Masuk Gate Utama
                </h3>

                <p class="flow-subtitle">
                    Proses pencatatan kendaraan masuk ke area wisata.
                </p>

                <ol class="flow-list">

                    <li>
                        Kendaraan berhenti di depan gardu Gate Utama.
                    </li>

                    <li>
                        Petugas memeriksa fisik dan plat nomor kendaraan.
                    </li>

                    <li>
                        Petugas mengisi data kendaraan pada formulir.
                    </li>

                    <li>
                        Petugas memilih jenis kendaraan dan mengisi nama pengemudi.
                    </li>

                    <li>
                        Sistem mencatat waktu masuk dan status menjadi
                        <strong>Di Dalam</strong>.
                    </li>

                    <li>
                        Kendaraan diperbolehkan masuk ke Area Wisata.
                    </li>

                </ol>

            </div>

            {{-- 5 KENDARAAN TERAKHIR --}}

            <div class="entry-card recent-card">

                <div class="recent-header">

                    <h3 class="recent-title">
                        5 Kendaraan Terakhir Masuk
                    </h3>

                    <p class="recent-subtitle">
                        Riwayat kendaraan yang baru dicatat masuk.
                    </p>

                </div>

                <div class="recent-list">

                    @forelse (($recentGateLogs ?? collect())->take(5) as $log)

                        <div class="recent-item">

                            <div>

                                <div class="recent-plate">
                                    {{ $log->plate_number ?? '-' }}
                                </div>

                                <div class="recent-detail">

                                    {{ $log->vehicle_type ?? 'Kendaraan' }}

                                    @if ($log->driver_name)
                                        · {{ $log->driver_name }}
                                    @endif

                                </div>

                            </div>

                            <div class="recent-right">

                                <div class="recent-time">

                                    {{ $log->gate_in
                                        ? $log->gate_in->format('H:i')
                                        : '--:--'
                                    }}

                                </div>

                                <div class="recent-status">
                                    {{ $log->status }}
                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="empty-recent">

                            <i class="bi bi-car-front"></i>

                            Belum ada kendaraan masuk.

                        </div>

                    @endforelse

                </div>

            </div>

        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const plateInput =
        document.getElementById('plate_number');

    const saveButton =
        document.getElementById('saveButton');

    const gateEntryForm =
        document.getElementById('gateEntryForm');

    /*
    |--------------------------------------------------------------------------
    | CEK FORM
    |--------------------------------------------------------------------------
    */

    if (
        !plateInput ||
        !saveButton ||
        !gateEntryForm
    ) {
        return;
    }

    /*
    |--------------------------------------------------------------------------
    | NOMOR PLAT OTOMATIS HURUF BESAR
    |--------------------------------------------------------------------------
    */

    plateInput.addEventListener(
        'input',
        function () {

            this.value = this.value
                .toUpperCase()
                .replace(/\s+/g, ' ');

        }
    );

    /*
    |--------------------------------------------------------------------------
    | SUBMIT FORM
    |--------------------------------------------------------------------------
    */

    gateEntryForm.addEventListener(
        'submit',
        function (event) {

            const plate =
                plateInput.value.trim();

            const vehicleType =
                document.querySelector(
                    'input[name="vehicle_type"]:checked'
                );

            const driverName =
                document.getElementById('driver_name').value.trim();

            /*
            | Nomor plat wajib diisi
            */

            if (!plate) {

                event.preventDefault();

                alert(
                    'Silakan masukkan nomor plat kendaraan.'
                );

                plateInput.focus();

                return;

            }

            /*
            | Jenis kendaraan wajib dipilih
            */

            if (!vehicleType) {

                event.preventDefault();

                alert(
                    'Silakan pilih jenis kendaraan.'
                );

                return;

            }

            /*
            | Nama pengemudi wajib diisi
            */

            if (!driverName) {

                event.preventDefault();

                alert(
                    'Silakan masukkan nama pengemudi.'
                );

                document
                    .getElementById('driver_name')
                    .focus();

                return;

            }

            /*
            | Cegah klik dua kali
            */

            saveButton.disabled = true;

            saveButton.innerHTML =
                '<i class="bi bi-arrow-repeat me-1"></i>' +
                ' Menyimpan...';

        }
    );

});
</script>

@endsection