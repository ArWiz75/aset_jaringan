<x-app-layout>
    <x-slot name="title">Lokasi OPD</x-slot>

    @push('styles')
    <style>
        /* ===== PAGE HEADER ===== */
        .opd-header-wrap {
            background: linear-gradient(135deg, #06221b 0%, #083b2f 50%, #0d2822 100%);
            border: 1px solid rgba(16, 185, 129, 0.28);
            border-radius: 16px;
            padding: 1.35rem 1.6rem;
            margin-bottom: 1.1rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.45), 0 0 25px rgba(16, 185, 129, 0.12), inset 0 1px 0 rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(10px);
        }
        .opd-header-wrap::before {
            content: "";
            position: absolute;
            top: -60px; right: -50px;
            width: 220px; height: 220px;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.18) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        .opd-header-wrap::after {
            content: "";
            position: absolute;
            bottom: -70px; right: 120px;
            width: 260px; height: 260px;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.12) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        .opd-header-title {
            font-size: 1.4rem;
            font-weight: 800;
            color: #f8fafc;
            margin: 0;
            letter-spacing: -0.02em;
        }
        .opd-header-sub {
            font-size: 0.8rem;
            color: #94a3b8;
            margin-top: 4px;
        }
        .opd-hdr-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 0.5rem 1.05rem;
            font-size: 0.8rem;
            font-weight: 700;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
            white-space: nowrap;
            border: none;
        }
        .opd-hdr-btn:hover { transform: translateY(-1px); }
        .opd-hdr-btn-primary {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            color: #fff;
            font-weight: 800;
            border: 1px solid rgba(16, 185, 129, 0.5);
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.3), 0 4px 14px rgba(0, 0, 0, 0.35);
        }
        .opd-hdr-btn-primary:hover {
            background: linear-gradient(135deg, #047857 0%, #059669 100%);
            box-shadow: 0 0 26px rgba(16, 185, 129, 0.45), 0 6px 18px rgba(0, 0, 0, 0.4);
            color: #fff;
        }

        /* ===== STAT STRIP ===== */
        .opd-stat-strip {
            display: flex;
            gap: 0.85rem;
            margin-bottom: 1.1rem;
            flex-wrap: wrap;
        }
        .opd-stat-chip {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-radius: 12px;
            padding: 0.7rem 1.1rem;
            backdrop-filter: blur(8px);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .opd-stat-chip:hover { transform: translateY(-2px); }

        .opd-stat-chip-green {
            border: 1px solid rgba(16, 185, 129, 0.35);
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.08), 0 4px 16px rgba(0,0,0,0.4), inset 0 1px 0 rgba(16, 185, 129, 0.1);
            background: linear-gradient(135deg, rgba(13, 22, 20, 0.9) 0%, rgba(5, 40, 30, 0.7) 100%);
        }
        .opd-stat-chip-blue {
            border: 1px solid rgba(56, 189, 248, 0.35);
            box-shadow: 0 0 20px rgba(56, 189, 248, 0.08), 0 4px 16px rgba(0,0,0,0.4), inset 0 1px 0 rgba(56, 189, 248, 0.1);
            background: linear-gradient(135deg, rgba(14, 22, 36, 0.9) 0%, rgba(7, 35, 55, 0.7) 100%);
        }
        .opd-stat-chip-amber {
            border: 1px solid rgba(245, 158, 11, 0.35);
            box-shadow: 0 0 20px rgba(245, 158, 11, 0.08), 0 4px 16px rgba(0,0,0,0.4), inset 0 1px 0 rgba(245, 158, 11, 0.1);
            background: linear-gradient(135deg, rgba(22, 18, 8, 0.9) 0%, rgba(45, 30, 5, 0.7) 100%);
        }

        .opd-stat-chip-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .opd-stat-chip-icon svg { width: 19px; height: 19px; }
        .opd-stat-chip-label {
            font-size: 0.67rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: #94a3b8;
            margin-bottom: 2px;
        }
        .opd-stat-chip-val {
            font-size: 1.3rem;
            font-weight: 800;
            line-height: 1;
            letter-spacing: -0.02em;
        }

        /* ===== SEARCH & VIEW SWITCHER BAR ===== */
        .opd-search-card {
            background: rgba(22, 30, 46, 0.85);
            border: 1px solid rgba(99, 120, 150, 0.22);
            border-radius: 14px;
            padding: 0.8rem 1.05rem;
            margin-bottom: 1.15rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(8px);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }
        .opd-search-form {
            display: flex;
            gap: 0.6rem;
            align-items: center;
            flex: 1;
            min-width: 240px;
        }
        .opd-search-input {
            flex: 1;
            background: rgba(15, 23, 42, 0.85) !important;
            border: 1px solid rgba(99, 120, 150, 0.3) !important;
            border-radius: 10px !important;
            padding: 0.56rem 0.95rem 0.56rem 2.4rem !important;
            font-size: 0.84rem !important;
            color: #e2e8f0 !important;
            transition: all 0.2s;
        }
        .opd-search-input:focus {
            border-color: #10b981 !important;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.18) !important;
            outline: none;
        }
        .opd-search-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 0.56rem 1.15rem;
            border-radius: 10px;
            background: linear-gradient(135deg, #059669, #10b981);
            color: #fff;
            font-size: 0.82rem;
            font-weight: 700;
            border: 1px solid rgba(16, 185, 129, 0.4);
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 0 16px rgba(16, 185, 129, 0.3);
            white-space: nowrap;
        }
        .opd-search-btn:hover {
            background: linear-gradient(135deg, #047857, #059669);
            box-shadow: 0 0 22px rgba(16, 185, 129, 0.45);
            transform: translateY(-1px);
        }
        .opd-reset-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.05);
            color: #94a3b8;
            border: 1px solid rgba(99, 120, 150, 0.3);
            text-decoration: none;
            transition: all 0.2s;
            flex-shrink: 0;
        }
        .opd-reset-btn:hover {
            background: rgba(239, 68, 68, 0.15);
            color: #fca5a5;
            border-color: rgba(239, 68, 68, 0.4);
        }

        /* View Mode Switcher */
        .opd-view-switch {
            display: inline-flex;
            align-items: center;
            background: rgba(15, 23, 42, 0.85);
            border: 1px solid rgba(99, 120, 150, 0.28);
            border-radius: 10px;
            padding: 3px;
            gap: 3px;
            flex-shrink: 0;
        }
        .opd-view-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 0.42rem 0.78rem;
            border-radius: 7px;
            font-size: 0.76rem;
            font-weight: 700;
            color: #94a3b8;
            background: transparent;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.18s ease;
            white-space: nowrap;
        }
        .opd-view-btn svg { width: 14px; height: 14px; }
        .opd-view-btn:hover {
            color: #e2e8f0;
            background: rgba(255, 255, 255, 0.05);
        }
        .opd-view-btn.active {
            background: rgba(16, 185, 129, 0.18);
            color: #34d399;
            border-color: rgba(16, 185, 129, 0.4);
            box-shadow: 0 0 12px rgba(16, 185, 129, 0.15);
        }

        /* ===== SHARED ITEM BASE ===== */
        .opd-item {
            background: rgba(22, 30, 46, 0.85);
            border: 1px solid rgba(99, 120, 150, 0.22);
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(8px);
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.32), inset 0 1px 0 rgba(255, 255, 255, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease, background 0.2s ease;
        }
        .opd-item::before {
            content: "";
            position: absolute;
            background: linear-gradient(135deg, #10b981, #38bdf8);
        }
        .opd-item:hover {
            border-color: rgba(52, 211, 153, 0.5);
        }

        .opd-head-icon {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            grid-area: icon;
        }
        .opd-row-num {
            width: 26px;
            font-size: 0.74rem;
            font-weight: 800;
            color: #64748b;
            text-align: center;
            flex-shrink: 0;
            font-variant-numeric: tabular-nums;
        }
        .opd-locicon {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 0 14px rgba(16, 185, 129, 0.12);
        }
        .opd-locicon svg { width: 20px; height: 20px; color: #34d399; }

        .opd-badge-wrap {
            grid-area: badge;
            display: flex;
            align-items: center;
        }
        .opd-device-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 0.3rem 0.72rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 800;
            white-space: nowrap;
        }
        .opd-device-badge svg { width: 12px; height: 12px; }
        .opd-device-badge.many {
            background: rgba(56, 189, 248, 0.15);
            color: #38bdf8;
            border: 1px solid rgba(56, 189, 248, 0.35);
            box-shadow: 0 0 10px rgba(56, 189, 248, 0.12);
        }
        .opd-device-badge.zero {
            background: rgba(148, 163, 184, 0.1);
            color: #64748b;
            border: 1px solid rgba(99, 120, 150, 0.2);
        }

        .opd-body {
            grid-area: body;
            min-width: 0;
        }
        .opd-title {
            font-size: 0.95rem;
            font-weight: 800;
            color: #f1f5f9;
            line-height: 1.35;
            text-decoration: none;
            transition: color 0.15s ease;
        }
        .opd-item:hover .opd-title { color: #34d399; }

        .opd-kec {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 0.71rem;
            font-weight: 700;
            color: #34d399;
        }
        .opd-kec svg { width: 12px; height: 12px; flex-shrink: 0; }

        .opd-addr {
            font-size: 0.74rem;
            color: #94a3b8;
            line-height: 1.45;
            margin: 0;
        }
        .opd-addr-wrap {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            min-width: 0;
        }
        .opd-addr-wrap svg { width: 13px; height: 13px; color: #64748b; flex-shrink: 0; }

        .opd-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }
        .opd-tag {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2.5px 7.5px;
            border-radius: 6px;
            font-size: 0.66rem;
            font-weight: 800;
            text-transform: uppercase;
            background: rgba(16, 185, 129, 0.12);
            color: #6ee7b7;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }
        .opd-tag-more {
            background: rgba(255, 255, 255, 0.05);
            color: #94a3b8;
            border-color: rgba(99, 120, 150, 0.25);
            font-weight: 700;
        }

        .opd-kontak {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
            font-size: 0.73rem;
            color: #94a3b8;
            font-weight: 500;
        }
        .opd-kontak svg { width: 13px; height: 13px; color: #64748b; flex-shrink: 0; }

        .opd-actions {
            grid-area: actions;
            display: flex;
            align-items: center;
            gap: 0.45rem;
        }
        .opd-actions form {
            display: flex;
            margin: 0;
        }
        .opd-act-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 0.43rem 0.75rem;
            border-radius: 9px;
            font-size: 0.74rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
            white-space: nowrap;
        }
        .opd-act-btn svg { width: 13px; height: 13px; }
        .opd-act-btn:hover { transform: translateY(-1px); }

        .opd-btn-view {
            background: rgba(56, 189, 248, 0.12);
            color: #38bdf8;
            border: 1px solid rgba(56, 189, 248, 0.3);
        }
        .opd-btn-view:hover {
            background: linear-gradient(135deg, #0284c7, #38bdf8);
            color: #0b1120;
            font-weight: 800;
            border-color: #38bdf8;
            box-shadow: 0 0 14px rgba(56, 189, 248, 0.35);
        }
        .opd-btn-edit {
            background: rgba(245, 158, 11, 0.12);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }
        .opd-btn-edit:hover {
            background: linear-gradient(135deg, #d97706, #f59e0b);
            color: #0b1120;
            font-weight: 800;
            border-color: #f59e0b;
            box-shadow: 0 0 14px rgba(245, 158, 11, 0.35);
        }
        .opd-btn-del {
            background: rgba(239, 68, 68, 0.12);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }
        .opd-btn-del:hover {
            background: linear-gradient(135deg, #dc2626, #ef4444);
            color: #fff;
            font-weight: 800;
            border-color: #ef4444;
            box-shadow: 0 0 14px rgba(239, 68, 68, 0.35);
        }

        /* =========================================================
           MODE 1: LIST VIEW (BERJEJER KE BAWAH / MUDAH SCROLL)
           ========================================================= */
        .opd-items.is-list {
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
        }
        .opd-items.is-list .opd-item {
            border-radius: 14px;
            padding: 0.9rem 1.15rem;
            display: grid;
            grid-template-columns: auto minmax(0, 1fr) auto auto;
            grid-template-areas: "icon body badge actions";
            align-items: center;
            gap: 0.85rem 1.05rem;
        }
        .opd-items.is-list .opd-item::before {
            left: 0; top: 0; bottom: 0;
            width: 3.5px;
        }
        .opd-items.is-list .opd-item:hover {
            background: rgba(26, 36, 56, 0.95);
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.42), 0 0 20px rgba(16, 185, 129, 0.12);
            transform: translateX(3px);
        }
        .opd-items.is-list .opd-body-head {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.4rem 0.65rem;
            margin-bottom: 0.28rem;
        }
        .opd-items.is-list .opd-kec {
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 0.68rem;
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.25);
        }
        .opd-items.is-list .opd-body-sub {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.35rem 0.85rem;
        }
        .opd-items.is-list .opd-addr {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            max-width: 360px;
        }

        @media (max-width: 960px) {
            .opd-items.is-list .opd-item {
                grid-template-columns: auto minmax(0, 1fr);
                grid-template-areas:
                    "icon body"
                    "badge actions";
                align-items: start;
                gap: 0.75rem 0.9rem;
            }
            .opd-items.is-list .opd-addr {
                white-space: normal;
                max-width: none;
            }
            .opd-items.is-list .opd-badge-wrap,
            .opd-items.is-list .opd-actions {
                padding-top: 0.65rem;
                border-top: 1px solid rgba(99, 120, 150, 0.15);
            }
            .opd-items.is-list .opd-actions {
                justify-self: end;
            }
        }
        @media (max-width: 520px) {
            .opd-items.is-list .opd-row-num { display: none; }
            .opd-items.is-list .opd-item {
                grid-template-columns: 1fr;
                grid-template-areas:
                    "icon"
                    "body"
                    "badge"
                    "actions";
            }
            .opd-items.is-list .opd-badge-wrap {
                padding-top: 0;
                border-top: none;
            }
            .opd-items.is-list .opd-actions {
                width: 100%;
                justify-self: stretch;
            }
            .opd-items.is-list .opd-actions .opd-act-btn,
            .opd-items.is-list .opd-actions form {
                flex: 1;
            }
            .opd-items.is-list .opd-actions form button {
                width: 100%;
            }
        }

        /* =========================================================
           MODE 2: GRID VIEW (KARTU 3 KOLOM - TAMPILAN SEBELUMNYA)
           ========================================================= */
        .opd-items.is-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.1rem;
        }
        @media(max-width:1024px){ .opd-items.is-grid { grid-template-columns: repeat(2, 1fr); } }
        @media(max-width:640px) { .opd-items.is-grid { grid-template-columns: 1fr; } }

        .opd-items.is-grid .opd-item {
            border-radius: 16px;
            padding: 1.25rem 1.15rem 0.9rem;
            display: grid;
            grid-template-columns: auto 1fr;
            grid-template-rows: auto 1fr auto;
            grid-template-areas:
                "icon badge"
                "body body"
                "actions actions";
            align-items: start;
            gap: 0.9rem 0.75rem;
        }
        .opd-items.is-grid .opd-item::before {
            top: 0; left: 0; right: 0;
            height: 3px;
        }
        .opd-items.is-grid .opd-item:hover {
            box-shadow: 0 10px 32px rgba(0, 0, 0, 0.5), 0 0 25px rgba(16, 185, 129, 0.15);
            transform: translateY(-3px);
        }
        .opd-items.is-grid .opd-row-num {
            display: none;
        }
        .opd-items.is-grid .opd-locicon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
        }
        .opd-items.is-grid .opd-locicon svg { width: 22px; height: 22px; }
        .opd-items.is-grid .opd-badge-wrap {
            justify-self: end;
            align-self: center;
        }
        .opd-items.is-grid .opd-body {
            display: flex;
            flex-direction: column;
        }
        .opd-items.is-grid .opd-body-head {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 0.38rem;
            margin-bottom: 0.35rem;
        }
        .opd-items.is-grid .opd-body-sub {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 0.72rem;
        }
        .opd-items.is-grid .opd-addr-wrap svg {
            display: none;
        }
        .opd-items.is-grid .opd-addr {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .opd-items.is-grid .opd-actions {
            border-top: 1px solid rgba(99, 120, 150, 0.15);
            padding-top: 0.75rem;
            margin-top: 0.15rem;
            gap: 0.5rem;
        }
        .opd-items.is-grid .opd-actions .opd-act-btn,
        .opd-items.is-grid .opd-actions form {
            flex: 1;
        }
        .opd-items.is-grid .opd-actions form button {
            width: 100%;
        }

        /* Empty state */
        .opd-empty {
            grid-column: 1 / -1;
            background: rgba(22, 30, 46, 0.6);
            border: 1px dashed rgba(99, 120, 150, 0.3);
            border-radius: 16px;
            text-align: center;
            padding: 3.5rem 1rem;
        }
        .opd-empty-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(99, 120, 150, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }
        .opd-empty-icon svg { width: 30px; height: 30px; color: #64748b; }
        .opd-empty-title { font-size: 1rem; font-weight: 700; color: #e2e8f0; }
        .opd-empty-sub { font-size: 0.8rem; color: #64748b; margin-top: 4px; }

        /* Pagination wrap */
        .opd-pagination { margin-top: 1.35rem; }
    </style>
    @endpush

    {{-- ===== PAGE HEADER ===== --}}
    <div class="opd-header-wrap">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;position:relative;z-index:1;">
            <div>
                <h1 class="opd-header-title">
                    <svg style="display:inline;width:24px;height:24px;vertical-align:-4px;margin-right:6px;opacity:0.9;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Lokasi OPD
                </h1>
                <p class="opd-header-sub">Pendataan perangkat jaringan berdasarkan gedung &amp; kantor dinas</p>
            </div>
            @if(auth()->user()->isAdmin())
            <a href="{{ route('opd-locations.create') }}" class="opd-hdr-btn opd-hdr-btn-primary">
                <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                Tambah Lokasi
            </a>
            @endif
        </div>
    </div>

    {{-- ===== STAT STRIP ===== --}}
    <div class="opd-stat-strip">
        <div class="opd-stat-chip opd-stat-chip-green">
            <div class="opd-stat-chip-icon" style="background:rgba(16,185,129,0.15);border:1px solid rgba(16,185,129,0.3);">
                <svg fill="none" stroke="#34d399" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <div>
                <div class="opd-stat-chip-label">Total Lokasi OPD</div>
                <div class="opd-stat-chip-val" style="color:#34d399;">{{ $locations->total() }}</div>
            </div>
        </div>
        <div class="opd-stat-chip opd-stat-chip-blue">
            <div class="opd-stat-chip-icon" style="background:rgba(56,189,248,0.15);border:1px solid rgba(56,189,248,0.3);">
                <svg fill="none" stroke="#38bdf8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2V9M9 21H5a2 2 0 01-2-2V9m0 0h18"/></svg>
            </div>
            <div>
                <div class="opd-stat-chip-label">Total Perangkat</div>
                <div class="opd-stat-chip-val" style="color:#38bdf8;">{{ $locations->sum('devices_count') }}</div>
            </div>
        </div>
        @if(request('search'))
        <div class="opd-stat-chip opd-stat-chip-amber">
            <div class="opd-stat-chip-icon" style="background:rgba(245,158,11,0.15);border:1px solid rgba(245,158,11,0.3);">
                <svg fill="none" stroke="#fcd34d" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <div>
                <div class="opd-stat-chip-label">Hasil Pencarian</div>
                <div class="opd-stat-chip-val" style="color:#fcd34d;">"{{ request('search') }}"</div>
            </div>
        </div>
        @endif
    </div>

    {{-- ===== SEARCH & VIEW SWITCHER ===== --}}
    <div class="opd-search-card">
        <form method="GET" class="opd-search-form">
            <div style="position:relative;flex:1;">
                <svg style="position:absolute;left:11px;top:50%;transform:translateY(-50%);width:16px;height:16px;color:#64748b;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari nama OPD, kecamatan, alamat..."
                    class="opd-search-input" style="width:100%;">
            </div>
            <button type="submit" class="opd-search-btn">
                <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                Cari
            </button>
            @if(request('search'))
            <a href="{{ route('opd-locations.index') }}" class="opd-reset-btn" title="Reset pencarian">
                <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </a>
            @endif
        </form>

        {{-- Toggle 2 Model Tampilan --}}
        <div class="opd-view-switch" role="group" aria-label="Pilih model tampilan">
            <button type="button" id="btnViewList" class="opd-view-btn active" onclick="setOpdViewMode('list')" title="Tampilan Daftar Berjejer ke Bawah">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                Daftar
            </button>
            <button type="button" id="btnViewGrid" class="opd-view-btn" onclick="setOpdViewMode('grid')" title="Tampilan Kartu 3 Kolom">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"/></svg>
                Kartu
            </button>
        </div>
    </div>

    {{-- ===== OPD ITEMS CONTAINER (LIST / GRID) ===== --}}
    <div id="opdItems" class="opd-items is-list">
        @forelse($locations as $loc)
        <div class="opd-item">
            {{-- Icon & Index --}}
            <div class="opd-head-icon">
                <div class="opd-row-num">{{ $locations->firstItem() + $loop->index }}</div>
                <div class="opd-locicon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>

            {{-- Device Count Badge --}}
            <div class="opd-badge-wrap">
                <span class="opd-device-badge {{ $loc->devices_count > 0 ? 'many' : 'zero' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2V9M9 21H5a2 2 0 01-2-2V9m0 0h18"/></svg>
                    {{ $loc->devices_count }} perangkat
                </span>
            </div>

            {{-- Main Content Body --}}
            <div class="opd-body">
                <div class="opd-body-head">
                    <a href="{{ route('opd-locations.show', $loc) }}" class="opd-title">{{ $loc->nama }}</a>
                    <span class="opd-kec">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ $loc->kecamatan }}
                    </span>
                </div>

                <div class="opd-body-sub">
                    <span class="opd-addr-wrap" title="{{ $loc->alamat }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <p class="opd-addr">{{ $loc->alamat }}</p>
                    </span>

                    @if($loc->networks->count() > 0)
                    <div class="opd-tags">
                        @foreach($loc->networks->take(3) as $net)
                            <span class="opd-tag">
                                <svg style="width:8px;height:8px;" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="10" r="4"/></svg>
                                {{ $net->provider ?? '?' }}
                            </span>
                        @endforeach
                        @if($loc->networks->count() > 3)
                            <span class="opd-tag opd-tag-more">+{{ $loc->networks->count() - 3 }}</span>
                        @endif
                    </div>
                    @endif

                    @if($loc->kontak_person || $loc->telepon)
                    <div class="opd-kontak">
                        @if($loc->kontak_person)
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            <span>{{ $loc->kontak_person }}</span>
                        @endif
                        @if($loc->kontak_person && $loc->telepon)
                            <span style="color:#64748b;">•</span>
                        @endif
                        @if($loc->telepon)
                            <svg style="width:12px;height:12px;color:#64748b;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span>{{ $loc->telepon }}</span>
                        @endif
                    </div>
                    @endif
                </div>
            </div>

            {{-- Actions --}}
            <div class="opd-actions">
                <a href="{{ route('opd-locations.show', $loc) }}" class="opd-act-btn opd-btn-view">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    Detail
                </a>
                @if(auth()->user()->isAdmin())
                <a href="{{ route('opd-locations.edit', $loc) }}" class="opd-act-btn opd-btn-edit">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit
                </a>
                <form method="POST" action="{{ route('opd-locations.destroy', $loc) }}" onsubmit="return confirm('Hapus lokasi ini? Tindakan tidak bisa dibatalkan.')">
                    @csrf @method('DELETE')
                    <button type="submit" class="opd-act-btn opd-btn-del">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Hapus
                    </button>
                </form>
                @endif
            </div>
        </div>
        @empty
        <div class="opd-empty">
            <div class="opd-empty-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
            </div>
            <div class="opd-empty-title">Tidak ada data Lokasi OPD</div>
            <div class="opd-empty-sub">Coba ubah kata kunci pencarian atau tambah lokasi baru.</div>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="opd-pagination">{{ $locations->withQueryString()->links() }}</div>

    <script>
        function setOpdViewMode(mode) {
            const container = document.getElementById('opdItems');
            const btnList = document.getElementById('btnViewList');
            const btnGrid = document.getElementById('btnViewGrid');
            if (!container || !btnList || !btnGrid) return;

            const isGrid = mode === 'grid';
            container.classList.toggle('is-grid', isGrid);
            container.classList.toggle('is-list', !isGrid);

            btnList.classList.toggle('active', !isGrid);
            btnGrid.classList.toggle('active', isGrid);

            try {
                localStorage.setItem('opd_view_mode', isGrid ? 'grid' : 'list');
            } catch (e) {}
        }

        // Terapkan pilihan tampilan tersimpan segera agar tidak berkedip
        (function () {
            try {
                const saved = localStorage.getItem('opd_view_mode');
                if (saved === 'grid' || saved === 'list') {
                    setOpdViewMode(saved);
                }
            } catch (e) {}
        })();
    </script>

</x-app-layout>
