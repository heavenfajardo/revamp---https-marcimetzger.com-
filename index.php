<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Pahrump Realtor | Marci Metzger - The Ridge Realty Group</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary: #1b4b82;
      --primary-light: #2f6db3;
      --accent: #f0b429;
      --bg: #f4f6fb;
      --text: #1f2933;
      --muted: #6b7280;
      --white: #ffffff;
      --shadow-soft: 0 18px 40px rgba(15, 23, 42, 0.18);
      --radius-lg: 20px;
      --radius-pill: 999px;
      --max-width: 1180px;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: "Poppins", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      color: var(--text);
      background-color: var(--bg);
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
    }

    img {
      max-width: 100%;
      display: block;
    }

    a {
      text-decoration: none;
      color: inherit;
    }

    button {
      font-family: inherit;
      cursor: pointer;
    }

    .container {
      width: 100%;
      max-width: var(--max-width);
      margin: 0 auto;
      padding: 0 1.5rem;
    }

    .site-header {
      position: sticky;
      top: 0;
      z-index: 50;
      backdrop-filter: blur(18px);
      background: rgba(247, 248, 251, 0.96);
      border-bottom: 1px solid rgba(148, 163, 184, 0.35);
      box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
    }

    .nav-bar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0.85rem 0;
    }

    .logo {
      font-weight: 700;
      font-size: 1.3rem;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      color: var(--primary);
      display: flex;
      align-items: center;
      gap: 0.4rem;
    }

    .logo span {
      color: var(--accent);
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 1.4rem;
      font-size: 0.95rem;
    }

    .nav-links a {
      color: var(--muted);
      font-weight: 500;
      position: relative;
      padding-bottom: 0.15rem;
      transition: color 0.18s ease;
    }

    .nav-links a::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: 0;
      width: 0;
      height: 2px;
      background: linear-gradient(90deg, var(--accent), var(--primary-light));
      transition: width 0.22s ease;
    }

    .nav-links a:hover {
      color: var(--primary);
    }

    .nav-links a:hover::after {
      width: 100%;
    }

    .nav-cta {
      display: flex;
      align-items: center;
      gap: 0.7rem;
    }

    .nav-phone {
      font-size: 0.9rem;
      color: var(--primary);
      font-weight: 600;
      white-space: nowrap;
    }

    .btn {
      border: none;
      border-radius: var(--radius-pill);
      padding: 0.6rem 1.4rem;
      font-size: 0.9rem;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.4rem;
      transition: transform 0.16s ease, box-shadow 0.16s ease, background 0.16s ease, color 0.16s ease;
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--primary), var(--primary-light));
      color: var(--white);
      box-shadow: 0 14px 30px rgba(30, 64, 175, 0.5);
    }

    .btn-primary:hover {
      transform: translateY(-1px);
      box-shadow: 0 20px 45px rgba(30, 64, 175, 0.6);
    }

    .btn-outline {
      background: transparent;
      border: 1px solid rgba(148, 163, 184, 0.8);
      color: var(--primary);
    }

    .btn-outline:hover {
      background: rgba(15, 23, 42, 0.04);
      transform: translateY(-1px);
    }

    .nav-toggle {
      display: none;
      border: none;
      background: transparent;
      font-size: 1.5rem;
    }

    .hero {
      padding: 3.4rem 0 3.8rem;
      background: radial-gradient(circle at top left, #e0edff 0, #f7f8fb 55%, #ffffff 100%);
    }

    .hero-inner {
      display: grid;
      grid-template-columns: minmax(0, 1.1fr) minmax(0, 0.95fr);
      gap: 2.6rem;
      align-items: center;
    }

    .eyebrow {
      font-size: 0.8rem;
      text-transform: uppercase;
      letter-spacing: 0.22em;
      font-weight: 600;
      color: var(--primary);
    }

    .hero-title {
      font-size: clamp(2.3rem, 4vw, 3rem);
      font-weight: 700;
      margin-top: 0.4rem;
      margin-bottom: 0.4rem;
      color: #0f172a;
    }

    .hero-subtitle {
      font-size: 1.02rem;
      color: var(--muted);
      max-width: 470px;
      margin-bottom: 1.4rem;
    }

    .hero-highlight {
      display: inline-flex;
      align-items: center;
      gap: 0.6rem;
      background: rgba(37, 99, 235, 0.06);
      border-radius: var(--radius-pill);
      padding: 0.35rem 0.8rem;
      font-size: 0.82rem;
      color: var(--primary);
      margin-bottom: 1rem;
    }

    .hero-cta {
      display: flex;
      flex-wrap: wrap;
      gap: 0.7rem;
      margin-bottom: 1.2rem;
    }

    .hero-meta {
      display: flex;
      flex-wrap: wrap;
      gap: 1.8rem;
      font-size: 0.85rem;
      color: var(--muted);
    }

    .hero-meta-item {
      max-width: 220px;
    }

    .hero-meta-item strong {
      display: block;
      font-size: 1rem;
      color: #0f172a;
    }

    .hero-card {
      max-width: 420px;
      background: var(--white);
      border-radius: 36px;
      padding: 1.7rem;
      box-shadow: var(--shadow-soft);
      position: relative;
      overflow: hidden;
    }

    .hero-card::before {
      content: "";
      position: absolute;
      inset: -50%;
      background: radial-gradient(circle at top right, rgba(37, 99, 235, 0.11), transparent 60%);
      opacity: 0.9;
      pointer-events: none;
    }

    .hero-card-inner {
      position: relative;
      display: grid;
      grid-template-columns: 1fr;
      gap: 1.25rem;
    }

    .hero-photo-wrapper {
      border-radius: 999px;
      border: 3px solid #e5e7eb;
      padding: 0.25rem;
      max-width: 230px;
      margin: 0 auto;
      box-shadow: 0 12px 28px rgba(15, 23, 42, 0.25);
    }

    .hero-photo {
      border-radius: 999px;
      width: 100%;
      height: auto;
      object-fit: cover;
    }

    .hero-badge {
      font-size: 0.8rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.16em;
      color: var(--primary);
      margin-bottom: 0.3rem;
    }

    .hero-name {
      font-size: 1.25rem;
      font-weight: 700;
      margin-bottom: 0.25rem;
    }

    .hero-role {
      font-size: 0.9rem;
      color: var(--muted);
      margin-bottom: 0.8rem;
    }

    .hero-phone {
      display: flex;
      align-items: center;
      gap: 0.4rem;
      font-size: 0.95rem;
      font-weight: 600;
      color: #0f172a;
      margin-bottom: 0.6rem;
    }

    .hero-phone a {
      color: inherit;
    }

    .hero-pill {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      padding: 0.3rem 0.8rem;
      border-radius: var(--radius-pill);
      background: rgba(15, 23, 42, 0.04);
      font-size: 0.8rem;
      color: var(--muted);
    }

    .hero-mini-stats {
      display: flex;
      flex-wrap: wrap;
      gap: 1.4rem;
      margin-top: 0.9rem;
      font-size: 0.8rem;
    }

    .hero-mini-stats strong {
      display: block;
      font-size: 1rem;
      color: #0f172a;
    }

    section {
      padding: 3.1rem 0;
    }

    .section-header {
      max-width: 640px;
      margin: 0 auto 2.1rem;
      text-align: center;
    }

    .section-kicker {
      font-size: 0.8rem;
      text-transform: uppercase;
      letter-spacing: 0.26em;
      font-weight: 600;
      color: var(--primary);
      margin-bottom: 0.3rem;
    }

    .section-title {
      font-size: 1.8rem;
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 0.4rem;
    }

    .section-subtitle {
      font-size: 0.95rem;
      color: var(--muted);
    }

    .split-grid {
      display: grid;
      grid-template-columns: minmax(0, 1.2fr) minmax(0, 1.1fr);
      gap: 2.6rem;
      align-items: center;
    }

    .pill-label {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      font-size: 0.8rem;
      padding: 0.3rem 0.9rem;
      border-radius: var(--radius-pill);
      background: rgba(15, 23, 42, 0.04);
      color: var(--primary);
      margin-bottom: 0.6rem;
      text-transform: uppercase;
      letter-spacing: 0.15em;
      font-weight: 600;
    }

    .big-stat {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 1.2rem;
      margin-top: 1.4rem;
    }

    .stat-card {
      background: var(--white);
      border-radius: var(--radius-lg);
      padding: 1.1rem;
      box-shadow: 0 10px 26px rgba(15, 23, 42, 0.12);
      font-size: 0.8rem;
      color: var(--muted);
    }

    .stat-label {
      font-size: 0.78rem;
      text-transform: uppercase;
      letter-spacing: 0.16em;
      color: var(--muted);
      margin-bottom: 0.35rem;
    }

    .stat-value {
      font-size: 1.3rem;
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 0.1rem;
    }

    .stat-photo-grid {
      display: grid;
      grid-template-columns: minmax(0, 1.4fr) minmax(0, 1.2fr);
      grid-template-rows: repeat(2, 1fr);
      gap: 0.9rem;
    }

    .stat-photo-grid img {
      border-radius: 1.4rem;
      height: 150px;
      object-fit: cover;
      width: 100%;
      box-shadow: 0 12px 30px rgba(15, 23, 42, 0.18);
      transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .stat-photo-grid img:nth-child(1) {
      grid-row: 1 / span 2;
      height: 320px;
    }

    .stat-photo-grid img:hover {
      transform: translateY(-4px) scale(1.02);
      box-shadow: 0 18px 40px rgba(15, 23, 42, 0.3);
    }

    .search-section {
      background: radial-gradient(circle at top, #e0edff 0, #f7f8fb 45%, #ffffff 100%);
    }

    .search-layout {
      display: grid;
      grid-template-columns: minmax(0, 1.1fr) minmax(0, 1fr);
      gap: 2.3rem;
      align-items: flex-start;
    }

    .search-card {
      background: var(--white);
      border-radius: 28px;
      padding: 1.8rem 1.6rem 1.9rem;
      box-shadow: var(--shadow-soft);
    }

    .search-card-title {
      font-size: 1.15rem;
      font-weight: 600;
      margin-bottom: 0.35rem;
    }

    .search-card-subtitle {
      font-size: 0.9rem;
      color: var(--muted);
      margin-bottom: 1.1rem;
    }

    .search-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 0.9rem;
    }

    .field-group {
      display: flex;
      flex-direction: column;
      gap: 0.15rem;
    }

    .field-label {
      font-size: 0.8rem;
      color: var(--muted);
    }

    select,
    input[type="text"],
    input[type="number"] {
      border-radius: 999px;
      border: 1px solid #d1d5db;
      padding: 0.5rem 0.9rem;
      font-size: 0.85rem;
      outline: none;
      background: #f9fafb;
    }

    select:focus,
    input:focus {
      border-color: var(--primary-light);
      box-shadow: 0 0 0 1px rgba(37, 99, 235, 0.2);
      background: #ffffff;
    }

    .search-actions {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 1.3rem;
      gap: 0.75rem;
      flex-wrap: wrap;
    }

    .search-helper {
      font-size: 0.78rem;
      color: var(--muted);
      max-width: 320px;
    }

    .search-gallery {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 0.9rem;
    }

    .search-gallery img {
      border-radius: 20px;
      height: 130px;
      object-fit: contain;
      background: #ffffff;
      padding: 0.8rem;
      box-shadow: 0 12px 30px rgba(15, 23, 42, 0.12);
    }

    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      grid-auto-rows: 160px;
      gap: 1rem;
    }

    .gallery-item {
      position: relative;
      overflow: hidden;
      border-radius: 24px;
      box-shadow: 0 14px 34px rgba(15, 23, 42, 0.22);
      cursor: pointer;
      background: #020617;
    }

    .gallery-item img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.4s ease;
      transform-origin: center;
    }

    .gallery-item.large {
      grid-column: span 2;
      grid-row: span 2;
    }

    .gallery-item.tall {
      grid-row: span 2;
    }

    .gallery-item.wide {
      grid-column: span 2;
    }

    .gallery-item::before {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(15, 23, 42, 0.78), rgba(15, 23, 42, 0.15), transparent);
      opacity: 0;
      transition: opacity 0.35s ease;
    }

    .gallery-caption {
      position: absolute;
      left: 1rem;
      right: 1rem;
      bottom: 0.9rem;
      color: #f9fafb;
      z-index: 2;
      transform: translateY(14px);
      opacity: 0;
      transition: transform 0.35s ease, opacity 0.35s ease;
    }

    .gallery-caption-title {
      font-size: 0.95rem;
      font-weight: 600;
    }

    .gallery-caption-sub {
      font-size: 0.78rem;
      color: #e5e7eb;
    }

    .gallery-item:hover img {
      transform: scale(1.08);
    }

    .gallery-item:hover::before {
      opacity: 1;
    }

    .gallery-item:hover .gallery-caption {
      transform: translateY(0);
      opacity: 1;
    }

    .gallery-note {
      font-size: 0.78rem;
      color: var(--muted);
      text-align: center;
      margin-top: 0.7rem;
    }

    .services-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 1.6rem;
    }

    .service-card {
      background: var(--white);
      border-radius: 28px;
      padding: 1.5rem 1.4rem 1.6rem;
      box-shadow: 0 12px 32px rgba(15, 23, 42, 0.14);
      display: flex;
      flex-direction: column;
      gap: 0.8rem;
    }

    .service-icon {
      width: 44px;
      height: 44px;
      border-radius: 16px;
      background: rgba(37, 99, 235, 0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
      color: var(--primary);
    }

    .service-title {
      font-weight: 600;
      font-size: 1.03rem;
      color: #0f172a;
    }

    .service-subtitle {
      font-size: 0.85rem;
      font-weight: 600;
      color: var(--primary);
      text-transform: uppercase;
      letter-spacing: 0.16em;
    }

    .service-text {
      font-size: 0.9rem;
      color: var(--muted);
    }

    .contact-section {
      background: #020617;
      color: #e5e7eb;
    }

    .contact-layout {
      display: grid;
      grid-template-columns: minmax(0, 1.1fr) minmax(0, 1fr);
      gap: 2.4rem;
      align-items: flex-start;
    }

    .contact-card {
      background: rgba(15, 23, 42, 0.96);
      border-radius: 24px;
      padding: 1.7rem 1.6rem 1.8rem;
      box-shadow: var(--shadow-soft);
    }

    .contact-card h3 {
      margin-bottom: 0.5rem;
      font-size: 1.2rem;
    }

    .contact-card p {
      font-size: 0.9rem;
      color: #9ca3af;
      margin-bottom: 1rem;
    }

    .contact-form {
      display: flex;
      flex-direction: column;
      gap: 0.7rem;
    }

    .contact-form label {
      font-size: 0.8rem;
      color: #e5e7eb;
      display: block;
      margin-bottom: 0.1rem;
    }

    .contact-form input,
    .contact-form textarea {
      border-radius: 14px;
      border: 1px solid #4b5563;
      background: #020617;
      color: #f9fafb;
      padding: 0.55rem 0.8rem;
      font-size: 0.9rem;
      outline: none;
      width: 100%;
    }

    .contact-form input:focus,
    .contact-form textarea:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 1px rgba(240, 180, 41, 0.35);
    }

    .contact-form textarea {
      resize: vertical;
      min-height: 110px;
    }

    .contact-info-block {
      display: flex;
      flex-direction: column;
      gap: 1.4rem;
    }

    .info-group h4 {
      font-size: 0.95rem;
      margin-bottom: 0.25rem;
    }

    .info-group p {
      font-size: 0.85rem;
      color: #9ca3af;
    }

    .info-group a {
      color: #e5e7eb;
      font-weight: 500;
    }

    .hours-list {
      list-style: none;
      font-size: 0.85rem;
      color: #9ca3af;
      margin-bottom: 0.6rem;
    }

    .hours-list li {
      display: flex;
      justify-content: space-between;
      gap: 1.2rem;
    }

    .badge-outline {
      display: inline-flex;
      align-items: center;
      gap: 0.3rem;
      border-radius: 999px;
      border: 1px solid rgba(148, 163, 184, 0.6);
      padding: 0.25rem 0.7rem;
      font-size: 0.78rem;
      color: #e5e7eb;
      margin-top: 0.5rem;
      cursor: pointer;
    }

    .badge-outline:hover {
      background: rgba(148, 163, 184, 0.12);
    }

    .site-footer {
      background: #020617;
      color: #9ca3af;
      padding: 1.4rem 0;
      font-size: 0.8rem;
      border-top: 1px solid rgba(55, 65, 81, 0.8);
    }

    .footer-inner {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 1rem;
      flex-wrap: wrap;
    }

    .footer-inner a {
      color: #e5e7eb;
    }

    .lightbox {
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.9);
      display: flex;
      align-items: center;
      justify-content: center;
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.25s ease, visibility 0.25s ease;
      z-index: 80;
    }

    .lightbox.open {
      opacity: 1;
      visibility: visible;
    }

    .lightbox-inner {
      max-width: 960px;
      width: 92%;
      max-height: 80vh;
      position: relative;
    }

    .lightbox-img {
      width: 100%;
      max-height: 80vh;
      object-fit: cover;
      border-radius: 20px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.7);
    }

    .lightbox-caption {
      margin-top: 0.6rem;
      font-size: 0.85rem;
      color: #e5e7eb;
      text-align: left;
    }

    .lightbox-close {
      position: absolute;
      top: -10px;
      right: -10px;
      width: 32px;
      height: 32px;
      border-radius: 999px;
      border: none;
      background: rgba(15, 23, 42, 0.9);
      color: #f9fafb;
      font-size: 1.2rem;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.6);
    }

    .scroll-top {
      position: fixed;
      right: 1.5rem;
      bottom: 1.5rem;
      z-index: 70;
      width: 42px;
      height: 42px;
      border-radius: 999px;
      border: none;
      background: linear-gradient(135deg, var(--primary), var(--primary-light));
      color: #ffffff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
      box-shadow: 0 14px 32px rgba(30, 64, 175, 0.7);
      cursor: pointer;
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.2s ease, visibility 0.2s ease, transform 0.15s ease;
    }

    .scroll-top.show {
      opacity: 1;
      visibility: visible;
    }

    .scroll-top:hover {
      transform: translateY(-2px);
    }

    @media (max-width: 1024px) {
      .hero-inner {
        grid-template-columns: minmax(0, 1.1fr) minmax(0, 1fr);
        gap: 2rem;
      }

      .split-grid {
        grid-template-columns: minmax(0, 1fr);
      }

      .stat-photo-grid img:nth-child(1) {
        height: 260px;
      }

      .search-layout {
        grid-template-columns: minmax(0, 1fr);
      }
    }

    @media (max-width: 900px) {
      .hero-inner,
      .contact-layout {
        grid-template-columns: minmax(0, 1fr);
      }

      .hero-inner {
        gap: 2rem;
      }

      .hero-card {
        max-width: 100%;
      }

      .big-stat {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }

      .services-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }

      .gallery-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
        grid-auto-rows: 140px;
      }
    }

    @media (max-width: 720px) {
      .nav-links {
        position: absolute;
        inset: 56px 0 auto;
        background: rgba(247, 248, 251, 0.98);
        flex-direction: column;
        padding: 0.7rem 1.25rem 1rem;
        border-bottom: 1px solid rgba(148, 163, 184, 0.3);
        transform: translateY(-120%);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.18s ease, transform 0.18s ease;
      }

      .nav-links.nav-open {
        transform: translateY(0);
        opacity: 1;
        pointer-events: auto;
      }

      .nav-toggle {
        display: block;
      }

      .nav-cta {
        display: none;
      }

      .big-stat {
        grid-template-columns: minmax(0, 1fr);
      }

      .services-grid {
        grid-template-columns: minmax(0, 1fr);
      }

      .gallery-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        grid-auto-rows: 130px;
      }

      .hero {
        padding-top: 2.2rem;
      }

      .hero-meta-item {
        max-width: 100%;
      }
    }
  </style>
