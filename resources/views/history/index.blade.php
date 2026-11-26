@extends('layouts.app')

@section('title', 'Riwayat Kendaraan')

@section('content')

@php
    $showAllHistory = request()->boolean('all');

    // Data riwayat menggunakan Eloquent Collection.
    $historyTotal = $histories->count();
    $insideTotal = $histories->where('status', 'Di Dalam')->count();
    $exitedTotal = $histories->where('status', 'Sudah Keluar')->count();
@endphp

<style>
    .history-page {
        --orange: var(--primary, #ea580c);
        --orange-hover: var(--primary-hover, #c2410c);
        --card-bg: var(--card, #ffffff);
        --page-border: var(--border, #e5e7eb);
        --text-main: var(--text, #111827);
        --text-secondary: var(--text-secondary, #6b7280);
        --text-muted: var(--text-muted, #9ca3af);
        --input-bg: var(--input-bg, #ffffff);
        color: var(--text-main);
        font-family: 'Inter', sans-serif;
        width: 100%;
        max-width: 1500px;
        margin: 0 auto;
        font-size: 13px;
    }

    .history-page *,
    .history-page *::before,
    .history-page *::after {
        box-sizing: border-box;
    }

    .history-page [hidden] {
        display: none !important;
    }

    .history-header,
    .history-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }

    .history-header {
        align-items: flex-start;
        margin-bottom: 22px;
    }

    .history-header h1 {
        margin: 0 0 8px;
        color: var(--text-main);
        font-size: 25px;
        font-weight: 800;
        letter-spacing: -.5px;
    }

    .history-header p,
    .history-card-header p {
        margin: 0;
        color: var(--text-secondary);
        font-size: 11px;
        line-height: 1.7;
    }

    .history-header-actions,
    .history-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .history-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 37px;
        padding: 9px 13px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: .2s ease;
    }

    .history-btn:disabled {
        cursor: not-allowed;
        opacity: .65;
    }

    .history-btn-orange {
        color: #fff;
        background: var(--orange);
        border-color: var(--orange);
    }

    .history-btn-orange:hover {
        color: #fff;
        background: var(--orange-hover);
        border-color: var(--orange-hover);
    }

    .history-btn-blue {
        color: #fff;
        background: #2563eb;
        border-color: #2563eb;
    }

    .history-btn-green {
        color: #fff;
        background: #16a34a;
        border-color: #16a34a;
    }

    .history-btn-green:hover {
        color: #fff;
        background: #15803d;
    }

    .history-btn-red {
        color: #fff !important;
        background: #dc2626 !important;
        border-color: #dc2626 !important;
    }

    .history-btn-red:hover {
        background: #b91c1c !important;
        border-color: #b91c1c !important;
    }

    .history-btn-light {
        color: var(--text-secondary);
        background: var(--card-bg);
        border-color: var(--page-border);
    }

    .history-btn-light:hover {
        color: var(--text-main);
        background: rgba(148, 163, 184, .12);
        border-color: var(--text-muted);
    }

    /* SUMMARY CARDS */
    .history-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 22px;
    }

    .history-summary-card {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
        min-height: 112px;
        padding: 19px;
        background: var(--card-bg);
        border: 1px solid var(--page-border);
        border-radius: 13px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, .035);
        transition: .2s ease;
    }

    .history-summary-card:hover {
        transform: translateY(-2px);
    }

    .history-summary-icon {
        display: grid;
        place-items: center;
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        color: var(--summary-color);
        background: var(--summary-bg);
        border-radius: 10px;
        font-size: 18px;
    }

    .history-summary-info small {
        display: block;
        margin-bottom: 6px;
        color: var(--text-secondary);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .02em;
    }

    .history-summary-info strong {
        color: var(--text-main);
        font-size: 28px;
        line-height: 1.1;
        font-weight: 800;
    }

    /* MAIN CARD */
    .history-card {
        min-width: 0;
        overflow: hidden;
        background: var(--card-bg);
        border: 1px solid var(--page-border);
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, .035);
    }

    .history-card-header {
        padding: 19px 22px;
        border-bottom: 1px solid var(--page-border);
    }

    .history-card-header h2 {
        margin: 0 0 6px;
        color: var(--text-main);
        font-size: 15px;
        font-weight: 800;
    }

    /* FILTER */
    .history-filters {
        display: grid;
        grid-template-columns: minmax(220px, 1.6fr) minmax(140px, .8fr) minmax(140px, .8fr) auto;
        gap: 10px;
        padding: 16px 22px;
        border-bottom: 1px solid var(--page-border);
    }

    .history-filter-control {
        position: relative;
        min-width: 0;
    }

    .history-filter-control > i {
        position: absolute;
        top: 50%;
        left: 12px;
        color: var(--text-muted);
        font-size: 13px;
        pointer-events: none;
        transform: translateY(-50%);
    }

    .history-filter-control input,
    .history-filter-control select,
    .history-form-control {
        width: 100%;
        min-height: 39px;
        padding: 9px 12px;
        color: var(--text-main);
        background: var(--input-bg);
        border: 1px solid var(--page-border);
        border-radius: 8px;
        outline: none;
        font-family: inherit;
        font-size: 11px;
        color-scheme: light;
    }

    .history-filter-control input[type="text"] {
        padding-left: 35px;
    }

    .history-filter-control input:focus,
    .history-filter-control select:focus,
    .history-form-control:focus {
        border-color: var(--orange);
        box-shadow: 0 0 0 3px rgba(234, 88, 12, .1);
    }

    .history-reset-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 39px;
        padding: 0 13px;
        color: var(--text-secondary);
        background: var(--card-bg);
        border: 1px solid var(--page-border);
        border-radius: 8px;
        font-family: inherit;
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
    }

    .history-reset-btn:hover {
        color: var(--orange);
        border-color: var(--orange);
    }

    /* EDIT PANEL */
    .history-edit-panel {
        margin: 20px 22px;
        overflow: hidden;
        background: var(--card-bg);
        border: 1px solid rgba(22, 163, 74, .35);
        border-radius: 12px;
        scroll-margin-top: 24px;
    }

    .history-edit-panel-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px 19px;
        background: rgba(22, 163, 74, .08);
        border-bottom: 1px solid rgba(22, 163, 74, .25);
    }

    .history-edit-panel-icon {
        display: grid;
        place-items: center;
        width: 39px;
        height: 39px;
        flex-shrink: 0;
        color: #16a34a;
        background: rgba(22, 163, 74, .13);
        border-radius: 9px;
        font-size: 16px;
    }

    .history-edit-panel-header h3 {
        margin: 0 0 4px;
        color: #16a34a;
        font-size: 13px;
        font-weight: 800;
    }

    .history-edit-panel-header p {
        margin: 0;
        color: var(--text-secondary);
        font-size: 10px;
    }

    .history-edit-panel-body {
        padding: 21px;
    }

    .history-edit-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .history-form-group {
        min-width: 0;
    }

    .history-form-group label {
        display: block;
        margin-bottom: 7px;
        color: var(--text-secondary);
        font-size: 10px;
        font-weight: 700;
    }

    .history-required {
        color: #dc2626;
    }

    .history-form-control {
        min-height: 41px;
        font-size: 11px;
    }

    textarea.history-form-control {
        min-height: 85px;
        resize: vertical;
    }

    .history-form-full {
        grid-column: 1 / -1;
    }

    .history-form-hint {
        display: block;
        margin-top: 6px;
        color: var(--text-muted);
        font-size: 10px;
    }

    .history-edit-panel-footer,
    .history-modal .modal-footer {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 8px;
        padding: 14px 21px;
        background: rgba(148, 163, 184, .06);
        border-top: 1px solid var(--page-border);
    }

    /* TABLE */
    .history-table-wrap {
        width: 100%;
        overflow-x: auto;
        scrollbar-width: thin;
    }

    .history-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
    }

    .history-table th {
        padding: 12px 15px;
        color: var(--text-secondary);
        background: rgba(148, 163, 184, .08);
        border-bottom: 1px solid var(--page-border);
        font-size: 10px;
        font-weight: 800;
        text-align: left;
        white-space: nowrap;
    }

    .history-table td {
        padding: 13px 15px;
        color: var(--text-secondary);
        border-bottom: 1px solid var(--page-border);
        font-size: 11px;
        vertical-align: middle;
        white-space: nowrap;
    }

    .history-table tbody tr:hover {
        background: rgba(234, 88, 12, .035);
    }

    .history-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .history-number {
        color: var(--text-muted);
        font-weight: 700;
    }

    .history-plate {
        display: inline-flex;
        padding: 6px 9px;
        color: #2563eb;
        background: rgba(37, 99, 235, .09);
        border: 1px solid rgba(37, 99, 235, .2);
        border-radius: 6px;
        font-size: 10px;
        font-weight: 800;
    }

    .history-vehicle-type,
    .history-driver-name {
        color: var(--text-main);
        font-weight: 700;
    }

    .history-purpose {
        color: var(--text-secondary);
    }

    .history-time {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .history-time-date {
        color: var(--text-main);
        font-size: 10px;
        font-weight: 700;
    }

    .history-time-hour {
        color: var(--text-muted);
        font-size: 10px;
    }

    .history-officer {
        color: var(--text-secondary);
        font-size: 10px;
        font-weight: 600;
    }

    .history-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 750;
    }

    .history-status::before {
        width: 6px;
        height: 6px;
        content: '';
        background: currentColor;
        border-radius: 50%;
    }

    .history-status-inside {
        color: #ea580c;
        background: rgba(234, 88, 12, .12);
    }

    .history-status-exited {
        color: #16a34a;
        background: rgba(22, 163, 74, .12);
    }

    /* ACTION BUTTONS */
    .history-action-btn {
        display: inline-grid;
        place-items: center;
        width: 30px;
        height: 30px;
        padding: 0;
        border: 1px solid transparent;
        border-radius: 7px;
        font-size: 12px;
        cursor: pointer;
        transition: .2s ease;
    }

    .history-action-detail {
        color: #3b82f6;
        background: rgba(59, 130, 246, .1);
        border-color: rgba(59, 130, 246, .2);
    }

    .history-action-detail:hover {
        color: #fff;
        background: #2563eb;
    }

    .history-action-edit {
        color: #16a34a;
        background: rgba(22, 163, 74, .1);
        border-color: rgba(22, 163, 74, .2);
    }

    .history-action-edit:hover {
        color: #fff;
        background: #16a34a;
    }

    .history-action-delete {
        color: #ef4444;
        background: rgba(239, 68, 68, .1);
        border-color: rgba(239, 68, 68, .2);
    }

    .history-action-delete:hover {
        color: #fff;
        background: #dc2626;
    }

    /* EMPTY STATE */
    .history-empty {
        padding: 45px 20px !important;
        text-align: center;
        white-space: normal !important;
    }

    .history-empty-icon {
        display: grid;
        place-items: center;
        width: 52px;
        height: 52px;
        margin: 0 auto 13px;
        color: var(--text-muted);
        background: rgba(148, 163, 184, .12);
        border-radius: 12px;
        font-size: 22px;
    }

    .history-empty h3 {
        margin: 0 0 6px;
        color: var(--text-main);
        font-size: 13px;
        font-weight: 800;
    }

    .history-empty p {
        margin: 0;
        color: var(--text-muted);
        font-size: 10px;
        line-height: 1.6;
    }

    .history-result-info {
        padding: 13px 22px;
        color: var(--text-muted);
        border-top: 1px solid var(--page-border);
        font-size: 10px;
    }

    .history-view-all-wrap {
        display: flex;
        justify-content: flex-end;
        padding: 11px 22px;
        border-top: 1px solid var(--page-border);
    }

    .history-view-all-wrap .history-btn {
        min-height: 32px;
        padding: 6px 10px;
        color: var(--text-secondary);
        background: transparent;
        border-color: var(--page-border);
        font-size: 10px;
    }

    .history-view-all-wrap .history-btn:hover {
        color: var(--orange);
        border-color: var(--orange);
        background: rgba(234, 88, 12, .06);
    }

    /* MODAL */
    .history-modal .modal-dialog {
        width: calc(100% - 24px);
        max-width: 800px;
    }

    .history-modal .modal-content {
        overflow: hidden;
        color: var(--text-main);
        background: var(--card-bg);
        border: 1px solid var(--page-border);
        border-radius: 13px;
        box-shadow: 0 20px 55px rgba(15, 23, 42, .16);
    }

    .history-modal .modal-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 21px;
        background: var(--card-bg);
        border-bottom: 1px solid var(--page-border);
    }

    .history-modal-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
    }

    .history-modal-icon {
        display: grid;
        place-items: center;
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        color: #2563eb;
        background: rgba(37, 99, 235, .1);
        border-radius: 9px;
        font-size: 17px;
    }

    .history-modal-heading h5 {
        margin: 0 0 4px;
        color: var(--text-main);
        font-size: 13px;
        font-weight: 800;
    }

    .history-modal-heading p {
        margin: 0;
        color: var(--text-secondary);
        font-size: 10px;
    }

    .history-modal .modal-body {
        padding: 21px;
        background: var(--card-bg);
    }

    .history-detail-profile {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 17px;
        padding: 15px;
        background: rgba(37, 99, 235, .08);
        border: 1px solid rgba(37, 99, 235, .2);
        border-radius: 10px;
    }

    .history-detail-profile-icon {
        display: grid;
        place-items: center;
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        color: #3b82f6;
        background: rgba(37, 99, 235, .13);
        border-radius: 10px;
        font-size: 20px;
    }

    .history-detail-plate {
        margin-bottom: 5px;
        color: #3b82f6;
        font-size: 15px;
        font-weight: 800;
    }

    .history-detail-driver {
        color: var(--text-secondary);
        font-size: 10px;
    }

    .history-detail-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 11px;
    }

    .history-detail-item {
        min-width: 0;
        padding: 13px;
        overflow-wrap: anywhere;
        background: rgba(148, 163, 184, .06);
        border: 1px solid var(--page-border);
        border-radius: 9px;
    }

    .history-detail-label {
        display: block;
        margin-bottom: 7px;
        color: var(--text-muted);
        font-size: 9px;
    }

    .history-detail-value {
        color: var(--text-main);
        font-size: 11px;
        font-weight: 700;
        line-height: 1.6;
        white-space: pre-wrap;
    }

    .history-delete-warning {
        padding: 15px;
        color: #dc2626;
        background: rgba(220, 38, 38, .08);
        border: 1px solid rgba(220, 38, 38, .2);
        border-radius: 9px;
        font-size: 11px;
        line-height: 1.8;
    }

    .history-delete-warning i {
        margin-right: 6px;
        font-size: 15px;
    }

    /* DARK MODE - mengikuti Dashboard WisataGate */
    [data-theme="dark"] .history-page,
    body.dark-mode .history-page {
        --card-bg: #1f2937;
        --page-border: #374151;
        --text-main: #f9fafb;
        --text-secondary: #d1d5db;
        --text-muted: #9ca3af;
        --input-bg: #111827;
        color: #f9fafb;
    }

    [data-theme="dark"] .history-summary-card,
    [data-theme="dark"] .history-card,
    [data-theme="dark"] .history-edit-panel,
    body.dark-mode .history-summary-card,
    body.dark-mode .history-card,
    body.dark-mode .history-edit-panel {
        background: #1f2937;
        border-color: #374151;
        box-shadow: 0 4px 18px rgba(0, 0, 0, .18);
    }

    [data-theme="dark"] .history-card-header,
    [data-theme="dark"] .history-filters,
    [data-theme="dark"] .history-result-info,
    [data-theme="dark"] .history-view-all-wrap,
    body.dark-mode .history-card-header,
    body.dark-mode .history-filters,
    body.dark-mode .history-result-info,
    body.dark-mode .history-view-all-wrap {
        border-color: #374151;
    }

    [data-theme="dark"] .history-table th,
    body.dark-mode .history-table th {
        color: #d1d5db;
        background: rgba(255, 255, 255, .035);
        border-color: #374151;
    }

    [data-theme="dark"] .history-table td,
    body.dark-mode .history-table td {
        color: #d1d5db;
        border-color: #374151;
    }

    [data-theme="dark"] .history-table tbody tr:hover,
    body.dark-mode .history-table tbody tr:hover {
        background: rgba(249, 115, 22, .06);
    }

    [data-theme="dark"] .history-filter-control input,
    [data-theme="dark"] .history-filter-control select,
    [data-theme="dark"] .history-form-control,
    body.dark-mode .history-filter-control input,
    body.dark-mode .history-filter-control select,
    body.dark-mode .history-form-control {
        color: #f9fafb;
        background: #111827;
        border-color: #4b5563;
        color-scheme: dark;
    }

    [data-theme="dark"] .history-reset-btn,
    [data-theme="dark"] .history-btn-light,
    body.dark-mode .history-reset-btn,
    body.dark-mode .history-btn-light {
        color: #e5e7eb;
        background: #111827;
        border-color: #4b5563;
    }

    [data-theme="dark"] .history-edit-panel-header,
    body.dark-mode .history-edit-panel-header {
        background: rgba(22, 163, 74, .1);
        border-color: rgba(22, 163, 74, .25);
    }

    [data-theme="dark"] .history-edit-panel-header h3,
    body.dark-mode .history-edit-panel-header h3 {
        color: #86efac;
    }

    [data-theme="dark"] .history-edit-panel-footer,
    body.dark-mode .history-edit-panel-footer {
        background: #111827;
        border-color: #374151;
    }

    [data-theme="dark"] .history-form-group label,
    body.dark-mode .history-form-group label {
        color: #e5e7eb;
    }

    [data-theme="dark"] .history-time-date,
    [data-theme="dark"] .history-driver-name,
    [data-theme="dark"] .history-vehicle-type,
    [data-theme="dark"] .history-officer,
    body.dark-mode .history-time-date,
    body.dark-mode .history-driver-name,
    body.dark-mode .history-vehicle-type,
    body.dark-mode .history-officer {
        color: #e5e7eb;
    }

    [data-theme="dark"] .history-modal .modal-content,
    [data-theme="dark"] .history-modal .modal-header,
    [data-theme="dark"] .history-modal .modal-body,
    [data-theme="dark"] .history-modal .modal-footer,
    body.dark-mode .history-modal .modal-content,
    body.dark-mode .history-modal .modal-header,
    body.dark-mode .history-modal .modal-body,
    body.dark-mode .history-modal .modal-footer {
        color: #f9fafb;
        background: #1f2937;
        border-color: #374151;
    }

    [data-theme="dark"] .history-detail-item,
    body.dark-mode .history-detail-item {
        background: #111827;
        border-color: #374151;
    }

    [data-theme="dark"] .history-detail-profile,
    body.dark-mode .history-detail-profile {
        background: #172554;
        border-color: #1e40af;
    }

    [data-theme="dark"] .history-detail-plate,
    body.dark-mode .history-detail-plate {
        color: #bfdbfe;
    }

    [data-theme="dark"] .history-modal .btn-close,
    body.dark-mode .history-modal .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%);
    }

    @media (max-width: 1050px) {
        .history-filters {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 760px) {
        .history-header {
            flex-direction: column;
            align-items: stretch;
        }

        .history-header-actions {
            width: 100%;
        }

        .history-summary {
            gap: 10px;
        }

        .history-summary-card {
            padding: 15px;
        }

        .history-card-header,
        .history-filters {
            padding: 16px;
        }

        .history-edit-panel {
            margin: 16px;
        }

        .history-edit-panel-body {
            padding: 16px;
        }

        .history-detail-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 520px) {
        .history-header h1 {
            font-size: 22px;
        }

        .history-header-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .history-summary {
            grid-template-columns: 1fr;
        }

        .history-filters,
        .history-edit-grid {
            grid-template-columns: 1fr;
        }

        .history-form-full {
            grid-column: auto;
        }

        .history-edit-panel-footer {
            flex-direction: column-reverse;
            padding: 14px 16px;
        }

        .history-edit-panel-footer .history-btn {
            width: 100%;
        }

        .history-modal .modal-dialog {
            width: calc(100% - 16px);
            margin: 8px auto;
        }

        .history-modal .modal-header,
        .history-modal .modal-body {
            padding: 16px;
        }

        .history-modal .modal-footer {
            padding: 13px 16px;
        }

        .history-detail-grid {
            grid-template-columns: 1fr;
        }

        .history-modal .modal-footer .history-btn {
            flex: 1;
        }

        .history-view-all-wrap {
            padding: 11px 16px;
        }
    }
</style>

<div class="history-page"
     id="historyPage"
     data-gate-logs-url="{{ url('/gate-logs') }}"
     data-show-all="{{ $showAllHistory ? '1' : '0' }}">

    <div class="history-header">
        <div>
            <h1>Riwayat Kendaraan</h1>
            <p>
                Kelola dan pantau catatan kendaraan yang masuk dan keluar
                melalui Gate Utama area wisata.
            </p>
        </div>

        <div class="history-header-actions">
            <a href="{{ route('gate-logs.create') }}"
               class="history-btn history-btn-orange">
                <i class="bi bi-plus-lg"></i>
                Tambah Kendaraan
            </a>

            <a href="{{ route('monitoring.export') }}"
               class="history-btn history-btn-light">
                <i class="bi bi-download"></i>
                Export Data
            </a>
        </div>
    </div>

    <div class="history-summary">
        <div class="history-summary-card"
             style="--summary-color:#3b82f6;--summary-bg:rgba(59,130,246,.12);">
            <div class="history-summary-icon">
                <i class="bi bi-clock-history"></i>
            </div>
            <div class="history-summary-info">
                <small>TOTAL RIWAYAT</small>
                <strong>{{ $historyTotal }}</strong>
            </div>
        </div>

        <div class="history-summary-card"
             style="--summary-color:#f97316;--summary-bg:rgba(249,115,22,.12);">
            <div class="history-summary-icon">
                <i class="bi bi-car-front"></i>
            </div>
            <div class="history-summary-info">
                <small>MASIH DI DALAM</small>
                <strong>{{ $insideTotal }}</strong>
            </div>
        </div>

        <div class="history-summary-card"
             style="--summary-color:#10b981;--summary-bg:rgba(16,185,129,.12);">
            <div class="history-summary-icon">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="history-summary-info">
                <small>SUDAH KELUAR</small>
                <strong>{{ $exitedTotal }}</strong>
            </div>
        </div>
    </div>

    <div class="history-card">
        <div class="history-card-header">
            <div>
                <h2>Daftar Riwayat Kendaraan</h2>
                <p>Informasi aktivitas kendaraan pada Gate Utama.</p>
            </div>
        </div>

        <div class="history-filters">
            <div class="history-filter-control">
                <i class="bi bi-search"></i>
                <input type="text"
                       id="historySearch"
                       placeholder="Cari plat, pengemudi, atau tujuan..."
                       aria-label="Cari riwayat kendaraan">
            </div>

            <div class="history-filter-control">
                <select id="historyStatus" aria-label="Filter status">
                    <option value="">Semua Status</option>
                    <option value="Di Dalam">Di Dalam</option>
                    <option value="Sudah Keluar">Sudah Keluar</option>
                </select>
            </div>

            <div class="history-filter-control">
                <input type="date"
                       id="historyDate"
                       aria-label="Filter tanggal masuk">
            </div>

            <button type="button"
                    class="history-reset-btn"
                    id="resetHistoryFilter">
                <i class="bi bi-arrow-counterclockwise"></i>
                Reset Filter
            </button>
        </div>

        <section class="history-edit-panel" id="historyEditPanel" hidden>
            <div class="history-edit-panel-header">
                <div class="history-edit-panel-icon">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <div>
                    <h3>Edit Riwayat Kendaraan</h3>
                    <p>Perbarui informasi kendaraan melalui formulir berikut.</p>
                </div>
            </div>

            <form id="historyEditForm" method="POST">
                @csrf
                @method('PUT')

                <input type="hidden" name="return_to" value="history">

                <div class="history-edit-panel-body">
                    <div class="history-edit-grid">
                        <div class="history-form-group">
                            <label for="editHistoryPlate">
                                Plat Nomor <span class="history-required">*</span>
                            </label>
                            <input type="text"
                                   name="plate_number"
                                   id="editHistoryPlate"
                                   class="history-form-control"
                                   maxlength="20"
                                   placeholder="Contoh: S 1234 AB"
                                   required>
                        </div>

                        <div class="history-form-group">
                            <label for="editHistoryType">
                                Jenis Kendaraan <span class="history-required">*</span>
                            </label>
                            <input type="text"
                                   name="vehicle_type"
                                   id="editHistoryType"
                                   class="history-form-control"
                                   maxlength="100"
                                   placeholder="Contoh: Mobil"
                                   required>
                        </div>

                        <div class="history-form-group">
                            <label for="editHistoryDriver">
                                Nama Pengemudi <span class="history-required">*</span>
                            </label>
                            <input type="text"
                                   name="driver_name"
                                   id="editHistoryDriver"
                                   class="history-form-control"
                                   maxlength="100"
                                   placeholder="Masukkan nama pengemudi"
                                   required>
                        </div>

                        <div class="history-form-group">
                            <label for="editHistoryPurpose">
                                Tujuan <span class="history-required">*</span>
                            </label>
                            <input type="text"
                                   name="purpose"
                                   id="editHistoryPurpose"
                                   class="history-form-control"
                                   maxlength="255"
                                   placeholder="Contoh: Area Wisata"
                                   required>
                        </div>

                        <div class="history-form-group history-form-full">
                            <label for="editHistoryNotes">Catatan</label>
                            <textarea name="notes"
                                      id="editHistoryNotes"
                                      class="history-form-control"
                                      maxlength="1000"
                                      placeholder="Tambahkan catatan jika diperlukan"></textarea>
                            <span class="history-form-hint">
                                Kosongkan jika tidak ada catatan tambahan.
                            </span>
                        </div>
                    </div>
                </div>

                <div class="history-edit-panel-footer">
                    <button type="button"
                            class="history-btn history-btn-light"
                            id="cancelHistoryEdit">
                        <i class="bi bi-x-lg"></i>
                        Batal
                    </button>

                    <button type="submit"
                            class="history-btn history-btn-green"
                            id="saveHistoryEdit">
                        <i class="bi bi-check-lg"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </section>

        <div class="history-table-wrap">
            <table class="history-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Plat Nomor</th>
                        <th>Jenis</th>
                        <th>Pengemudi</th>
                        <th>Tujuan</th>
                        <th>Masuk</th>
                        <th>Keluar</th>
                        <th>Petugas</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="historyTableBody">
                    @forelse($histories as $index => $history)
                        @php
                            $plateNumber = $history->plate_number ?? '-';
                            $vehicleTypeName = $history->vehicle_type ?? '-';
                            $driverName = $history->driver_name ?? '-';
                            $purpose = $history->purpose ?? '-';
                            $officerName = $history->officer?->name ?? '-';
                            $historyStatus = $history->status ?? '-';

                            $gateInFormatted = $history->gate_in
                                ? $history->gate_in->format('d-m-Y H:i')
                                : '-';

                            $gateOutFormatted = $history->gate_out
                                ? $history->gate_out->format('d-m-Y H:i')
                                : 'Belum keluar';
                        @endphp

                        <tr class="history-row"
                            data-status="{{ $historyStatus }}"
                            data-date="{{ $history->gate_in ? $history->gate_in->format('Y-m-d') : '' }}">

                            <td>
                                <span class="history-number">{{ $index + 1 }}</span>
                            </td>

                            <td>
                                <span class="history-plate">{{ $plateNumber }}</span>
                            </td>

                            <td>
                                <span class="history-vehicle-type">{{ $vehicleTypeName }}</span>
                            </td>

                            <td>
                                <span class="history-driver-name">{{ $driverName }}</span>
                            </td>

                            <td>
                                <span class="history-purpose">{{ $purpose }}</span>
                            </td>

                            <td>
                                @if($history->gate_in)
                                    <div class="history-time">
                                        <span class="history-time-date">
                                            {{ $history->gate_in->format('d-m-Y') }}
                                        </span>
                                        <span class="history-time-hour">
                                            {{ $history->gate_in->format('H:i') }}
                                        </span>
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td>
                                @if($history->gate_out)
                                    <div class="history-time">
                                        <span class="history-time-date">
                                            {{ $history->gate_out->format('d-m-Y') }}
                                        </span>
                                        <span class="history-time-hour">
                                            {{ $history->gate_out->format('H:i') }}
                                        </span>
                                    </div>
                                @else
                                    <span class="text-muted">Belum keluar</span>
                                @endif
                            </td>

                            <td>
                                <span class="history-officer">{{ $officerName }}</span>
                            </td>

                            <td>
                                @if($historyStatus === 'Di Dalam')
                                    <span class="history-status history-status-inside">
                                        Di Dalam
                                    </span>
                                @elseif($historyStatus === 'Sudah Keluar')
                                    <span class="history-status history-status-exited">
                                        Sudah Keluar
                                    </span>
                                @else
                                    <span class="history-status history-status-inside">
                                        {{ $historyStatus }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="history-actions">
                                    <button type="button"
                                            class="history-action-btn history-action-detail"
                                            title="Lihat Detail"
                                            aria-label="Lihat detail kendaraan"
                                            data-history-detail
                                            data-id="{{ $history->id }}"
                                            data-plate="{{ $plateNumber }}"
                                            data-type="{{ $vehicleTypeName }}"
                                            data-driver="{{ $driverName }}"
                                            data-purpose="{{ $purpose }}"
                                            data-gate-in="{{ $gateInFormatted }}"
                                            data-gate-out="{{ $gateOutFormatted }}"
                                            data-officer="{{ $officerName }}"
                                            data-status="{{ $historyStatus }}"
                                            data-notes="{{ $history->notes ?? '-' }}">
                                        <i class="bi bi-eye"></i>
                                    </button>

                                    <button type="button"
                                            class="history-action-btn history-action-edit"
                                            title="Edit Riwayat"
                                            aria-label="Edit riwayat kendaraan"
                                            data-history-edit
                                            data-id="{{ $history->id }}"
                                            data-plate="{{ $plateNumber }}"
                                            data-type="{{ $vehicleTypeName }}"
                                            data-driver="{{ $driverName }}"
                                            data-purpose="{{ $history->purpose ?? '' }}"
                                            data-notes="{{ $history->notes ?? '' }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <button type="button"
                                            class="history-action-btn history-action-delete"
                                            title="Hapus Riwayat"
                                            aria-label="Hapus riwayat kendaraan"
                                            data-history-delete
                                            data-id="{{ $history->id }}"
                                            data-plate="{{ $plateNumber }}">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr id="historyEmptyRow">
                            <td colspan="10" class="history-empty">
                                <div class="history-empty-icon">
                                    <i class="bi bi-clock-history"></i>
                                </div>
                                <h3>Belum Ada Riwayat Kendaraan</h3>
                                <p>
                                    Catatan kendaraan yang masuk dan keluar
                                    akan ditampilkan di sini.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                    <tr id="historyNoResults" hidden>
                        <td colspan="10" class="history-empty">
                            <div class="history-empty-icon">
                                <i class="bi bi-search"></i>
                            </div>
                            <h3>Data Tidak Ditemukan</h3>
                            <p>Ubah kata kunci atau reset filter pencarian.</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="history-result-info" id="historyResultInfo">
            Menampilkan {{ min(10, $historyTotal) }} dari {{ $historyTotal }}
            riwayat kendaraan.
        </div>

        @if($historyTotal > 10)
            <div class="history-view-all-wrap">
                @if($showAllHistory)
                    <a href="{{ route('history.index') }}" class="history-btn">
                        <i class="bi bi-chevron-up"></i>
                        Tampilkan 10 Data
                    </a>
                @else
                    <a href="{{ route('history.index', ['all' => 1]) }}"
                       class="history-btn">
                        Lihat Semua ({{ $historyTotal }})
                        <i class="bi bi-chevron-right"></i>
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>

{{-- MODAL DETAIL --}}
<div class="modal fade history-modal"
     id="historyDetailModal"
     tabindex="-1"
     aria-labelledby="historyDetailModalTitle"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="history-modal-heading">
                    <div class="history-modal-icon">
                        <i class="bi bi-car-front"></i>
                    </div>
                    <div>
                        <h5 id="historyDetailModalTitle">Detail Riwayat Kendaraan</h5>
                        <p>Informasi lengkap aktivitas kendaraan.</p>
                    </div>
                </div>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Tutup"></button>
            </div>

            <div class="modal-body">
                <div class="history-detail-profile">
                    <div class="history-detail-profile-icon">
                        <i class="bi bi-car-front"></i>
                    </div>
                    <div>
                        <div class="history-detail-plate" id="detailHistoryPlate">-</div>
                        <div class="history-detail-driver" id="detailHistoryDriver">-</div>
                    </div>
                </div>

                <div class="history-detail-grid">
                    <div class="history-detail-item">
                        <span class="history-detail-label">Jenis Kendaraan</span>
                        <div class="history-detail-value" id="detailHistoryType">-</div>
                    </div>

                    <div class="history-detail-item">
                        <span class="history-detail-label">Pengemudi</span>
                        <div class="history-detail-value" id="detailHistoryDriverValue">-</div>
                    </div>

                    <div class="history-detail-item">
                        <span class="history-detail-label">Tujuan</span>
                        <div class="history-detail-value" id="detailHistoryPurpose">-</div>
                    </div>

                    <div class="history-detail-item">
                        <span class="history-detail-label">Waktu Masuk</span>
                        <div class="history-detail-value" id="detailHistoryIn">-</div>
                    </div>

                    <div class="history-detail-item">
                        <span class="history-detail-label">Waktu Keluar</span>
                        <div class="history-detail-value" id="detailHistoryOut">-</div>
                    </div>

                    <div class="history-detail-item">
                        <span class="history-detail-label">Petugas</span>
                        <div class="history-detail-value" id="detailHistoryOfficer">-</div>
                    </div>

                    <div class="history-detail-item">
                        <span class="history-detail-label">Status</span>
                        <div class="history-detail-value" id="detailHistoryStatus">-</div>
                    </div>

                    <div class="history-detail-item">
                        <span class="history-detail-label">ID Riwayat</span>
                        <div class="history-detail-value" id="detailHistoryId">-</div>
                    </div>

                    <div class="history-detail-item">
                        <span class="history-detail-label">Catatan</span>
                        <div class="history-detail-value" id="detailHistoryNotes">-</div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button"
                        class="history-btn history-btn-light"
                        data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL HAPUS --}}
