<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Élèves & Inscriptions</title>

    <style>
        /* =========================================================
           RESET
        ========================================================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #087653;
            --primary-dark: #056445;
            --primary-light: #eaf8f3;

            --text: #172321;
            --text-soft: #637572;
            --text-muted: #8a9996;

            --background: #f5f8f7;
            --white: #ffffff;

            --border: #e1e8e6;
            --border-light: #edf1f0;

            --success: #087653;
            --success-bg: #eaf8f3;

            --danger: #dc5149;
            --danger-bg: #fff0ef;

            --warning: #d99a18;
            --warning-bg: #fff8e7;

            --blue: #3578b8;
            --blue-bg: #edf6ff;

            --purple: #7958bd;
            --purple-bg: #f4efff;

            --orange: #bd7914;
            --orange-bg: #fff7e9;

            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 15px;

            --shadow: 0 2px 10px rgba(20, 45, 38, .035);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family:
                Inter,
                ui-sans-serif,
                system-ui,
                -apple-system,
                BlinkMacSystemFont,
                "Segoe UI",
                sans-serif;

            background: var(--background);
            color: var(--text);
            min-height: 100vh;
        }

        button,
        input,
        select {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        /* =========================================================
           HEADER
        ========================================================= */

        .topbar {
            height: 59px;
            background: var(--white);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
        }

        .school-name {
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .07em;
            color: #667875;
            text-transform: uppercase;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .school-year {
            height: 36px;
            padding: 0 14px;
            border: 1px solid var(--border);
            border-radius: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
            background: #fff;
            color: #566966;
            font-size: 12px;
            font-weight: 700;
        }

        .online-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #19a86f;
            box-shadow: 0 0 0 3px #e9f8f2;
        }

        .notification {
            width: 36px;
            height: 36px;
            border: 1px solid var(--border);
            border-radius: 11px;
            background: #fff;
            display: grid;
            place-items: center;
            color: #647572;
            position: relative;
        }

        .notification::after {
            content: "";
            width: 5px;
            height: 5px;
            position: absolute;
            top: 8px;
            right: 9px;
            border-radius: 50%;
            background: #df544d;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-left: 4px;
        }

        .profile-avatar {
            width: 36px;
            height: 36px;
            border-radius: 11px;
            background: #e7f1ee;
            color: #17745d;
            display: grid;
            place-items: center;
            font-size: 12px;
            font-weight: 800;
        }

        .profile-info {
            line-height: 1.15;
        }

        .profile-name {
            font-size: 12px;
            font-weight: 800;
            color: #263431;
        }

        .profile-role {
            margin-top: 4px;
            font-size: 10px;
            color: #8b9895;
        }

        .profile-arrow {
            margin-left: 10px;
            color: #8a9693;
        }

        /* =========================================================
           MAIN
        ========================================================= */

        .container {
            width: min(1470px, calc(100% - 64px));
            margin: 0 auto;
            padding: 38px 0 20px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 35px;
        }

        .heading-left {
            max-width: 750px;
        }

        .eyebrow {
            color: var(--primary);
            font-size: 11px;
            font-weight: 850;
            letter-spacing: .12em;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .page-title {
            font-size: 28px;
            line-height: 1.1;
            letter-spacing: -.025em;
            font-weight: 850;
            color: #16231f;
        }

        .page-description {
            margin-top: 11px;
            color: #637572;
            font-size: 14px;
        }

        .primary-button {
            border: 0;
            height: 40px;
            padding: 0 18px;
            border-radius: 10px;
            color: white;
            background: var(--primary);
            display: inline-flex;
            align-items: center;
            gap: 9px;
            font-size: 12px;
            font-weight: 800;
            box-shadow: 0 6px 16px rgba(8, 118, 83, .13);
            transition: .2s ease;
        }

        .primary-button:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        .primary-button svg {
            width: 15px;
            height: 15px;
        }

        /* =========================================================
           ACTION CARDS
        ========================================================= */

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 17px;
        }

        .action-card {
            height: 64px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 0 13px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: var(--shadow);
            transition: .2s ease;
            cursor: pointer;
        }

        .action-card:hover {
            border-color: #cbd9d5;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(20, 45, 38, .06);
        }

        .action-icon {
            width: 37px;
            height: 37px;
            border-radius: 10px;
            flex: 0 0 37px;
            display: grid;
            place-items: center;
        }

        .action-icon svg {
            width: 17px;
            height: 17px;
        }

        .action-card:nth-child(1) .action-icon {
            color: var(--primary);
            background: var(--success-bg);
        }

        .action-card:nth-child(2) .action-icon {
            color: var(--purple);
            background: var(--purple-bg);
        }

        .action-card:nth-child(3) .action-icon {
            color: var(--blue);
            background: var(--blue-bg);
        }

        .action-card:nth-child(4) .action-icon {
            color: var(--orange);
            background: var(--orange-bg);
        }

        .action-content {
            min-width: 0;
            flex: 1;
        }

        .action-title {
            font-size: 11.5px;
            font-weight: 850;
            color: #1c2926;
            margin-bottom: 4px;
        }

        .action-description {
            color: #98a4a2;
            font-size: 10px;
        }

        .action-arrow {
            color: #9aa7a4;
            font-size: 16px;
        }

        /* =========================================================
           FILTER BAR
        ========================================================= */

        .filter-panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 11px;
            display: flex;
            gap: 9px;
            align-items: center;
            margin-bottom: 16px;
            box-shadow: var(--shadow);
        }

        .search-box {
            flex: 1;
            min-width: 0;
            height: 39px;
            border: 1px solid #d9e2df;
            border-radius: 10px;
            display: flex;
            align-items: center;
            padding: 0 12px;
            transition: .2s ease;
        }

        .search-box:focus-within {
            border-color: #91b9aa;
            box-shadow: 0 0 0 3px rgba(8, 118, 83, .06);
        }

        .search-box svg {
            width: 15px;
            height: 15px;
            color: #a0aeab;
            flex-shrink: 0;
        }

        .search-box input {
            width: 100%;
            height: 100%;
            padding-left: 9px;
            border: 0;
            outline: none;
            color: #354541;
            font-size: 12px;
            background: transparent;
        }

        .search-box input::placeholder {
            color: #a1afac;
        }

        .filter-select {
            width: 145px;
            height: 39px;
            border: 1px solid #d9e2df;
            border-radius: 10px;
            padding: 0 11px;
            outline: none;
            background: white;
            color: #34433f;
            font-size: 12px;
            cursor: pointer;
        }

        .filter-select:focus {
            border-color: #91b9aa;
        }

        .student-count {
            min-width: 57px;
            color: #859390;
            font-size: 10px;
            font-weight: 700;
            text-align: center;
        }

        /* =========================================================
           TABLE
        ========================================================= */

        .table-wrapper {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .students-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .students-table thead {
            background: #f9fbfa;
        }

        .students-table th {
            height: 43px;
            text-align: left;
            padding: 0 14px;
            color: #81908d;
            font-size: 9.5px;
            font-weight: 850;
            letter-spacing: .04em;
            text-transform: uppercase;
            border-bottom: 1px solid var(--border);
        }

        .students-table td {
            height: 59px;
            padding: 0 14px;
            border-bottom: 1px solid var(--border-light);
            vertical-align: middle;
            color: #43524f;
            font-size: 11.5px;
        }

        .students-table tbody tr {
            transition: background .15s ease;
        }

        .students-table tbody tr:hover {
            background: #fbfdfc;
        }

        .students-table tbody tr:last-child td {
            border-bottom: 0;
        }

        /* Widths */

        .col-student {
            width: 23%;
        }

        .col-matricule {
            width: 11%;
        }

        .col-classe {
            width: 12%;
        }

        .col-school {
            width: 15%;
        }

        .col-responsable {
            width: 16%;
        }

        .col-status {
            width: 16%;
        }

        .col-action {
            width: 7%;
        }

        /* =========================================================
           STUDENT
        ========================================================= */

        .student {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .student-avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #eef5f3;
            color: #4d8172;
            display: grid;
            place-items: center;
            font-size: 10px;
            font-weight: 850;
            flex-shrink: 0;
        }

        .student-name {
            font-size: 11.5px;
            font-weight: 850;
            color: #1d2b27;
            margin-bottom: 4px;
        }

        .student-birth {
            font-size: 9.5px;
            color: #99a5a3;
        }

        .matricule {
            color: #70807c;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 10px;
        }

        .class-main {
            color: #263430;
            font-weight: 850;
            font-size: 11px;
            margin-bottom: 4px;
        }

        .class-secondary {
            color: #99a5a2;
            font-size: 9.5px;
        }

        .school {
            color: #72817e;
            font-size: 10.5px;
        }

        .responsible-name {
            color: #273530;
            font-size: 10.5px;
            font-weight: 850;
            margin-bottom: 4px;
        }

        .responsible-phone {
            color: #96a3a0;
            font-size: 9.5px;
        }

        /* =========================================================
           STATUS
        ========================================================= */

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 25px;
            padding: 0 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 850;
        }

        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }

        .status-inscrit {
            color: var(--success);
            background: var(--success-bg);
        }

        .status-inscrit .status-dot {
            background: #17a66e;
        }

        .status-non-affecte {
            color: var(--danger);
            background: var(--danger-bg);
        }

        .status-non-affecte .status-dot {
            background: #e35a51;
        }

        .status-attente {
            color: var(--warning);
            background: var(--warning-bg);
        }

        .status-attente .status-dot {
            background: #e3a61b;
        }

        /* =========================================================
           VIEW BUTTON
        ========================================================= */

        .view-button {
            width: 33px;
            height: 33px;
            border-radius: 10px;
            background: white;
            border: 1px solid #e1e8e6;
            color: #81908d;
            display: grid;
            place-items: center;
            transition: .2s ease;
        }

        .view-button:hover {
            background: var(--primary-light);
            border-color: #b9d9cd;
            color: var(--primary);
        }

        .view-button svg {
            width: 15px;
            height: 15px;
        }

        /* =========================================================
           FOOTER
        ========================================================= */

        .table-footer {
            height: 50px;
            border-top: 1px solid var(--border-light);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 14px;
        }

        .footer-message {
            color: #8d9b98;
            font-size: 10px;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .page-number {
            width: 29px;
            height: 29px;
            border: 0;
            border-radius: 9px;
            background: var(--primary);
            color: white;
            font-size: 11px;
            font-weight: 800;
        }

        /* =========================================================
           EMPTY STATE
        ========================================================= */

        .empty-state {
            display: none;
            padding: 55px 20px;
            text-align: center;
            color: #899793;
        }

        .empty-state svg {
            width: 35px;
            height: 35px;
            margin-bottom: 10px;
            color: #aebbb7;
        }

        .empty-state h3 {
            color: #43524f;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .empty-state p {
            font-size: 11px;
        }

        /* =========================================================
           MODAL
        ========================================================= */

        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(17, 32, 28, .32);
            backdrop-filter: blur(3px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 1000;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal {
            width: min(450px, 100%);
            background: white;
            border-radius: 16px;
            box-shadow: 0 25px 70px rgba(0, 0, 0, .16);
            overflow: hidden;
            animation: modalIn .2s ease;
        }

        @keyframes modalIn {
            from {
                opacity: 0;
                transform: translateY(10px) scale(.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .modal-header {
            padding: 19px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border-light);
        }

        .modal-title {
            font-size: 16px;
            font-weight: 850;
        }

        .close-modal {
            width: 31px;
            height: 31px;
            border: 0;
            background: #f4f7f6;
            border-radius: 9px;
            color: #71817d;
            display: grid;
            place-items: center;
        }

        .modal-body {
            padding: 20px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-label {
            display: block;
            font-size: 11px;
            font-weight: 800;
            color: #4b5a56;
            margin-bottom: 6px;
        }

        .form-input {
            width: 100%;
            height: 40px;
            border: 1px solid #dce5e2;
            border-radius: 9px;
            padding: 0 11px;
            outline: none;
            font-size: 12px;
        }

        .form-input:focus {
            border-color: #90b8aa;
            box-shadow: 0 0 0 3px rgba(8, 118, 83, .06);
        }

        .modal-footer {
            padding: 14px 20px 20px;
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }

        .secondary-button {
            height: 38px;
            border: 1px solid #dce5e2;
            background: white;
            color: #596864;
            border-radius: 9px;
            padding: 0 14px;
            font-size: 11px;
            font-weight: 800;
        }

        /* =========================================================
           TOAST
        ========================================================= */

        .toast {
            position: fixed;
            right: 25px;
            bottom: 25px;
            background: #182723;
            color: white;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 700;
            box-shadow: 0 12px 30px rgba(0, 0, 0, .15);
            transform: translateY(80px);
            opacity: 0;
            pointer-events: none;
            transition: .25s ease;
            z-index: 2000;
        }

        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        /* =========================================================
           RESPONSIVE
        ========================================================= */

        @media (max-width: 1100px) {
            .container {
                width: min(100% - 35px, 1470px);
            }

            .actions-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .table-wrapper {
                overflow-x: auto;
            }

            .students-table {
                min-width: 1050px;
            }
        }

        @media (max-width: 700px) {
            .topbar {
                padding: 0 15px;
            }

            .school-name {
                font-size: 10px;
            }

            .profile-info,
            .profile-arrow {
                display: none;
            }

            .container {
                width: calc(100% - 24px);
                padding-top: 25px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 18px;
                margin-bottom: 25px;
            }

            .page-title {
                font-size: 24px;
            }

            .actions-grid {
                grid-template-columns: 1fr;
            }

            .filter-panel {
                flex-wrap: wrap;
            }

            .search-box {
                flex-basis: 100%;
            }

            .filter-select {
                flex: 1;
                width: auto;
            }

            .student-count {
                flex: 0 0 auto;
            }
        }

        @media (max-width: 480px) {
            .school-year {
                display: none;
            }

            .page-description {
                font-size: 12px;
                line-height: 1.5;
            }

            .primary-button {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>

<body>

<!-- =============================================================
     HEADER
============================================================= -->

<header class="topbar">

    <div class="school-name">
        ÉCOLE PRIMAIRE AL AMAL
    </div>

    <div class="topbar-right">

        <div class="school-year">
            <span class="online-dot"></span>
            2026–2027
        </div>

        <button class="notification" aria-label="Notifications">

            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="1.8" stroke-linecap="round">
                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                <path d="M10 21h4"/>
            </svg>

        </button>

        <div class="profile">

            <div class="profile-avatar">
                MF
            </div>

            <div class="profile-info">
                <div class="profile-name">
                    Mariama Faye
                </div>

                <div class="profile-role">
                    Administrateur d'établissement
                </div>
            </div>

            <span class="profile-arrow">⌄</span>

        </div>

    </div>

</header>


<!-- =============================================================
     MAIN
============================================================= -->

<main class="container">

    <!-- PAGE HEADER -->

    <section class="page-heading">

        <div class="heading-left">

            <div class="eyebrow">
                Scolarité
            </div>

            <h1 class="page-title">
                Élèves & inscriptions
            </h1>

            <p class="page-description">
                Gérez le dossier de l'élève de son admission jusqu'à sa sortie de l'établissement.
            </p>

        </div>

        <button class="primary-button" id="openRegistration">

            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round">
                <path d="M12 5v14"/>
                <path d="M5 12h14"/>
            </svg>

            Inscrire un élève

        </button>

    </section>


    <!-- =========================================================
         ACTIONS
    ========================================================== -->

    <section class="actions-grid">

        <article class="action-card" data-action="Inscription">

            <div class="action-icon">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor"
                     stroke-width="1.7"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M4 6.5h16"/>
                    <path d="M6 4v5"/>
                    <path d="M18 4v5"/>
                    <rect x="4" y="5" width="16" height="15" rx="2"/>
                    <path d="M8 13h8"/>
                    <path d="M8 16h5"/>

                </svg>

            </div>

            <div class="action-content">

                <div class="action-title">
                    Inscription
                </div>

                <div class="action-description">
                    Créer un nouveau dossier
                </div>

            </div>

            <div class="action-arrow">
                →
            </div>

        </article>


        <article class="action-card" data-action="Réinscription">

            <div class="action-icon">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor"
                     stroke-width="1.7"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <rect x="6" y="3" width="12" height="18" rx="2"/>
                    <path d="M9 7h6"/>
                    <path d="M9 11h6"/>
                    <path d="M9 15h4"/>

                </svg>

            </div>

            <div class="action-content">

                <div class="action-title">
                    Réinscription
                </div>

                <div class="action-description">
                    Passage à la nouvelle année
                </div>

            </div>

            <div class="action-arrow">
                →
            </div>

        </article>


        <article class="action-card" data-action="Transfert entrant">

            <div class="action-icon">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M12 3v14"/>
                    <path d="m7 12 5 5 5-5"/>
                    <path d="M5 21h14"/>

                </svg>

            </div>

            <div class="action-content">

                <div class="action-title">
                    Transfert entrant
                </div>

                <div class="action-description">
                    Élève venant d'une autre école
                </div>

            </div>

            <div class="action-arrow">
                →
            </div>

        </article>


        <article class="action-card" data-action="Transfert sortant">

            <div class="action-icon">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M12 21V7"/>
                    <path d="m7 12 5-5 5 5"/>
                    <path d="M5 3h14"/>

                </svg>

            </div>

            <div class="action-content">

                <div class="action-title">
                    Transfert sortant
                </div>

                <div class="action-description">
                    Archiver un départ
                </div>

            </div>

            <div class="action-arrow">
                →
            </div>

        </article>

    </section>


    <!-- =========================================================
         FILTERS
    ========================================================== -->

    <section class="filter-panel">

        <div class="search-box">

            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round">

                <circle cx="11" cy="11" r="7"/>
                <path d="m20 20-4-4"/>

            </svg>

            <input
                type="search"
                id="searchInput"
                placeholder="Nom, matricule ou responsable..."
                autocomplete="off"
            >

        </div>


        <select class="filter-select" id="classFilter">

            <option value="all">
                Toutes les classes
            </option>

            <option value="cm2">
                CM2
            </option>

            <option value="cp">
                CP
            </option>

            <option value="ci">
                CI
            </option>

        </select>


        <select class="filter-select" id="statusFilter">

            <option value="all">
                Tous les statuts
            </option>

            <option value="inscrit">
                Inscrit
            </option>

            <option value="non-affecte">
                Non affecté
            </option>

            <option value="attente">
                En attente
            </option>

        </select>


        <div class="student-count" id="studentCount">
            5 élève(s)
        </div>

    </section>


    <!-- =========================================================
         STUDENTS TABLE
    ========================================================== -->

    <section class="table-wrapper">

        <table class="students-table">

            <thead>

                <tr>

                    <th class="col-student">
                        Élève
                    </th>

                    <th class="col-matricule">
                        Matricule
                    </th>

                    <th class="col-classe">
                        Classe
                    </th>

                    <th class="col-school">
                        Établissement
                    </th>

                    <th class="col-responsable">
                        Responsable
                    </th>

                    <th class="col-status">
                        Statut
                    </th>

                    <th class="col-action"></th>

                </tr>

            </thead>

            <tbody id="studentsBody">


                <!-- AWA FALL -->

                <tr
                    class="student-row"
                    data-name="Awa Fall"
                    data-matricule="JE-26001"
                    data-responsable="Marième Fall"
                    data-class="cm2"
                    data-status="inscrit"
                >

                    <td>

                        <div class="student">

                            <div class="student-avatar">
                                AF
                            </div>

                            <div>
                                <div class="student-name">
                                    Awa Fall
                                </div>

                                <div class="student-birth">
                                    Né(e) le 2014-05-18
                                </div>
                            </div>

                        </div>

                    </td>

                    <td>
                        <span class="matricule">
                            JE-26001
                        </span>
                    </td>

                    <td>

                        <div class="class-main">
                            CM2 A
                        </div>

                        <div class="class-secondary">
                            CM2
                        </div>

                    </td>

                    <td>
                        <span class="school">
                            Primaire Al Amal
                        </span>
                    </td>

                    <td>

                        <div class="responsible-name">
                            Marième Fall
                        </div>

                        <div class="responsible-phone">
                            +221 77 420 18 04
                        </div>

                    </td>

                    <td>

                        <span class="status-badge status-inscrit">

                            <span class="status-dot"></span>

                            Inscrit

                        </span>

                    </td>

                    <td>

                        <button
                            class="view-button"
                            data-student="Awa Fall"
                            aria-label="Voir Awa Fall"
                        >

                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/>
                                <circle cx="12" cy="12" r="2.5"/>

                            </svg>

                        </button>

                    </td>

                </tr>


                <!-- MARIAMA BA -->

                <tr
                    class="student-row"
                    data-name="Mariama Ba"
                    data-matricule="JE-26007"
                    data-responsable="Khadidiatou Sy"
                    data-class="cm2"
                    data-status="inscrit"
                >

                    <td>

                        <div class="student">

                            <div class="student-avatar">
                                MB
                            </div>

                            <div>

                                <div class="student-name">
                                    Mariama Ba
                                </div>

                                <div class="student-birth">
                                    Né(e) le 2014-05-30
                                </div>

                            </div>

                        </div>

                    </td>

                    <td>
                        <span class="matricule">
                            JE-26007
                        </span>
                    </td>

                    <td>

                        <div class="class-main">
                            CM2 A
                        </div>

                        <div class="class-secondary">
                            CM2
                        </div>

                    </td>

                    <td>
                        <span class="school">
                            Primaire Al Amal
                        </span>
                    </td>

                    <td>

                        <div class="responsible-name">
                            Khadidiatou Sy
                        </div>

                        <div class="responsible-phone">
                            +221 70 456 78 90
                        </div>

                    </td>

                    <td>

                        <span class="status-badge status-inscrit">

                            <span class="status-dot"></span>

                            Inscrit

                        </span>

                    </td>

                    <td>

                        <button
                            class="view-button"
                            data-student="Mariama Ba"
                            aria-label="Voir Mariama Ba"
                        >

                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/>
                                <circle cx="12" cy="12" r="2.5"/>

                            </svg>

                        </button>

                    </td>

                </tr>


                <!-- CHEIKH TIDIANE -->

                <tr
                    class="student-row"
                    data-name="Cheikh Tidiane"
                    data-matricule="JE-26008"
                    data-responsable="Ibrahima Tidiane"
                    data-class="cp"
                    data-status="inscrit"
                >

                    <td>

                        <div class="student">

                            <div class="student-avatar">
                                CT
                            </div>

                            <div>

                                <div class="student-name">
                                    Cheikh Tidiane
                                </div>

                                <div class="student-birth">
                                    Né(e) le 2018-02-15
                                </div>

                            </div>

                        </div>

                    </td>

                    <td>
                        <span class="matricule">
                            JE-26008
                        </span>
                    </td>

                    <td>

                        <div class="class-main">
                            CP A
                        </div>

                        <div class="class-secondary">
                            CP
                        </div>

                    </td>

                    <td>
                        <span class="school">
                            Primaire Al Amal
                        </span>
                    </td>

                    <td>

                        <div class="responsible-name">
                            Ibrahima Tidiane
                        </div>

                        <div class="responsible-phone">
                            +221 77 999 88 77
                        </div>

                    </td>

                    <td>

                        <span class="status-badge status-inscrit">

                            <span class="status-dot"></span>

                            Inscrit

                        </span>

                    </td>

                    <td>

                        <button
                            class="view-button"
                            data-student="Cheikh Tidiane"
                            aria-label="Voir Cheikh Tidiane"
                        >

                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/>
                                <circle cx="12" cy="12" r="2.5"/>

                            </svg>

                        </button>

                    </td>

                </tr>


                <!-- MOUHAMED DIOP -->

                <tr
                    class="student-row"
                    data-name="Mouhamed Diop"
                    data-matricule="JE-26011"
                    data-responsable="Babacar Diop"
                    data-class="ci"
                    data-status="non-affecte"
                >

                    <td>

                        <div class="student">

                            <div class="student-avatar">
                                MD
                            </div>

                            <div>

                                <div class="student-name">
                                    Mouhamed Diop
                                </div>

                                <div class="student-birth">
                                    Né(e) le 2019-03-10
                                </div>

                            </div>

                        </div>

                    </td>

                    <td>
                        <span class="matricule">
                            JE-26011
                        </span>
                    </td>

                    <td>

                        <div class="class-main">
                            Non affecté
                        </div>

                        <div class="class-secondary">
                            CI
                        </div>

                    </td>

                    <td>
                        <span class="school">
                            Primaire Al Amal
                        </span>
                    </td>

                    <td>

                        <div class="responsible-name">
                            Babacar Diop
                        </div>

                        <div class="responsible-phone">
                            +221 77 333 22 11
                        </div>

                    </td>

                    <td>

                        <span class="status-badge status-non-affecte">

                            <span class="status-dot"></span>

                            Non affecté

                        </span>

                    </td>

                    <td>

                        <button
                            class="view-button"
                            data-student="Mouhamed Diop"
                            aria-label="Voir Mouhamed Diop"
                        >

                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/>
                                <circle cx="12" cy="12" r="2.5"/>

                            </svg>

                        </button>

                    </td>

                </tr>


                <!-- AÏSSATOU NDIAYE -->

                <tr
                    class="student-row"
                    data-name="Aïssatou Ndiaye"
                    data-matricule="JE-26012"
                    data-responsable="Saliou Ndiaye"
                    data-class="ci"
                    data-status="attente"
                >

                    <td>

                        <div class="student">

                            <div class="student-avatar">
                                AN
                            </div>

                            <div>

                                <div class="student-name">
                                    Aïssatou Ndiaye
                                </div>

                                <div class="student-birth">
                                    Né(e) le 2019-07-22
                                </div>

                            </div>

                        </div>

                    </td>

                    <td>
                        <span class="matricule">
                            JE-26012
                        </span>
                    </td>

                    <td>

                        <div class="class-main">
                            Non affecté
                        </div>

                        <div class="class-secondary">
                            CI
                        </div>

                    </td>

                    <td>
                        <span class="school">
                            Primaire Al Amal
                        </span>
                    </td>

                    <td>

                        <div class="responsible-name">
                            Saliou Ndiaye
                        </div>

                        <div class="responsible-phone">
                            +221 78 444 33 22
                        </div>

                    </td>

                    <td>

                        <span class="status-badge status-attente">

                            <span class="status-dot"></span>

                            En attente

                        </span>

                    </td>

                    <td>

                        <button
                            class="view-button"
                            data-student="Aïssatou Ndiaye"
                            aria-label="Voir Aïssatou Ndiaye"
                        >

                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/>
                                <circle cx="12" cy="12" r="2.5"/>

                            </svg>

                        </button>

                    </td>

                </tr>

            </tbody>

        </table>


        <!-- EMPTY STATE -->

        <div class="empty-state" id="emptyState">

            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor"
                 stroke-width="1.7"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <circle cx="11" cy="11" r="7"/>
                <path d="m20 20-4-4"/>

            </svg>

            <h3>
                Aucun élève trouvé
            </h3>

            <p>
                Modifiez votre recherche ou vos filtres.
            </p>

        </div>


        <!-- TABLE FOOTER -->

        <footer class="table-footer">

            <div class="footer-message">
                Dossiers synchronisés et sauvegardés
            </div>

            <div class="pagination">

                <button class="page-number">
                    1
                </button>

            </div>

        </footer>

    </section>

</main>


<!-- =============================================================
     MODAL INSCRIPTION
============================================================= -->

<div class="modal-overlay" id="registrationModal">

    <div class="modal">

        <div class="modal-header">

            <h2 class="modal-title">
                Inscrire un élève
            </h2>

            <button class="close-modal" id="closeRegistration">
                ✕
            </button>

        </div>

        <form id="registrationForm">

            <div class="modal-body">

                <div class="form-group">

                    <label class="form-label">
                        Nom complet
                    </label>

                    <input
                        class="form-input"
                        type="text"
                        id="studentName"
                        placeholder="Ex : Fatou Diop"
                        required
                    >

                </div>

                <div class="form-group">

                    <label class="form-label">
                        Responsable
                    </label>

                    <input
                        class="form-input"
                        type="text"
                        id="responsibleName"
                        placeholder="Ex : Amadou Diop"
                        required
                    >

                </div>

            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="secondary-button"
                    id="cancelRegistration"
                >
                    Annuler
                </button>

                <button
                    type="submit"
                    class="primary-button"
                >
                    Ajouter l'élève
                </button>

            </div>

        </form>

    </div>

</div>


<!-- =============================================================
     TOAST
============================================================= -->

<div class="toast" id="toast"></div>


<!-- =============================================================
     JAVASCRIPT
============================================================= -->

<script>

    "use strict";

    /* =========================================================
       DOM
    ========================================================== */

    const searchInput = document.getElementById("searchInput");
    const classFilter = document.getElementById("classFilter");
    const statusFilter = document.getElementById("statusFilter");

    const studentsBody = document.getElementById("studentsBody");
    const studentCount = document.getElementById("studentCount");
    const emptyState = document.getElementById("emptyState");

    const registrationModal =
        document.getElementById("registrationModal");

    const openRegistration =
        document.getElementById("openRegistration");

    const closeRegistration =
        document.getElementById("closeRegistration");

    const cancelRegistration =
        document.getElementById("cancelRegistration");

    const registrationForm =
        document.getElementById("registrationForm");

    const toast =
        document.getElementById("toast");


    /* =========================================================
       HELPERS
    ========================================================== */

    function normalize(value) {

        return value
            .toLowerCase()
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "");

    }


    function showToast(message) {

        toast.textContent = message;
        toast.classList.add("show");

        setTimeout(() => {

            toast.classList.remove("show");

        }, 2500);

    }


    /* =========================================================
       FILTER STUDENTS
    ========================================================== */

    function filterStudents() {

        const search =
            normalize(searchInput.value.trim());

        const selectedClass =
            classFilter.value;

        const selectedStatus =
            statusFilter.value;

        const rows =
            [...document.querySelectorAll(".student-row")];

        let visibleRows = 0;

        rows.forEach(row => {

            const name =
                normalize(row.dataset.name);

            const matricule =
                normalize(row.dataset.matricule);

            const responsable =
                normalize(row.dataset.responsable);

            const studentClass =
                row.dataset.class;

            const studentStatus =
                row.dataset.status;


            const matchesSearch =
                !search ||
                name.includes(search) ||
                matricule.includes(search) ||
                responsable.includes(search);


            const matchesClass =
                selectedClass === "all" ||
                studentClass === selectedClass;


            const matchesStatus =
                selectedStatus === "all" ||
                studentStatus === selectedStatus;


            const visible =
                matchesSearch &&
                matchesClass &&
                matchesStatus;


            row.style.display =
                visible ? "" : "none";


            if (visible) {
                visibleRows++;
            }

        });


        studentCount.textContent =
            `${visibleRows} élève(s)`;


        if (visibleRows === 0) {

            emptyState.style.display = "block";

        } else {

            emptyState.style.display = "none";

        }

    }


    /* =========================================================
       EVENTS FILTER
    ========================================================== */

    searchInput.addEventListener(
        "input",
        filterStudents
    );

    classFilter.addEventListener(
        "change",
        filterStudents
    );

    statusFilter.addEventListener(
        "change",
        filterStudents
    );


    /* =========================================================
       ACTION CARDS
    ========================================================== */

    document
        .querySelectorAll(".action-card")
        .forEach(card => {

            card.addEventListener("click", () => {

                const action =
                    card.dataset.action;

                showToast(`${action} sélectionnée`);

            });

        });


    /* =========================================================
       VIEW STUDENT
    ========================================================== */

    document
        .querySelectorAll(".view-button")
        .forEach(button => {

            button.addEventListener("click", () => {

                const student =
                    button.dataset.student;

                showToast(`Ouverture du dossier de ${student}`);

            });

        });


    /* =========================================================
       MODAL
    ========================================================== */

    function openModal() {

        registrationModal.classList.add("active");

        document
            .getElementById("studentName")
            .focus();

    }


    function closeModal() {

        registrationModal.classList.remove("active");

        registrationForm.reset();

    }


    openRegistration.addEventListener(
        "click",
        openModal
    );

    closeRegistration.addEventListener(
        "click",
        closeModal
    );

    cancelRegistration.addEventListener(
        "click",
        closeModal
    );


    /* =========================================================
       CLOSE MODAL OUTSIDE
    ========================================================== */

    registrationModal.addEventListener(
        "click",
        event => {

            if (
                event.target === registrationModal
            ) {
                closeModal();
            }

        }
    );


    /* =========================================================
       ESCAPE
    ========================================================== */

    document.addEventListener(
        "keydown",
        event => {

            if (
                event.key === "Escape" &&
                registrationModal.classList.contains("active")
            ) {

                closeModal();

            }

        }
    );


    /* =========================================================
       REGISTRATION FORM
    ========================================================== */

    registrationForm.addEventListener(
        "submit",
        event => {

            event.preventDefault();

            const studentName =
                document
                    .getElementById("studentName")
                    .value
                    .trim();

            if (!studentName) {
                return;
            }

            closeModal();

            showToast(
                `${studentName} a été ajouté au dossier`
            );

        }
    );


    /* =========================================================
       NOTIFICATION
    ========================================================== */

    document
        .querySelector(".notification")
        .addEventListener("click", () => {

            showToast("Aucune nouvelle notification");

        });


    /* =========================================================
       INITIALISATION
    ========================================================== */

    filterStudents();

</script>

</body>
</html>