</head>
<body>
  <header class="site-header">
    <div class="container nav-bar">
      <div class="logo">
        Marci <span>Metzger</span>
      </div>

      <nav class="nav-links" id="mainNav">
        <a href="#hero">Home</a>
        <a href="#results">Results</a>
        <a href="#search">Find a Home</a>
        <a href="#services">Services</a>
        <a href="#contact">Contact</a>
      </nav>

      <div class="nav-cta">
        <a href="tel:12069196886" class="nav-phone">(206) 919-6886</a>
        <a href="#contact" class="btn btn-outline">Let's Move</a>
      </div>

      <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
        ☰
      </button>
    </div>
  </header>

  <section class="hero" id="hero">
    <div class="container hero-inner">
      <div>
        <div class="eyebrow">Marci Metzger - The Ridge Realty Group</div>
        <h1 class="hero-title">Pahrump Realtor</h1>

        <div class="hero-highlight">
          <span>Realtor for nearly three decades • Southern Nevada</span>
        </div>

        <p class="hero-subtitle">
          Local expertise, long–term experience, and a full–service team focused on helping you buy, sell, or invest with confidence in Pahrump and the greater Las Vegas area.
        </p>

        <div class="hero-cta">
          <a href="tel:12069196886" class="btn btn-primary">
            📞 Call Now
          </a>
          <a href="#search" class="btn btn-outline">
            🔍 Search Listings
          </a>
        </div>

        <div class="hero-meta">
          <div class="hero-meta-item">
            <strong>Top residential sales</strong>
            Last 5 years in Pahrump and surrounding communities.
          </div>
          <div class="hero-meta-item">
            <strong>Everyday support</strong>
            Open daily • 8:00 am – 7:00 pm • Appointments available outside office hours.
          </div>
        </div>
      </div>

      <aside class="hero-card">
        <div class="hero-card-inner">
          <div class="hero-photo-wrapper">
            <img src="images/realtor.webp" alt="Marci Metzger" class="hero-photo">
          </div>

          <div>
            <div class="hero-badge">Meet your Pahrump realtor</div>
            <div class="hero-name">Marci Metzger</div>
            <div class="hero-role">The Ridge Realty Group</div>

            <div class="hero-phone">
              📱 <a href="tel:12069196886">(206) 919-6886</a>
            </div>

            <div class="hero-pill">
              🏡 Nearly 30 years helping buyers and sellers in multiple markets.
            </div>

            <div class="hero-mini-stats">
              <div>
                <strong>1995–Today</strong>
                Experiencing and adapting to many different market cycles.
              </div>
              <div>
                <strong>Pahrump &amp; Las Vegas</strong>
                From investment properties to primary residences and more.
              </div>
            </div>
          </div>
        </div>
      </aside>
    </div>
  </section>

  <section id="results">
    <div class="container split-grid">
      <div>
        <div class="pill-label">Get it sold</div>
        <h2 class="section-title">Top residential sales over the last five years.</h2>
        <p class="section-subtitle">
          In 2021 alone, nearly 90 clients trusted this team, resulting in roughly $28.5 million in closed volume. The focus is on learning, improving, and serving at a higher level every year so sellers can achieve strong results.
        </p>

        <p style="font-size:0.9rem; color:var(--muted); margin-top:0.9rem;">
          When your home is listed, every possible avenue is used—online exposure, local networking, buyer outreach, and more—so your property appears in front of the right buyers and stands out in the marketplace.
        </p>

        <div class="big-stat">
          <div class="stat-card">
            <div class="stat-label">Clients</div>
            <div class="stat-value">~90</div>
            <div>Buyers and sellers helped in 2021.</div>
          </div>
          <div class="stat-card">
            <div class="stat-label">Sales volume</div>
            <div class="stat-value">$28.5M</div>
            <div>Closed real estate transactions.</div>
          </div>
          <div class="stat-card">
            <div class="stat-label">Experience</div>
            <div class="stat-value">≈30 yrs</div>
            <div>Serving multiple markets since 1995.</div>
          </div>
        </div>
      </div>

      <div>
        <div class="stat-photo-grid">
          <img src="images/topresidential.webp" alt="Sold home exterior">
          <img src="images/dontjustlistit.webp" alt="Living room interior">
          <img src="images/guidetobuyers.webp" alt="Kitchen detail">
        </div>
      </div>
    </div>
  </section>

  <section class="search-section" id="search">
    <div class="container">
      <div class="section-header" style="margin-bottom:2.4rem;">
        <div class="section-kicker">Find your dream home</div>
        <h2 class="section-title">Search listings in Pahrump &amp; Las Vegas.</h2>
        <p class="section-subtitle">
          Narrow down active properties by location, property type, price, bedrooms, and baths—then reach out when you’re ready to tour.
        </p>
      </div>

      <div class="search-layout">
        <div class="search-card">
          <div class="search-card-title">Search Listings</div>
          <div class="search-card-subtitle">
            Use the filters below to describe the property you’re looking for. This is a visual mockup only; the live website can connect you to real–time listings.
          </div>

          <form class="search-grid" onsubmit="event.preventDefault(); alert('In your real project, this would trigger a listing search.');">
            <div class="field-group">
              <label class="field-label" for="location">Location</label>
              <select id="location" name="location">
                <option value="">Any</option>
                <option>Pahrump</option>
                <option>Las Vegas</option>
                <option>Henderson</option>
              </select>
            </div>

            <div class="field-group">
              <label class="field-label" for="type">Type</label>
              <select id="type" name="type">
                <option value="">Any</option>
                <option>Single Family</option>
                <option>Condo</option>
                <option>Townhome</option>
                <option>Land</option>
                <option>Investment</option>
              </select>
            </div>

            <div class="field-group">
              <label class="field-label" for="sort">Sort By</label>
              <select id="sort" name="sort">
                <option>Newest</option>
                <option>Oldest</option>
                <option>Least Expensive to Most</option>
                <option>Most Expensive to Least</option>
                <option>Bedrooms (Low to High)</option>
                <option>Bedrooms (High to Low)</option>
                <option>Bathrooms (Low to High)</option>
                <option>Bathrooms (High to Low)</option>
              </select>
            </div>

            <div class="field-group">
              <label class="field-label" for="bedrooms">Bedrooms</label>
              <select id="bedrooms" name="bedrooms">
                <option>Any Number</option>
                <option>Studio</option>
                <option>1+</option>
                <option>2+</option>
                <option>3+</option>
                <option>4+</option>
                <option>5+</option>
                <option>6+</option>
              </select>
            </div>

            <div class="field-group">
              <label class="field-label" for="baths">Baths</label>
              <select id="baths" name="baths">
                <option>Any Number</option>
                <option>1+</option>
                <option>2+</option>
                <option>3+</option>
                <option>4+</option>
                <option>5+</option>
                <option>6+</option>
              </select>
            </div>

            <div class="field-group">
              <label class="field-label" for="minPrice">Min Price</label>
              <input type="number" id="minPrice" name="minPrice" placeholder="$">
            </div>

            <div class="field-group">
              <label class="field-label" for="maxPrice">Max Price</label>
              <input type="number" id="maxPrice" name="maxPrice" placeholder="$">
            </div>
          </form>

          <div class="search-actions">
            <div class="search-helper">
              Tip: You can always call or message directly for a custom list of homes that match your wish list.
            </div>
            <button class="btn btn-primary" type="button" onclick="alert('In a production site, this would send your filters to a listings search.');">
              Search Now
            </button>
          </div>
        </div>

        <div>
          <div class="search-gallery">
            <img src="images/theridge.webp" alt="The Ridge Realty Group logo">
            <img src="images/equalhousing.webp" alt="Equal Housing Opportunity logo">
            <img src="images/r.webp" alt="Realtor logo">
            <img src="images/pahrumvalley.webp" alt="Pahrump Valley Chamber of Commerce logo">
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="gallery">
    <div class="container">
      <div class="section-header">
        <div class="section-kicker">Photo gallery</div>
        <h2 class="section-title">A closer look at life in and around Pahrump.</h2>
        <p class="section-subtitle">
          Homes, neighborhoods, and landscapes that highlight why so many choose this area for their next move.
        </p>
      </div>

      <div class="gallery-grid">
        <figure class="gallery-item large">
          <img src="images/gallery1.webp" alt="Home exterior 1">
          <figcaption class="gallery-caption">
            <div class="gallery-caption-title">Resort-style community living</div>
            <div class="gallery-caption-sub">Sparkling pools, open skies, and room to relax.</div>
          </figcaption>
        </figure>

        <figure class="gallery-item tall">
          <img src="images/gallery2.webp" alt="Home exterior 2">
          <figcaption class="gallery-caption">
            <div class="gallery-caption-title">Sunlit interiors</div>
            <div class="gallery-caption-sub">Bright spaces that welcome you home.</div>
          </figcaption>
        </figure>

        <figure class="gallery-item">
          <img src="images/gallery3.webp" alt="Home exterior 3">
          <figcaption class="gallery-caption">
            <div class="gallery-caption-title">Neighborhood views</div>
            <div class="gallery-caption-sub">Quiet streets with desert and mountain scenery.</div>
          </figcaption>
        </figure>

        <figure class="gallery-item">
          <img src="images/gallery4.webp" alt="Living room">
          <figcaption class="gallery-caption">
            <div class="gallery-caption-title">Comfortable gathering spaces</div>
            <div class="gallery-caption-sub">Living rooms designed for everyday life.</div>
          </figcaption>
        </figure>

        <figure class="gallery-item wide">
          <img src="images/gallery5.webp" alt="Kitchen">
          <figcaption class="gallery-caption">
            <div class="gallery-caption-title">Modern kitchens</div>
            <div class="gallery-caption-sub">Ready for cooking, entertaining, and everything in between.</div>
          </figcaption>
        </figure>

        <figure class="gallery-item">
          <img src="images/gallery6.webp" alt="Dining area">
          <figcaption class="gallery-caption">
            <div class="gallery-caption-title">Dining with a view</div>
            <div class="gallery-caption-sub">Spaces that make every meal feel special.</div>
          </figcaption>
        </figure>

        <figure class="gallery-item tall">
          <img src="images/gallery7.webp" alt="Backyard">
          <figcaption class="gallery-caption">
            <div class="gallery-caption-title">Outdoor living</div>
            <div class="gallery-caption-sub">Backyards made for sunsets and gatherings.</div>
          </figcaption>
        </figure>
      </div>

      <p class="gallery-note">Click any photo to view it larger and get a closer feel for the Pahrump lifestyle.</p>
    </div>
  </section>

  <section id="services">
    <div class="container">
      <div class="section-header">
        <div class="section-kicker">Our services</div>
        <h2 class="section-title">From first–time buyer to seasoned investor.</h2>
        <p class="section-subtitle">
          Whether you’re buying, selling, or exploring investment opportunities, you’ll have a professional team and thoughtful guidance with you the whole way.
        </p>
      </div>

      <div class="services-grid">
        <article class="service-card">
          <div class="service-icon">🏡</div>
          <div class="service-subtitle">Real estate done right</div>
          <h3 class="service-title">Residential focus, personal care.</h3>
          <p class="service-text">
            Feeling unsure about your next move? You don’t have to be. From getting your home ready for the market to navigating offers and inspections, the goal is to make your property experience as smooth and positive as possible.
          </p>
          <p class="service-text">
            Curious about current values, potential updates, or timing your sale? Reach out anytime for a conversation about your property goals.
          </p>
        </article>

        <article class="service-card">
          <div class="service-icon">🏢</div>
          <div class="service-subtitle">Commercial &amp; residential</div>
          <h3 class="service-title">From condos to larger investments.</h3>
          <p class="service-text">
            Looking for a condo, single–family home, or a luxury property? Interested in investment opportunities? The team works across price ranges and property types to align your purchase or sale with your budget and long–term plans.
          </p>
          <p class="service-text">
            Because they live, work, and play in this community, they can help you identify the right place for your hard–earned dollars.
          </p>
        </article>

        <article class="service-card">
          <div class="service-icon">📊</div>
          <div class="service-subtitle">Rely on expertise</div>
          <h3 class="service-title">Answers on financing &amp; affordability.</h3>
          <p class="service-text">
            Have questions about what you can comfortably afford, your credit, or loan options? You’ll be connected with trusted lenders and resources so you can get clear, timely answers.
          </p>
          <p class="service-text">
            The aim is for you to feel informed and confident at every stage—from first call to closing.
          </p>
        </article>
      </div>
    </div>
  </section>

  <section class="contact-section" id="contact">
    <div class="container contact-layout">
      <div class="contact-card">
        <h3>Call or Visit</h3>
        <p>
          Have a question, ready to list, or want to see homes in person? Share a few details and someone from the team will reach out as soon as possible.
        </p>

        <form class="contact-form" onsubmit="event.preventDefault(); alert('In your real deployment, this would send the message to Marci.');">
          <div>
            <label for="name">Name</label>
            <input id="name" type="text" name="name" placeholder="Your full name">
          </div>

          <div>
            <label for="email">Email*</label>
            <input id="email" type="email" name="email" placeholder="you@example.com" required>
          </div>

          <div>
            <label for="message">Message</label>
            <textarea id="message" name="message" placeholder="How can we help?"></textarea>
          </div>

          <button class="btn btn-primary" type="submit">
            Send Message
          </button>

          <p style="font-size:0.75rem; color:#6b7280; margin-top:0.5rem;">
            This is a sample contact form for the redesign. The live site includes spam protection and Google’s Privacy Policy and Terms of Service.
          </p>
        </form>
      </div>

      <div class="contact-info-block">
        <div class="info-group">
          <h4>Marci Metzger - The Ridge Realty Group</h4>
          <p>
            3190 HW-160, Suite F<br>
            Pahrump, Nevada 89048, United States
          </p>
          <p>
            Phone: <a href="tel:12069196886">(206) 919-6886</a>
          </p>
          <a href="https://wa.me/14259412560" target="_blank" class="badge-outline">
            💬 Message us on WhatsApp
          </a>
        </div>

        <div class="info-group">
          <h4>Office Hours</h4>
          <ul class="hours-list">
            <li><span>Open today</span> <span>08:00 am – 07:00 pm</span></li>
            <li><span>Open daily</span> <span>8:00 am – 7:00 pm</span></li>
          </ul>
          <p>
            Appointment times are available outside normal office hours—simply call to schedule.
          </p>
        </div>
      </div>
    </div>
  </section>

  <footer class="site-footer">
    <div class="container footer-inner">
      <div>
        © 2023 Marci Metzger Homes. All rights reserved.
      </div>
    </div>
  </footer>

  <div class="lightbox" id="lightbox">
    <div class="lightbox-inner">
      <img src="" alt="" class="lightbox-img" id="lightboxImg">
      <button class="lightbox-close" id="closeLightbox" aria-label="Close image">×</button>
      <div class="lightbox-caption" id="lightboxCaption"></div>
    </div>
  </div>

  <button class="scroll-top" id="scrollTop" aria-label="Scroll to top">↑</button>

  <script>
    const navToggle = document.getElementById("navToggle");
    const mainNav = document.getElementById("mainNav");
    const scrollTopBtn = document.getElementById("scrollTop");

    navToggle.addEventListener("click", () => {
      mainNav.classList.toggle("nav-open");
    });

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener("click", function (e) {
        const targetId = this.getAttribute("href");
        if (targetId.length > 1) {
          e.preventDefault();
          const el = document.querySelector(targetId);
          if (el) {
            window.scrollTo({
              top: el.offsetTop - 72,
              behavior: "smooth"
            });
          }
          mainNav.classList.remove("nav-open");
        }
      });
    });

    const lightbox = document.getElementById("lightbox");
    const lightboxImg = document.getElementById("lightboxImg");
    const lightboxCaption = document.getElementById("lightboxCaption");
    const closeLightbox = document.getElementById("closeLightbox");

    document.querySelectorAll(".gallery-item img").forEach(img => {
      img.addEventListener("click", () => {
        lightboxImg.src = img.src;
        lightboxImg.alt = img.alt;
        const captionText = img.closest(".gallery-item").querySelector(".gallery-caption-title").textContent;
        lightboxCaption.textContent = captionText;
        lightbox.classList.add("open");
      });
    });

    function hideLightbox() {
      lightbox.classList.remove("open");
      lightboxImg.src = "";
      lightboxCaption.textContent = "";
    }

    closeLightbox.addEventListener("click", hideLightbox);

    lightbox.addEventListener("click", e => {
      if (e.target === lightbox) {
        hideLightbox();
      }
    });

    window.addEventListener("scroll", () => {
      if (window.scrollY > 400) {
        scrollTopBtn.classList.add("show");
      } else {
        scrollTopBtn.classList.remove("show");
      }
    });

    scrollTopBtn.addEventListener("click", () => {
      window.scrollTo({
        top: 0,
        behavior: "smooth"
      });
    });
  </script>
</body>
</html>
