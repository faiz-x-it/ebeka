<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>E-BK — @yield('title', 'Sistem Bimbingan Konseling Online')</title>
  <link
    href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=sans-serif:wght@300..700&family=Nunito:wght@200..1000&display=swap"
    rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
  <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
  <style>
    :root {
      --teal: #0d7c66;
      --teal-light: #1aab8a;
      --teal-dark: #085e4d;
      --cream: #f7f3ee;
      --cream-dark: #ede7dc;
      --charcoal: #1c2b2b;
      --slate: #3d5454;
      --muted: #7a9090;
      --gold: #c8923a;
      --gold-light: #e8b86d;
      --danger: #c0392b;
      --sidebar-w: 260px;
      --radius: 14px;
      --radius-sm: 8px;
      --shadow: 0 4px 24px rgba(13, 124, 102, 0.10);
      --shadow-md: 0 8px 40px rgba(13, 124, 102, 0.15);
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0
    }

    body {
      font-family: 'sans-serif', 'Nunito', sans-serif;
      background: var(--cream);
      color: var(--charcoal);
      min-height: 100vh;
      overflow-x: hidden
    }

    .overflow-hidden {
      overflow: hidden
    }

    .topbar {
      position: fixed;
      top: 0;
      left: var(--sidebar-w);
      right: 0;
      height: 64px;
      background: #fff;
      border-bottom: 1px solid var(--cream-dark);
      display: flex;
      align-items: center;
      padding: 0 28px;
      gap: 16px;
      z-index: 100;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04)
    }

    .topbar-title {
      font-family: 'sans-serif;
 font-size: 20px;
      color: var(--charcoal);
      flex: 1
    }

    .topbar-title span {
      color: var(--teal)
    }

    .topbar-user {
      display: flex;
      align-items: center;
      gap: 10px
    }

    .topbar-avatar {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--teal), var(--teal-light));
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 13px;
      font-weight: 700
    }

    .topbar-username {
      font-size: 14px;
      font-weight: 600;
      color: var(--slate)
    }

    .topbar-role {
      font-size: 11px;
      color: var(--muted)
    }

    .notif-btn {
      position: relative;
      width: 36px;
      height: 36px;
      background: var(--cream);
      border: none;
      border-radius: 50%;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--slate);
      font-size: 16px;
      transition: background .2s
    }

    .notif-btn:hover {
      background: var(--cream-dark)
    }

    .notif-badge {
      position: absolute;
      top: -2px;
      right: -2px;
      background: var(--danger);
      color: #fff;
      border-radius: 50%;
      width: 17px;
      height: 17px;
      font-size: 10px;
      font-weight: 700;
      display: flex;
      align-items: center;
      justify-content: center;
      display: none
    }

    .notif-badge.show {
      display: flex
    }

    .notif-dropdown {
      position: absolute;
      top: 50px;
      right: 0;
      width: 320px;
      background: #fff;
      border-radius: var(--radius);
      box-shadow: var(--shadow-md);
      border: 1px solid var(--cream-dark);
      display: none;
      z-index: 500;
      overflow: hidden
    }

    .notif-dropdown.open {
      display: block
    }

    .notif-header {
      padding: 14px 16px;
      border-bottom: 1px solid var(--cream-dark);
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-weight: 700;
      font-size: 14px
    }

    .notif-item {
      padding: 12px 16px;
      border-bottom: 1px solid var(--cream-dark);
      font-size: 13px;
      cursor: pointer;
      transition: background .15s
    }

    .notif-item:hover {
      background: var(--cream)
    }

    .notif-item.unread {
      background: rgba(13, 124, 102, 0.04);
      border-left: 3px solid var(--teal)
    }

    .notif-item h5 {
      font-weight: 600;
      color: var(--charcoal);
      margin-bottom: 2px
    }

    .notif-item p {
      color: var(--muted);
      line-height: 1.4
    }

    .notif-empty {
      padding: 24px;
      text-align: center;
      color: var(--muted);
      font-size: 13px
    }

    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: var(--sidebar-w);
      height: 100vh;
      background: var(--charcoal);
      display: flex;
      flex-direction: column;
      z-index: 200;
      overflow: hidden;
      transition: transform .3s ease
    }

    .sidebar-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.4);
      backdrop-filter: blur(2px);
      z-index: 150;
      display: none;
      animation: fadeIn .2s ease
    }

    .sidebar-overlay.open {
      display: block
    }

    @keyframes fadeIn {
      from {
        opacity: 0
      }

      to {
        opacity: 1
      }
    }

    .sidebar-brand {
      padding: 24px 20px 20px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.08)
    }

    .sidebar-brand-logo {
      display: flex;
      align-items: center;
      gap: 12px
    }

    .sidebar-brand-logo .icon {
      width: 40px;
      height: 40px;
      background: linear-gradient(135deg, var(--teal), var(--teal-light));
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center
    }

    .sidebar-brand-logo .icon i {
      color: #fff;
      font-size: 18px
    }

    .sidebar-brand-logo .text h3 {
      font-family: 'sans-serif;
 color: #fff;
      font-size: 18px;
      line-height: 1.2
    }

    .sidebar-brand-logo .text p {
      color: rgba(255, 255, 255, 0.4);
      font-size: 10px;
      letter-spacing: 1px;
      text-transform: uppercase;
      margin-top: 1px
    }

    .sidebar-nav {
      flex: 1;
      overflow-y: auto;
      padding: 16px 12px
    }

    .sidebar-nav::-webkit-scrollbar {
      width: 0
    }

    .nav-section-label {
      font-size: 10px;
      font-weight: 600;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: rgba(255, 255, 255, 0.3);
      padding: 12px 8px 6px
    }

    .nav-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 10px 12px;
      border-radius: var(--radius-sm);
      cursor: pointer;
      transition: all .2s;
      color: rgba(255, 255, 255, 0.6);
      font-size: 14px;
      font-weight: 500;
      margin-bottom: 2px;
      text-decoration: none
    }

    .nav-item i {
      width: 20px;
      text-align: center;
      font-size: 16px
    }

    .nav-item:hover {
      background: rgba(255, 255, 255, 0.06);
      color: rgba(255, 255, 255, 0.9)
    }

    .nav-item.active {
      background: var(--teal);
      color: #fff;
      box-shadow: 0 4px 12px rgba(13, 124, 102, 0.4)
    }

    /* Dropdown Sidebar */
    .nav-dropdown {
      margin-bottom: 2px;
    }
    .nav-dropdown-content {
      padding-left: 14px;
      overflow: hidden;
      transition: all 0.3s ease;
    }
    .nav-subitem {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 8px 12px;
      border-radius: var(--radius-sm);
      color: rgba(255, 255, 255, 0.5);
      font-size: 13px;
      text-decoration: none;
      margin-bottom: 1px;
      transition: all 0.2s;
    }
    .nav-subitem:hover {
      background: rgba(255, 255, 255, 0.04);
      color: rgba(255, 255, 255, 0.8);
    }
    .nav-subitem.active {
      color: #fff;
      background: rgba(255, 255, 255, 0.08);
      font-weight: 600;
    }
    .nav-item.has-dropdown i.fa-chevron-down {
      font-size: 10px;
      margin-left: auto;
      transition: transform 0.3s;
    }
    .nav-item.has-dropdown.open i.fa-chevron-down {
      transform: rotate(180deg);
    }

    .nav-item .badge {
      margin-left: auto;
      background: var(--gold);
      color: #fff;
      font-size: 10px;
      padding: 2px 7px;
      border-radius: 100px;
      font-weight: 700
    }

    .sidebar-footer {
      padding: 16px 12px;
      border-top: 1px solid rgba(255, 255, 255, 0.08)
    }

    .sidebar-logout {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 12px;
      border-radius: var(--radius-sm);
      cursor: pointer;
      color: rgba(255, 255, 255, 0.5);
      font-size: 14px;
      transition: all .2s;
      border: none;
      background: none;
      width: 100%
    }

    .sidebar-logout:hover {
      background: rgba(220, 38, 38, 0.15);
      color: #f87171
    }

    .main-content {
      margin-left: var(--sidebar-w);
      margin-top: 64px;
      padding: 32px;
      min-height: calc(100vh - 64px)
    }

    .card {
      background: #fff;
      border-radius: var(--radius);
      padding: 24px;
      box-shadow: var(--shadow)
    }

    .card-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 20px;
      flex-wrap: wrap;
      gap: 10px
    }

    .card-title {
      font-weight: 700;
      font-size: 15px;
      color: var(--charcoal)
    }

    .card-subtitle {
      font-size: 13px;
      color: var(--muted);
      margin-top: 2px
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 16px;
      margin-bottom: 24px
    }

    .stat-card {
      background: #fff;
      border-radius: var(--radius);
      padding: 22px;
      box-shadow: var(--shadow);
      display: flex;
      align-items: center;
      gap: 16px;
      position: relative;
      overflow: hidden;
      transition: transform .2s
    }

    .stat-card:hover {
      transform: translateY(-2px)
    }

    .stat-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 4px;
      height: 100%;
      background: var(--teal)
    }

    .stat-card.gold::before {
      background: var(--gold)
    }

    .stat-card.danger::before {
      background: var(--danger)
    }

    .stat-card.slate::before {
      background: var(--slate)
    }

    .stat-icon {
      width: 48px;
      height: 48px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      background: rgba(13, 124, 102, 0.1);
      color: var(--teal);
      flex-shrink: 0
    }

    .stat-card.gold .stat-icon {
      background: rgba(200, 146, 58, 0.1);
      color: var(--gold)
    }

    .stat-card.danger .stat-icon {
      background: rgba(192, 57, 43, 0.1);
      color: var(--danger)
    }

    .stat-card.slate .stat-icon {
      background: rgba(61, 84, 84, 0.1);
      color: var(--slate)
    }

    .stat-info h3 {
      font-size: 26px;
      font-weight: 700;
      color: var(--charcoal);
      line-height: 1
    }

    .stat-info p {
      font-size: 12px;
      color: var(--muted);
      margin-top: 4px
    }

    .btn {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 9px 18px;
      border-radius: var(--radius-sm);
      font-size: 13px;
      font-weight: 600;
      font-family: inherit;
      cursor: pointer;
      border: none;
      transition: all .2s;
      text-decoration: none
    }

    .btn-primary {
      background: var(--teal);
      color: #fff
    }

    .btn-primary:hover {
      background: var(--teal-dark)
    }

    .btn-secondary {
      background: var(--cream);
      color: var(--slate);
      border: 1px solid var(--cream-dark)
    }

    .btn-secondary:hover {
      background: var(--cream-dark)
    }

    .btn-danger {
      background: rgba(192, 57, 43, 0.1);
      color: var(--danger)
    }

    .btn-danger:hover {
      background: rgba(192, 57, 43, 0.2)
    }

    .btn-gold {
      background: var(--gold);
      color: #fff
    }

    .btn-sm {
      padding: 6px 12px;
      font-size: 12px
    }

    table {
      width: 100%;
      border-collapse: collapse
    }

    .table-wrap {
      overflow-x: auto
    }

    thead tr {
      border-bottom: 2px solid var(--cream-dark)
    }

    th {
      text-align: left;
      padding: 10px 14px;
      font-size: 12px;
      font-weight: 700;
      color: var(--muted);
      text-transform: uppercase;
      letter-spacing: .5px
    }

    tbody tr {
      border-bottom: 1px solid var(--cream-dark);
      transition: background .15s
    }

    tbody tr:hover {
      background: var(--cream)
    }

    td {
      padding: 13px 14px;
      font-size: 14px;
      color: var(--charcoal)
    }

    .badge {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      padding: 3px 10px;
      border-radius: 100px;
      font-size: 11px;
      font-weight: 700
    }

    .badge-success {
      background: rgba(13, 124, 102, 0.1);
      color: var(--teal)
    }

    .badge-warning {
      background: rgba(200, 146, 58, 0.12);
      color: #9a6a1a
    }

    .badge-danger {
      background: rgba(192, 57, 43, 0.1);
      color: var(--danger)
    }

    .badge-info {
      background: rgba(61, 84, 84, 0.1);
      color: var(--slate)
    }

    .ticket-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
      gap: 16px
    }

    .ticket-card {
      background: #fff;
      border-radius: var(--radius);
      padding: 20px;
      box-shadow: var(--shadow);
      border-left: 4px solid var(--teal);
      transition: transform .2s, box-shadow .2s
    }

    .ticket-card:hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow-md)
    }

    .ticket-card.menunggu {
      border-left-color: var(--gold)
    }

    .ticket-card.selesai {
      border-left-color: var(--muted)
    }

    .ticket-card.diproses {
      border-left-color: var(--teal)
    }

    .ticket-meta {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 10px
    }

    .ticket-id {
      font-size: 11px;
      font-weight: 700;
      color: var(--muted);
      letter-spacing: .5px
    }

    .ticket-title {
      font-weight: 700;
      font-size: 15px;
      color: var(--charcoal);
      margin-bottom: 6px
    }

    .ticket-desc {
      font-size: 13px;
      color: var(--muted);
      line-height: 1.5;
      margin-bottom: 14px;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden
    }

    .ticket-footer {
      display: flex;
      align-items: center;
      justify-content: space-between
    }

    .ticket-guru {
      display: flex;
      align-items: center;
      gap: 7px
    }

    .ticket-guru-avatar {
      width: 26px;
      height: 26px;
      border-radius: 50%;
      background: var(--teal);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 10px;
      font-weight: 700
    }

    .ticket-guru-name {
      font-size: 12px;
      font-weight: 600;
      color: var(--slate)
    }

    .chat-layout {
      display: grid;
      grid-template-columns: 280px 1fr;
      gap: 0;
      height: calc(100vh - 170px);
      background: #fff;
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      overflow: hidden
    }

    .chat-list {
      border-right: 1px solid var(--cream-dark);
      overflow-y: auto
    }

    .chat-list-header {
      padding: 16px;
      border-bottom: 1px solid var(--cream-dark);
      font-weight: 700;
      font-size: 14px;
      color: var(--charcoal)
    }

    .chat-item {
      padding: 14px 16px;
      border-bottom: 1px solid var(--cream-dark);
      cursor: pointer;
      transition: background .15s;
      display: flex;
      align-items: center;
      gap: 12px
    }

    .chat-item:hover,
    .chat-item.active {
      background: rgba(13, 124, 102, 0.05)
    }

    .chat-item.active {
      border-left: 3px solid var(--teal)
    }

    .chat-item-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--teal), var(--teal-light));
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 14px;
      font-weight: 700;
      flex-shrink: 0
    }

    .chat-item-info h4 {
      font-size: 14px;
      font-weight: 600;
      color: var(--charcoal)
    }

    .chat-item-info p {
      font-size: 12px;
      color: var(--muted);
      margin-top: 2px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 160px
    }

    .chat-area {
      display: flex;
      flex-direction: column;
      overflow: hidden
    }

    .chat-header {
      padding: 16px 20px;
      border-bottom: 1px solid var(--cream-dark);
      display: flex;
      align-items: center;
      gap: 12px;
      flex-shrink: 0
    }

    .chat-header h3 {
      font-weight: 700;
      font-size: 15px;
      color: var(--charcoal)
    }

    .chat-header p {
      font-size: 12px;
      color: var(--muted)
    }

    .chat-messages {
      flex: 1;
      overflow-y: auto;
      padding: 20px;
      display: flex;
      flex-direction: column;
      gap: 14px;
      background: var(--cream)
    }

    .msg {
      display: flex;
      gap: 10px;
      max-width: 70%
    }

    .msg.sent {
      align-self: flex-end;
      flex-direction: row-reverse
    }

    .msg-bubble {
      padding: 12px 16px;
      border-radius: 16px;
      font-size: 14px;
      line-height: 1.5
    }

    .msg.received .msg-bubble {
      background: #fff;
      color: var(--charcoal);
      border-radius: 4px 16px 16px 16px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06)
    }

    .msg.sent .msg-bubble {
      background: var(--teal);
      color: #fff;
      border-radius: 16px 4px 16px 16px
    }

    .msg-avatar {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      background: var(--slate);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 11px;
      font-weight: 700;
      flex-shrink: 0;
      align-self: flex-end
    }

    .msg.sent .msg-avatar {
      background: var(--teal-dark)
    }

    .msg-time {
      font-size: 10px;
      color: var(--muted);
      margin-top: 4px;
      text-align: right
    }

    .msg.received .msg-time {
      text-align: left
    }

    .chat-input {
      padding: 16px 20px;
      border-top: 1px solid var(--cream-dark);
      display: flex;
      gap: 10px;
      flex-shrink: 0
    }

    .chat-input input {
      flex: 1;
      padding: 11px 16px;
      border: 2px solid var(--cream-dark);
      border-radius: 100px;
      font-size: 14px;
      font-family: inherit;
      background: var(--cream);
      color: var(--charcoal)
    }

    .chat-input input:focus {
      outline: none;
      border-color: var(--teal);
      background: #fff
    }

    .chat-input .btn-send {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      background: var(--teal);
      border: none;
      color: #fff;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      flex-shrink: 0
    }

    .catatan-grid {
      display: grid;
      gap: 12px
    }

    .catatan-item {
      background: #fff;
      border-radius: var(--radius);
      padding: 20px;
      box-shadow: var(--shadow);
      display: grid;
      grid-template-columns: auto 1fr auto;
      gap: 16px;
      align-items: start;
      border-left: 4px solid var(--teal)
    }

    .catatan-date {
      background: var(--teal);
      color: #fff;
      border-radius: var(--radius-sm);
      padding: 8px 12px;
      text-align: center;
      min-width: 56px
    }

    .catatan-date .day {
      font-size: 22px;
      font-weight: 700;
      line-height: 1
    }

    .catatan-date .month {
      font-size: 10px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: .5px;
      opacity: .85
    }

    .catatan-content h4 {
      font-weight: 700;
      font-size: 15px;
      color: var(--charcoal)
    }

    .catatan-content .siswa {
      font-size: 13px;
      color: var(--teal);
      font-weight: 600;
      margin: 2px 0 8px
    }

    .catatan-content p {
      font-size: 13px;
      color: var(--muted);
      line-height: 1.5
    }

    .catatan-label {
      font-size: 10px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .5px;
      color: var(--muted);
      margin-top: 10px
    }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px
    }

    .field-group {
      margin-bottom: 16px
    }

    .field-group label {
      display: block;
      font-size: 13px;
      font-weight: 600;
      color: var(--slate);
      margin-bottom: 7px
    }

    .field-group input,
    .field-group select,
    .field-group textarea {
      width: 100%;
      padding: 11px 14px;
      border: 2px solid var(--cream-dark);
      border-radius: var(--radius-sm);
      font-size: 14px;
      font-family: inherit;
      color: var(--charcoal);
      background: #fff;
      transition: border .2s
    }

    .field-group textarea {
      min-height: 100px;
      resize: vertical;
      line-height: 1.5
    }

    .field-group input:focus,
    .field-group select:focus,
    .field-group textarea:focus {
      outline: none;
      border-color: var(--teal)
    }

    .modal-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(28, 43, 43, 0.5);
      backdrop-filter: blur(4px);
      z-index: 500;
      align-items: center;
      justify-content: center
    }

    .modal-overlay.open {
      display: flex
    }

    .modal {
      background: #fff;
      border-radius: var(--radius);
      padding: 32px;
      width: 100%;
      max-width: 520px;
      box-shadow: 0 24px 80px rgba(0, 0, 0, 0.2);
      animation: modalIn .25s ease
    }

    @keyframes modalIn {
      from {
        opacity: 0;
        transform: translateY(20px)
      }

      to {
        opacity: 1;
        transform: translateY(0)
      }
    }

    .modal-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 24px
    }

    .modal-header h3 {
      font-family: 'sans-serif;
 font-size: 22px
    }

    .modal-close {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      background: var(--cream);
      border: none;
      cursor: pointer;
      font-size: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--muted)
    }

    .modal-footer {
      display: flex;
      gap: 10px;
      justify-content: flex-end;
      margin-top: 24px;
      padding-top: 20px;
      border-top: 1px solid var(--cream-dark)
    }

    .profile-hero {
      background: linear-gradient(135deg, var(--teal-dark), var(--teal));
      border-radius: var(--radius);
      padding: 32px;
      display: flex;
      align-items: center;
      gap: 24px;
      margin-bottom: 24px
    }

    .profile-hero-avatar {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.2);
      border: 3px solid rgba(255, 255, 255, 0.4);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 28px;
      font-weight: 700;
      color: #fff;
      flex-shrink: 0
    }

    .profile-hero-info h2 {
      font-family: 'sans-serif;
 font-size: 26px;
      color: #fff
    }

    .profile-hero-info p {
      color: rgba(255, 255, 255, 0.75);
      font-size: 14px;
      margin-top: 4px
    }

    .profile-info-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px
    }

    .profile-info-item label {
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .5px;
      color: var(--muted)
    }

    .profile-info-item p {
      font-size: 15px;
      font-weight: 600;
      color: var(--charcoal);
      margin-top: 3px
    }

    .rekap-nav {
      display: flex;
      gap: 8px;
      margin-bottom: 20px;
      background: var(--cream);
      padding: 4px;
      border-radius: var(--radius-sm);
      width: fit-content
    }

    .rekap-tab {
      padding: 8px 18px;
      border-radius: var(--radius-sm);
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      color: var(--muted);
      transition: all .2s
    }

    .rekap-tab.active {
      background: #fff;
      color: var(--teal);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08)
    }

    .page-header {
      margin-bottom: 28px
    }

    .page-header h2 {
      font-family: 'sans-serif;
 font-size: 30px;
      color: var(--charcoal)
    }

    .page-header p {
      color: var(--muted);
      font-size: 14px;
      margin-top: 4px
    }

    .page-header-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 12px;
      margin-bottom: 28px
    }

    .grid-2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px
    }

    .grid-3 {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap: 20px
    }

    .flex {
      display: flex;
      align-items: center
    }

    .gap-10 {
      gap: 10px
    }

    .mb-20 {
      margin-bottom: 20px
    }

    .mt-20 {
      margin-top: 20px
    }

    .text-muted {
      color: var(--muted);
      font-size: 13px
    }

    .text-success {
      color: var(--teal)
    }

    .empty-state {
      text-align: center;
      padding: 48px;
      color: var(--muted)
    }

    .empty-state i {
      font-size: 48px;
      margin-bottom: 12px;
      opacity: .3;
      display: block
    }

    .filter-bar {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      margin-bottom: 20px;
      align-items: center
    }

    .filter-bar input,
    .filter-bar select {
      padding: 9px 14px;
      border: 2px solid var(--cream-dark);
      border-radius: var(--radius-sm);
      font-size: 13px;
      font-family: inherit;
      background: #fff;
      color: var(--charcoal)
    }

    .filter-bar input:focus,
    .filter-bar select:focus {
      outline: none;
      border-color: var(--teal)
    }

    .filter-bar select {
      cursor: pointer
    }

    .action-btns {
      display: flex;
      gap: 6px
    }

    .info-box {
      background: rgba(13, 124, 102, 0.08);
      border: 1px solid rgba(13, 124, 102, 0.2);
      border-radius: var(--radius-sm);
      padding: 14px 16px;
      font-size: 13px;
      color: var(--teal);
      display: flex;
      gap: 10px;
      align-items: flex-start
    }

    .info-box i {
      margin-top: 1px;
      flex-shrink: 0
    }

    .warning-box {
      background: rgba(200, 146, 58, 0.08);
      border: 1px solid rgba(200, 146, 58, 0.2);
      border-radius: var(--radius-sm);
      padding: 14px 16px;
      font-size: 13px;
      color: #7a5a20;
      display: flex;
      gap: 10px;
      align-items: flex-start
    }

    .alert-success {
      background: rgba(13, 124, 102, 0.1);
      border: 1px solid rgba(13, 124, 102, 0.3);
      color: var(--teal);
      padding: 12px 16px;
      border-radius: var(--radius-sm);
      margin-bottom: 16px;
      font-size: 14px;
      display: flex;
      gap: 8px;
      align-items: center
    }

    ::-webkit-scrollbar {
      width: 5px
    }

    ::-webkit-scrollbar-track {
      background: transparent
    }

    ::-webkit-scrollbar-thumb {
      background: var(--cream-dark);
      border-radius: 100px
    }

    @media(max-width:768px) {
      .sidebar {
        transform: translateX(-100%)
      }

      .sidebar.open {
        transform: translateX(0)
      }

      .topbar {
        left: 0
      }

      .burger-menu {
        display: flex
      }

      .main-content {
        margin-left: 0
      }

      .form-row {
        grid-template-columns: 1fr
      }

      .chat-layout {
        grid-template-columns: 1fr
      }

      .chat-list {
        display: none
      }

      .grid-2,
      .grid-3 {
        grid-template-columns: 1fr
      }
    }

    .burger-menu {
      display: none;
      width: 36px;
      height: 36px;
      background: var(--cream);
      border: none;
      border-radius: 50%;
      cursor: pointer;
      align-items: center;
      justify-content: center;
      color: var(--slate);
      font-size: 18px;
      transition: background .2s
    }

    .burger-menu:hover {
      background: var(--cream-dark)
    }
  </style>
  @stack('styles')