<div class="modal fade history-modal"
     id="historyDeleteModal"
     tabindex="-1"
     aria-labelledby="historyDeleteModalTitle"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <form id="historyDeleteForm" method="POST" class="modal-content">
            @csrf
            @method('DELETE')

            <input type="hidden" name="return_to" value="history">

            <div class="modal-header">
                <div class="history-modal-heading">
                    <div class="history-modal-icon"
                         style="color:#dc2626;background:rgba(220,38,38,.1);">
                        <i class="bi bi-trash3"></i>
                    </div>
                    <div>
                        <h5 id="historyDeleteModalTitle">Hapus Riwayat Kendaraan</h5>
                        <p>Periksa kembali data sebelum menghapus.</p>
                    </div>
                </div>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Tutup"></button>
            </div>

            <div class="modal-body">
                <div class="history-delete-warning">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    Apakah kamu yakin ingin menghapus riwayat kendaraan
                    <strong id="deleteHistoryPlate">-</strong>?
                    Data yang dihapus tidak dapat dikembalikan.
                </div>
            </div>

            <div class="modal-footer">
                <button type="button"
                        class="history-btn history-btn-light"
                        data-bs-dismiss="modal">
                    Batal
                </button>

                <button type="submit"
                        class="history-btn history-btn-red"
                        id="deleteHistorySubmit">
                    <i class="bi bi-trash3"></i>
                    Ya, Hapus
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const page = document.getElementById('historyPage');

    if (!page) {
        return;
    }

    const baseGateLogsUrl = page.dataset.gateLogsUrl;
    const showAll = page.dataset.showAll === '1';

    const editPanel = document.getElementById('historyEditPanel');
    const editForm = document.getElementById('historyEditForm');
    const deleteForm = document.getElementById('historyDeleteForm');

    const saveButton = document.getElementById('saveHistoryEdit');
    const deleteButton = document.getElementById('deleteHistorySubmit');

    const detailModalElement = document.getElementById('historyDetailModal');
    const deleteModalElement = document.getElementById('historyDeleteModal');

    const detailModal = (
        detailModalElement && window.bootstrap
    ) ? bootstrap.Modal.getOrCreateInstance(detailModalElement) : null;

    const deleteModal = (
        deleteModalElement && window.bootstrap
    ) ? bootstrap.Modal.getOrCreateInstance(deleteModalElement) : null;

    function getElement(id) {
        return document.getElementById(id);
    }

    function setText(id, value) {
        const element = getElement(id);

        if (element) {
            element.textContent = value || '-';
        }
    }

    function resetSaveButton() {
        if (!saveButton) return;

        saveButton.disabled = false;
        saveButton.innerHTML =
            '<i class="bi bi-check-lg"></i> Simpan Perubahan';
    }

    function resetDeleteButton() {
        if (!deleteButton) return;

        deleteButton.disabled = false;
        deleteButton.innerHTML =
            '<i class="bi bi-trash3"></i> Ya, Hapus';
    }

    resetSaveButton();
    resetDeleteButton();

    window.addEventListener('pageshow', function () {
        resetSaveButton();
        resetDeleteButton();
    });

    // EDIT RIWAYAT
    document.querySelectorAll('[data-history-edit]').forEach(function (button) {
        button.addEventListener('click', function () {
            const data = this.dataset;

            if (!editPanel || !editForm) return;

            resetSaveButton();

            editForm.action =
                baseGateLogsUrl + '/' + encodeURIComponent(data.id);

            getElement('editHistoryPlate').value =
                data.plate === '-' ? '' : (data.plate || '');

            getElement('editHistoryType').value =
                data.type === '-' ? '' : (data.type || '');

            getElement('editHistoryDriver').value =
                data.driver === '-' ? '' : (data.driver || '');

            getElement('editHistoryPurpose').value =
                data.purpose === '-' ? '' : (data.purpose || '');

            getElement('editHistoryNotes').value =
                data.notes === '-' ? '' : (data.notes || '');

            editPanel.hidden = false;

            editPanel.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });

            window.setTimeout(function () {
                getElement('editHistoryPlate').focus({
                    preventScroll: true
                });
            }, 250);
        });
    });

    // BATAL EDIT
    const cancelEditButton = getElement('cancelHistoryEdit');

    if (cancelEditButton && editPanel && editForm) {
        cancelEditButton.addEventListener('click', function () {
            editForm.reset();
            editForm.action = '';
            editPanel.hidden = true;
            resetSaveButton();
        });
    }

    // DETAIL RIWAYAT
    document.querySelectorAll('[data-history-detail]').forEach(function (button) {
        button.addEventListener('click', function () {
            const data = this.dataset;

            setText('detailHistoryPlate', data.plate);
            setText('detailHistoryDriver', data.driver);
            setText('detailHistoryType', data.type);
            setText('detailHistoryDriverValue', data.driver);
            setText('detailHistoryPurpose', data.purpose);
            setText('detailHistoryIn', data.gateIn);
            setText('detailHistoryOut', data.gateOut);
            setText('detailHistoryOfficer', data.officer);
            setText('detailHistoryStatus', data.status);
            setText('detailHistoryId', data.id ? '#' + data.id : '-');
            setText('detailHistoryNotes', data.notes);

            if (detailModal) {
                detailModal.show();
            }
        });
    });

    // HAPUS RIWAYAT
    document.querySelectorAll('[data-history-delete]').forEach(function (button) {
        button.addEventListener('click', function () {
            const data = this.dataset;

            if (!deleteForm) return;

            resetDeleteButton();

            deleteForm.action =
                baseGateLogsUrl + '/' + encodeURIComponent(data.id);

            setText('deleteHistoryPlate', data.plate);

            if (deleteModal) {
                deleteModal.show();
            }
        });
    });

    // FILTER RIWAYAT
    const searchInput = getElement('historySearch');
    const statusFilter = getElement('historyStatus');
    const dateFilter = getElement('historyDate');
    const resetFilterButton = getElement('resetHistoryFilter');
    const resultInfo = getElement('historyResultInfo');
    const noResultsRow = getElement('historyNoResults');

    const rows = Array.from(
        document.querySelectorAll('.history-row')
    );

    const initialLimit = 10;

    function filterHistory() {
        const keyword = (searchInput?.value || '').trim().toLowerCase();
        const selectedStatus = statusFilter?.value || '';
        const selectedDate = dateFilter?.value || '';

        const hasActiveFilter =
            keyword !== '' ||
            selectedStatus !== '' ||
            selectedDate !== '';

        const matchingRows = rows.filter(function (row) {
            const rowText = row.textContent.toLowerCase();
            const rowStatus = row.dataset.status || '';
            const rowDate = row.dataset.date || '';

            return rowText.includes(keyword) &&
                (!selectedStatus || rowStatus === selectedStatus) &&
                (!selectedDate || rowDate === selectedDate);
        });

        const displayAll = showAll || hasActiveFilter;

        rows.forEach(function (row) {
            const matchIndex = matchingRows.indexOf(row);

            row.hidden = matchIndex === -1 ||
                (!displayAll && matchIndex >= initialLimit);
        });

        const matchingCount = matchingRows.length;
        const displayedCount = displayAll
            ? matchingCount
            : Math.min(initialLimit, matchingCount);

        if (noResultsRow) {
            noResultsRow.hidden =
                rows.length === 0 || matchingCount > 0;
        }

        if (resultInfo) {
            resultInfo.textContent =
                'Menampilkan ' + displayedCount +
                ' dari ' + matchingCount +
                ' hasil riwayat kendaraan.';
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterHistory);
    }

    if (statusFilter) {
        statusFilter.addEventListener('change', filterHistory);
    }

    if (dateFilter) {
        dateFilter.addEventListener('change', filterHistory);
    }

    if (resetFilterButton) {
        resetFilterButton.addEventListener('click', function () {
            if (searchInput) searchInput.value = '';
            if (statusFilter) statusFilter.value = '';
            if (dateFilter) dateFilter.value = '';

            filterHistory();
        });
    }

    filterHistory();

    // TOMBOL SIMPAN
    if (editForm) {
        editForm.addEventListener('submit', function (event) {
            if (!editForm.checkValidity()) {
                event.preventDefault();
                editForm.reportValidity();
                resetSaveButton();
                return;
            }

            if (saveButton) {
                saveButton.disabled = true;
                saveButton.innerHTML =
                    '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Menyimpan...';
            }
        });
    }

    // TOMBOL HAPUS
    if (deleteForm) {
        deleteForm.addEventListener('submit', function () {
            if (deleteButton) {
                deleteButton.disabled = true;
                deleteButton.innerHTML =
                    '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Menghapus...';
            }
        });
    }
});
</script>
@endsection