</head>

<body x-data="{ sidebarOpen: false }" :class="{ 'overflow-hidden': sidebarOpen }">

  <!-- Sidebar Overlay -->
  <div class="sidebar-overlay" :class="{ 'open': sidebarOpen }" @click="sidebarOpen = false"></div>

  <!-- Sidebar -->
  <nav class="sidebar" :class="{ 'open': sidebarOpen }">
    <div class="sidebar-brand">
      <div class="sidebar-brand-logo">
        <div class="icon"><i class="fas fa-hands-helping"></i></div>
        <div class="text">
          <h3>E-BK</h3>
          <p>Konseling Online</p>
        </div>
      </div>
    </div>
    <div class="sidebar-nav">
      @php $role = auth()->user()->role; @endphp

      <div class="nav-section-label">Utama</div>
      <a href="{{ route('ebk.dashboard') }}" class="nav-item {{ request()->routeIs('ebk.dashboard') ? 'active' : '' }}">
        <i class="fas fa-th-large"></i><span>Dashboard</span>
      </a>

      @if(in_array($role, ['superadmin', 'admin']))
        <div class="nav-section-label">Manajemen</div>
        
        <div class="nav-dropdown" x-data="{ open: {{ request()->routeIs('ebk.users.*') ? 'true' : 'false' }} }">
          <a href="javascript:void(0)" class="nav-item has-dropdown {{ request()->routeIs('ebk.users.*') ? 'active open' : '' }}" @click="open = !open">
            <i class="fas fa-users-cog"></i><span>Manajemen User</span>
            <i class="fas fa-chevron-down"></i>
          </a>
          <div class="nav-dropdown-content" x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform -translate-y-2" x-transition:enter-end="opacity-100 transform translate-y-0">
            <a href="{{ route('ebk.users.index', ['role' => 'siswa']) }}" class="nav-subitem {{ request('role') == 'siswa' ? 'active' : '' }}">
              <i class="fas fa-user-graduate"></i><span>Siswa</span>
            </a>
            <a href="{{ route('ebk.users.index', ['role' => 'guru']) }}" class="nav-subitem {{ request('role') == 'guru' ? 'active' : '' }}">
              <i class="fas fa-chalkboard-teacher"></i><span>Guru BK</span>
            </a>
          </div>
        </div>

        <a href="{{ route('ebk.kelas.index') }}" class="nav-item {{ request()->routeIs('ebk.kelas.*') ? 'active' : '' }}">
          <i class="fas fa-chalkboard-teacher"></i><span>Manajemen Kelas</span>
        </a>
        @if($role === 'superadmin')
          <a href="{{ route('ebk.hak-akses') }}" class="nav-item {{ request()->routeIs('ebk.hak-akses') ? 'active' : '' }}">
            <i class="fas fa-shield-alt"></i><span>Hak Akses Menu</span>
          </a>
        @endif
        <a href="{{ route('ebk.tickets.index') }}"
          class="nav-item {{ request()->routeIs('ebk.tickets.*') ? 'active' : '' }}">
          <i class="fas fa-ticket-alt"></i><span>Tiket Konsultasi</span>
          @php $pendingCount = \App\Models\Ticket::where('status', 'menunggu')->count(); @endphp
          @if($pendingCount > 0)<span class="badge">{{ $pendingCount }}</span>@endif
        </a>
        <a href="{{ route('ebk.layanan.index') }}"
          class="nav-item {{ request()->routeIs('ebk.layanan.*') ? 'active' : '' }}">
          <i class="fas fa-tags"></i><span>Kategori Layanan</span>
        </a>
        <a href="{{ route('ebk.asesmen.index') }}"
          class="nav-item {{ request()->routeIs('ebk.asesmen.*') && !request()->routeIs('ebk.asesmen.show-active') ? 'active' : '' }}">
          <i class="fas fa-file-alt"></i><span>Manajemen Asesmen</span>
        </a>
        <div class="nav-section-label">Sistem</div>
        <a href="{{ route('ebk.pengaturan.index') }}"
          class="nav-item {{ request()->routeIs('ebk.pengaturan.*') ? 'active' : '' }}">
          <i class="fas fa-cog"></i><span>Pengaturan Lembaga</span>
        </a>
        <a href="{{ route('ebk.rekap') }}" class="nav-item {{ request()->routeIs('ebk.rekap') ? 'active' : '' }}">
          <i class="fas fa-chart-bar"></i><span>Rekap Laporan</span>
        </a>
      @endif

      @if($role === 'guru')
        <a href="{{ route('ebk.profil') }}" class="nav-item {{ request()->routeIs('ebk.profil') ? 'active' : '' }}">
          <i class="fas fa-user-circle"></i><span>Profil Saya</span>
        </a>
        <div class="nav-section-label">Konseling</div>
        <a href="{{ route('ebk.tickets.index') }}"
          class="nav-item {{ request()->routeIs('ebk.tickets.*') ? 'active' : '' }}">
          <i class="fas fa-user-graduate"></i><span>Data Siswa & Tiket</span>
        </a>
        <a href="{{ route('ebk.catatan.index') }}"
          class="nav-item {{ request()->routeIs('ebk.catatan.*') ? 'active' : '' }}">
          <i class="fas fa-notes-medical"></i><span>Catatan Konseling</span>
        </a>
        <a href="{{ route('ebk.chat.index') }}" class="nav-item {{ request()->routeIs('ebk.chat.*') ? 'active' : '' }}">
          <i class="fas fa-comments"></i><span>Layanan Konsultasi</span>
          @php $guruUnread = \App\Models\ChatMessage::whereHas('ticket', fn($q) => $q->where('guru_id', auth()->id()))->where('sender_id', '!=', auth()->id())->where('dibaca', false)->count(); @endphp
          @if($guruUnread > 0)<span class="badge">{{ $guruUnread }}</span>@endif
        </a>
        <a href="{{ route('ebk.asesmen.index') }}"
          class="nav-item {{ request()->routeIs('ebk.asesmen.*') && !request()->routeIs('ebk.asesmen.show-active') ? 'active' : '' }}">
          <i class="fas fa-file-alt"></i><span>Manajemen Asesmen</span>
        </a>
        <div class="nav-section-label">Laporan</div>
        <a href="{{ route('ebk.rekap') }}" class="nav-item {{ request()->routeIs('ebk.rekap') ? 'active' : '' }}">
          <i class="fas fa-chart-bar"></i><span>Rekap Laporan</span>
        </a>
      @endif

      @if($role === 'siswa')
        <div class="nav-section-label">Konsultasi</div>
        <a href="{{ route('ebk.tickets.index') }}"
          class="nav-item {{ request()->routeIs('ebk.tickets.*') ? 'active' : '' }}">
          <i class="fas fa-ticket-alt"></i><span>Tiket Saya</span>
        </a>
        <a href="{{ route('ebk.ajukan') }}" class="nav-item {{ request()->routeIs('ebk.ajukan') ? 'active' : '' }}">
          <i class="fas fa-plus-circle"></i><span>Ajukan Konsultasi</span>
        </a>
        <a href="{{ route('ebk.asesmen.show-active') }}"
          class="nav-item {{ request()->routeIs('ebk.asesmen.show-active') ? 'active' : '' }}">
          <i class="fas fa-file-alt"></i><span>Asesmen</span>
        </a>
        <a href="{{ route('ebk.chat.index') }}" class="nav-item {{ request()->routeIs('ebk.chat.*') ? 'active' : '' }}">
          <i class="fas fa-comments"></i><span>Chat Konsultasi</span>
          @php $siswaUnread = \App\Models\ChatMessage::whereHas('ticket', fn($q) => $q->where('siswa_id', auth()->id()))->where('sender_id', '!=', auth()->id())->where('dibaca', false)->count(); @endphp
          @if($siswaUnread > 0)<span class="badge">{{ $siswaUnread }}</span>@endif
        </a>
      @endif
    </div>
    <div class="sidebar-footer">
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="sidebar-logout">
          <i class="fas fa-sign-out-alt"></i><span>Keluar</span>
        </button>
      </form>
    </div>
  </nav>

  <!-- Topbar -->
  <header class="topbar">
    <button class="burger-menu" @click="sidebarOpen = true" title="Menu">
      <i class="fas fa-bars"></i>
    </button>
    <div class="topbar-title"><span>@yield('page-title', 'Dashboard')</span></div>
    <div style="position:relative">
      <button class="notif-btn" id="notif-btn" title="Notifikasi">
        <i class="fas fa-bell"></i>
        <span class="notif-badge" id="notif-badge">0</span>
      </button>
      <div class="notif-dropdown" id="notif-dropdown">
        <div class="notif-header">
          <span>Notifikasi</span>
          <button onclick="markAllRead()"
            style="font-size:12px;color:var(--teal);background:none;border:none;cursor:pointer;font-weight:600">Tandai
            semua dibaca</button>
        </div>
        <div id="notif-list">
          <div class="notif-empty"><i class="fas fa-bell-slash"
              style="display:block;font-size:24px;opacity:.3;margin-bottom:8px"></i>Tidak ada notifikasi</div>
        </div>
      </div>
    </div>
    <div class="topbar-user">
      <div class="topbar-avatar">{{ auth()->user()->initials() }}</div>
      <div>
        <div class="topbar-username">{{ auth()->user()->name }}</div>
        <div class="topbar-role">{{ ucfirst(auth()->user()->role) }}</div>
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <main class="main-content">
    @if(session('success'))
      <div class="alert-success"><i class="fas fa-check-circle"></i>{{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert-success" style="border-left-color:#c0392b;color:#c0392b;background:rgba(192,57,43,0.08);">
        <i class="fas fa-exclamation-circle"></i>{{ session('error') }}
      </div>
    @endif
    @yield('content')
  </main>

  <script>
    // CSRF token for AJAX
    const CSRF = document.querySelector('meta[name="csrf-token"]').content;
    const USER_ID = {{ auth()->id() }};

    // ===== PUSHER SETUP =====
    const pusher = new Pusher('{{ env("PUSHER_APP_KEY") }}', {
      cluster: '{{ env("PUSHER_APP_CLUSTER") }}',
      authEndpoint: '/broadcasting/auth',
      auth: { headers: { 'X-CSRF-Token': CSRF } }
    });

    // Subscribe to user's private notification channel
    const userChannel = pusher.subscribe('private-user.' + USER_ID);
    userChannel.bind('notification.sent', function (data) {
      showToast(data.judul, data.pesan, data.tipe);
      loadNotifications();
      // Update global sidebar badges if they exist
      updateGlobalBadges();
    });

    function updateGlobalBadges() {
      // Simple reload of the counts via fetch or just incrementing
      // For simplicity, we can just increment the existing badge if found
      const chatLink = document.querySelector('a[href*="/ebk/chat"] .badge');
      if (chatLink) {
        const current = parseInt(chatLink.textContent || 0);
        chatLink.textContent = current + 1;
      }
    }

    // ===== NOTIFICATIONS =====
    function loadNotifications() {
      fetch('/ebk/notifications', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(r => r.json()).then(list => {
          const badge = document.getElementById('notif-badge');
          const listEl = document.getElementById('notif-list');
          const unread = list.filter(n => !n.is_read).length;
          if (unread > 0) { badge.textContent = unread; badge.classList.add('show'); }
          else { badge.classList.remove('show'); }
          if (list.length === 0) {
            listEl.innerHTML = '<div class="notif-empty"><i class="fas fa-bell-slash" style="display:block;font-size:24px;opacity:.3;margin-bottom:8px"></i>Tidak ada notifikasi</div>';
          } else {
            listEl.innerHTML = list.slice(0, 10).map(n => `
          <div class="notif-item ${n.is_read ? '' : 'unread'}" onclick="markRead(${n.id}, this)">
            <h5>${n.judul}</h5><p>${n.pesan}</p>
          </div>`).join('');
          }
        });
    }

    function markRead(id, el) {
      fetch('/ebk/notifications/' + id + '/read', { method: 'PATCH', headers: { 'X-CSRF-Token': CSRF } });
      el.classList.remove('unread');
      loadNotifications();
    }

    function markAllRead() {
      fetch('/ebk/notifications/mark-all-read', { method: 'POST', headers: { 'X-CSRF-Token': CSRF } });
      loadNotifications();
    }

    // Toggle notification dropdown
    document.getElementById('notif-btn').addEventListener('click', function (e) {
      e.stopPropagation();
      document.getElementById('notif-dropdown').classList.toggle('open');
    });
    document.addEventListener('click', function () {
      document.getElementById('notif-dropdown').classList.remove('open');
    });

    // ===== TOAST =====
    function showToast(title, msg, type = 'info') {
      const colors = { info: '#0d7c66', success: '#1aab8a', warning: '#c8923a', danger: '#c0392b' };
      const toast = document.createElement('div');
      toast.style.cssText = `position:fixed;bottom:20px;right:20px;background:#fff;border-left:4px solid ${colors[type] || colors.info};border-radius:10px;padding:14px 20px;box-shadow:0 8px 32px rgba(0,0,0,0.15);z-index:9999;max-width:320px;animation:slideIn .3s ease`;
      toast.innerHTML = `<b style="display:block;font-size:13px;color:#1c2b2b">${title}</b><span style="font-size:12px;color:#7a9090">${msg}</span>`;
      document.body.appendChild(toast);
      setTimeout(() => toast.remove(), 4500);
    }

    // ===== MODAL HELPERS =====
    function openModal(id) { document.getElementById(id).classList.add('open'); }
    function closeModal(id) { document.getElementById(id).classList.remove('open'); }
    document.querySelectorAll('.modal-overlay').forEach(m => {
      m.addEventListener('click', e => { if (e.target === m) m.classList.remove('open'); });
    });

    // Load notifications on page load
    loadNotifications();
    setInterval(loadNotifications, 30000);
  </script>

  @stack('scripts')
</body>

</html>