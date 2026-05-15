<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&family=Noto+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="style.css"/>
</head>
<body id="adminbody">

  <header class="admin-header">
    <div class="admin-header-container">
      <button class="burger-btn" id="burgerBtn">
        <span></span>
        <span></span>
        <span></span>
      </button>
      <div class="admin-logo">
        <img src="images/logowhite.png" alt="Logo" class="admin-logo-img"/>
      </div>
      <div class="admin-user-menu" id="adminUserMenu">
        <button class="admin-user-btn" id="adminUserBtn" aria-label="Menu utilisateur">
          <svg class="admin-user-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="8" r="4"/>
            <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
          </svg>
        </button>
        <div class="admin-dropdown" id="adminDropdown">
          <a href="#" id="adminLogoutBtn" class="admin-logout-link">
            Déconnexion
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="logout-icon">
              <path d="M10 17l5-5-5-5"/>
              <path d="M15 12H3"/>
              <path d="M21 21V3"/>
            </svg>
          </a>
        </div>
      </div>
    </div>
  </header>

  <div class="dashboard-layout">
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <aside class="sidebar">
      <nav class="sidebar-nav">

        <div class="sidebar-active-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 10.5L12 3l9 7.5V21a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1v-10.5z"/>
          </svg>
          Tableau de bord
        </div>

        <p class="sidebar-section-label">GESTION</p>

        <div class="sidebar-item has-arrow">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
          Équipements
          <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
        </div>

        <div class="sidebar-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          Affectations
        </div>

        <div class="sidebar-item has-arrow">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
          Maintenance
          <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
        </div>

        <div class="sidebar-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M12 1v4M12 19v4M4.22 4.22l2.83 2.83M16.95 16.95l2.83 2.83M1 12h4M19 12h4M4.22 19.78l2.83-2.83M16.95 7.05l2.83-2.83"/></svg>
          Interventions
        </div>

        <div class="sidebar-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          Utilisateurs
        </div>

        <div class="sidebar-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a3 3 0 0 1 6 0v2"/><path d="M3 11h18"/></svg>
          Services
        </div>

        <p class="sidebar-section-label">RAPPORTS</p>

        <div class="sidebar-item has-arrow">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
          Rapports
          <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
        </div>

        <div class="sidebar-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
          Exportations
        </div>

        <p class="sidebar-section-label">PARAMÈTRES</p>

        <div class="sidebar-item has-arrow">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M4.93 4.93a10 10 0 0 0 0 14.14"/></svg>
          Paramètres
          <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
        </div>

        <div class="sidebar-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          Logs système
        </div>
        

      </nav>
    </aside>

    <main class=" dash-main">
      <section class="dash-title-area">
        <div class="dash-title-area_container">
           <div class="dash-title-area">
            <div>
              <h1 class="dash-title">Tableau de bord</h1>
              <p class="dash-subtitle">Bienvenue, voici un aperçu de votre <span class="highlight">parc informatique</span></p>
            </div>
          </div>
        </div>
      </section>
     <section class="dash-top-row">
        <div class="dash-top-row_container">
           <div class="dash-top-row-content">
            <div class="kpi-area">
              <div class="kpi-card">
                <div class="kpi-icon kpi-icon--orange">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                </div>
                <div class="kpi-body">
                  <span class="kpi-label">ÉQUIPEMENTS TOTAUX</span>
                  <span class="kpi-value">1,245</span>
                  <span class="kpi-trend kpi-trend--up">+12 ce mois</span>
                </div>
                <svg class="kpi-sparkline" viewBox="0 0 80 30" fill="none"><polyline points="0,25 15,20 28,22 40,15 55,10 68,13 80,5" stroke="#ff8c00" stroke-width="2" fill="none" opacity="0.7"/></svg>
              </div>

              <div class="kpi-card">
                <div class="kpi-icon kpi-icon--orange">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <div class="kpi-body">
                  <span class="kpi-label">AFFECTATIONS</span>
                  <span class="kpi-value">842</span>
                  <span class="kpi-trend kpi-trend--up">+8 ce mois</span>
                </div>
                <svg class="kpi-sparkline" viewBox="0 0 80 30" fill="none"><polyline points="0,28 15,22 28,24 40,18 55,14 68,16 80,8" stroke="#ff8c00" stroke-width="2" fill="none" opacity="0.7"/></svg>
              </div>

              <div class="kpi-card">
                <div class="kpi-icon kpi-icon--orange">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                </div>
                <div class="kpi-body">
                  <span class="kpi-label">INTERVENTIONS</span>
                  <span class="kpi-value">156</span>
                  <span class="kpi-trend kpi-trend--down">-5 ce mois</span>
                </div>
                <svg class="kpi-sparkline" viewBox="0 0 80 30" fill="none"><polyline points="0,5 15,10 28,8 40,14 55,18 68,15 80,22" stroke="#ff8c00" stroke-width="2" fill="none" opacity="0.7"/></svg>
              </div>

              <div class="kpi-card">
                <div class="kpi-icon kpi-icon--orange">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <div class="kpi-body">
                  <span class="kpi-label">TAUX DE DISPONIBILITÉ</span>
                  <span class="kpi-value">98%</span>
                  <span class="kpi-trend kpi-trend--up">+2% ce mois</span>
                </div>
                <svg class="kpi-sparkline" viewBox="0 0 80 30" fill="none"><polyline points="0,20 15,18 28,15 40,12 55,8 68,7 80,5" stroke="#ff8c00" stroke-width="2" fill="none" opacity="0.7"/></svg>
              </div>
            </div>

            <div class="alerts-panel">
              <div class="panel-header">
                <span class="panel-title">ALERTES</span>
                <a href="#" class="panel-link">Voir tout</a>
              </div>
              <div class="alert-item">
                <div class="alert-dot alert-dot--red"></div>
                <div class="alert-body">
                  <p class="alert-msg">3 équipements en panne</p>
                  <p class="alert-sub">Nécessitent une intervention</p>
                </div>
                <span class="alert-time">10 min</span>
              </div>
              <div class="alert-item">
                <div class="alert-dot alert-dot--orange"></div>
                <div class="alert-body">
                  <p class="alert-msg">5 maintenances prévues</p>
                  <p class="alert-sub">Dans les 7 prochains jours</p>
                </div>
                <span class="alert-time">1 h</span>
              </div>
              <div class="alert-item">
                <div class="alert-dot alert-dot--gray"></div>
                <div class="alert-body">
                  <p class="alert-msg">2 licences expirent bientôt</p>
                  <p class="alert-sub">Pensez à renouveler</p>
                </div>
                <span class="alert-time">3 h</span>
              </div>
            </div>
          </div>
        </div>
     </section>
     <section class="dash-mid-row">
        <div class="dash-mid-row_container">
           <div class="dash-mid-row-content">

            <div class="panel donut-panel">
              <div class="panel-header">
                <span class="panel-title">Équipements par catégorie</span>
                <a href="#" class="panel-link">Voir tout</a>
              </div>
              <div class="donut-body">
                <div class="donut-wrap">
                  <svg viewBox="0 0 120 120" class="donut-svg">
                    <circle cx="60" cy="60" r="45" fill="none" stroke="#1a1a1a" stroke-width="18"/>
                    <circle cx="60" cy="60" r="45" fill="none" stroke="#2a2a2a" stroke-width="18" stroke-dasharray="16.96 266.04" stroke-dashoffset="0" transform="rotate(-90 60 60)"/>
                    <circle cx="60" cy="60" r="45" fill="none" stroke="#5a3a00" stroke-width="18" stroke-dasharray="25.43 257.57" stroke-dashoffset="-16.96" transform="rotate(-90 60 60)"/>
                    <circle cx="60" cy="60" r="45" fill="none" stroke="#c97f0a" stroke-width="18" stroke-dasharray="28.27 254.73" stroke-dashoffset="-42.39" transform="rotate(-90 60 60)"/>
                    <circle cx="60" cy="60" r="45" fill="none" stroke="#ff8c00" stroke-width="18" stroke-dasharray="56.55 226.45" stroke-dashoffset="-70.69" transform="rotate(-90 60 60)"/>
                    <circle cx="60" cy="60" r="45" fill="none" stroke="#ffae42" stroke-width="18" stroke-dasharray="155.51 127.49" stroke-dashoffset="-127.23" transform="rotate(-90 60 60)"/>
                    <text x="60" y="55" text-anchor="middle" fill="#fff" font-family="Rajdhani,sans-serif" font-size="18" font-weight="700">1,245</text>
                    <text x="60" y="70" text-anchor="middle" fill="#8fa8c8" font-family="Noto Sans,sans-serif" font-size="8">Total</text>
                  </svg>
                </div>
               <div class="donut-legend">
                <div class="legend-item"><span class="legend-dot" style="background:#ffae42"></span><span class="legend-label">Ordinateurs</span><span class="legend-val">684 (55%)</span></div>
                <div class="legend-item"><span class="legend-dot" style="background:#ff8c00"></span><span class="legend-label">Imprimantes</span><span class="legend-val">245 (20%)</span></div>
                <div class="legend-item"><span class="legend-dot" style="background:#c97f0a"></span><span class="legend-label">Serveurs</span><span class="legend-val">120 (10%)</span></div>
                <div class="legend-item"><span class="legend-dot" style="background:#5a3a00"></span><span class="legend-label">Périphériques</span><span class="legend-val">110 (9%)</span></div>
                <div class="legend-item"><span class="legend-dot" style="background:#2a2a2a"></span><span class="legend-label">Autres</span><span class="legend-val">86 (6%)</span></div>
              </div>
              </div>
            </div>

            <div class="panel chart-panel">
              <div class="panel-header">
                <span class="panel-title">Évolution des interventions</span>
                <select class="chart-select"><option>Ce mois</option><option>3 mois</option></select>
              </div>
              <div class="chart-area">
                <svg viewBox="0 0 380 160" class="line-chart-svg" preserveAspectRatio="none">
                  <defs>
                    <linearGradient id="lineGrad" x1="0" y1="0" x2="0" y2="1">
                      <stop offset="0%" stop-color="#ff8c00" stop-opacity="0.3"/>
                      <stop offset="100%" stop-color="#ff8c00" stop-opacity="0"/>
                    </linearGradient>
                  </defs>
                  
                  <line x1="0" y1="130" x2="380" y2="130" stroke="#1e2d42" stroke-width="1"/>
                  <line x1="0" y1="97"  x2="380" y2="97"  stroke="#1e2d42" stroke-width="1"/>
                  <line x1="0" y1="65"  x2="380" y2="65"  stroke="#1e2d42" stroke-width="1"/>
                  <line x1="0" y1="32"  x2="380" y2="32"  stroke="#1e2d42" stroke-width="1"/>
                  
                  <text x="0" y="134" fill="#8fa8c8" font-size="9" font-family="Noto Sans,sans-serif">0</text>
                  <text x="0" y="101" fill="#8fa8c8" font-size="9" font-family="Noto Sans,sans-serif">10</text>
                  <text x="0" y="69"  fill="#8fa8c8" font-size="9" font-family="Noto Sans,sans-serif">20</text>
                  <text x="0" y="36"  fill="#8fa8c8" font-size="9" font-family="Noto Sans,sans-serif">30</text>
                  
                  <path d="M14,120 C30,110 50,115 70,100 C90,85 105,90 125,75 C145,60 160,70 180,55 C200,40 215,65 235,50 C255,35 270,45 290,30 C310,20 330,40 350,15 L350,130 L14,130 Z" fill="url(#lineGrad)"/>
                  <polyline points="14,120 40,110 70,100 100,85 125,75 150,68 180,55 205,62 235,50 265,38 290,30 320,22 350,15" fill="none" stroke="#ff8c00" stroke-width="2.5" stroke-linejoin="round"/>
                  
                  <circle cx="14"  cy="120" r="3.5" fill="#ff8c00"/>
                  <circle cx="70"  cy="100" r="3.5" fill="#ff8c00"/>
                  <circle cx="125" cy="75"  r="3.5" fill="#ff8c00"/>
                  <circle cx="180" cy="55"  r="3.5" fill="#ff8c00"/>
                  <circle cx="235" cy="50"  r="3.5" fill="#ff8c00"/>
                  <circle cx="290" cy="30"  r="3.5" fill="#ff8c00"/>
                  <circle cx="350" cy="15"  r="3.5" fill="#ff8c00"/>

                  <text x="5"   y="148" fill="#8fa8c8" font-size="9" font-family="Noto Sans,sans-serif">01 Mai</text>
                  <text x="60"  y="148" fill="#8fa8c8" font-size="9" font-family="Noto Sans,sans-serif">07 Mai</text>
                  <text x="118" y="148" fill="#8fa8c8" font-size="9" font-family="Noto Sans,sans-serif">14 Mai</text>
                  <text x="175" y="148" fill="#8fa8c8" font-size="9" font-family="Noto Sans,sans-serif">21 Mai</text>
                  <text x="330" y="148" fill="#8fa8c8" font-size="9" font-family="Noto Sans,sans-serif">28 Mai</text>
                </svg>
              </div>
            </div>


            <div class="panel quick-panel">
              <div class="panel-header">
                <span class="panel-title">ACTIONS RAPIDES</span>
              </div>
              <div class="quick-actions">
                <button class="quick-btn">
                  <span class="quick-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                  </span>
                  Ajouter un équipement
                </button>
                <button class="quick-btn">
                  <span class="quick-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                  </span>
                  Planifier une maintenance
                </button>
                <button class="quick-btn">
                  <span class="quick-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                  </span>
                  Créer une intervention
                </button>
                <button class="quick-btn">
                  <span class="quick-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                  </span>
                  Ajouter un utilisateur
                </button>
              </div>
            </div>
          </div>
        </div>
     </section>
     <section class="dash-bit-row">
        <div class="dash-bot-row_container">
          <div class="dash-bot-row-content">
            <div class="panel table-panel">
              <div class="panel-header">
                <span class="panel-title">Interventions récentes</span>
                <a href="#" class="panel-link">Voir tout</a>
              </div>
              <div class="intervention-list">
                <div class="interv-item">
                  <span class="interv-badge interv-badge--red">✕</span>
                  <div class="interv-body">
                    <p class="interv-title">Remplacement disque dur</p>
                    <p class="interv-sub">PC-0456 • Bureau 304</p>
                  </div>
                  <span class="interv-date">28 Mai 2025</span>
                  <span class="status-pill status-pill--blue">En cours</span>
                </div>
                <div class="interv-item">
                  <span class="interv-badge interv-badge--green">✓</span>
                  <div class="interv-body">
                    <p class="interv-title">Installation imprimante</p>
                    <p class="interv-sub">IMP-0123 • Service RH</p>
                  </div>
                  <span class="interv-date">27 Mai 2025</span>
                  <span class="status-pill status-pill--green">Terminée</span>
                </div>
                <div class="interv-item">
                  <span class="interv-badge interv-badge--orange">!</span>
                  <div class="interv-body">
                    <p class="interv-title">Problème d'affichage</p>
                    <p class="interv-sub">PC-0789 • Bureau 102</p>
                  </div>
                  <span class="interv-date">27 Mai 2025</span>
                  <span class="status-pill status-pill--orange">En attente</span>
                </div>
                <div class="interv-item">
                  <span class="interv-badge interv-badge--blue">⚙</span>
                  <div class="interv-body">
                    <p class="interv-title">Maintenance préventive</p>
                    <p class="interv-sub">SRV-001 • Salle serveurs</p>
                  </div>
                  <span class="interv-date">26 Mai 2025</span>
                  <span class="status-pill status-pill--purple">Planifiée</span>
                </div>
              </div>
            </div>


            <div class="panel table-panel">
              <div class="panel-header">
                <span class="panel-title">Affectations récentes</span>
                <a href="#" class="panel-link">Voir tout</a>
              </div>
              <div class="affect-list">
                <div class="affect-item">
                  <div class="avatar">
                    <img src="images/logo.png" alt="">
                  </div>
                  <div class="affect-body">
                    <p class="affect-name">Ikram MERIAHI</p>
                    <p class="affect-sub">PC-0456</p>
                  </div>
                  <span class="affect-service">Service Production</span>
                  <span class="affect-date">26 Mai 2025</span>
                  <button class="affect-more">⋮</button>
                </div>
                <div class="affect-item">
                  <div class="avatar">
                    <img src="images/logo.png" alt="">
                  </div>                  <div class="affect-body">
                    <p class="affect-name">Meriem Maria BENZIAR</p>
                    <p class="affect-sub">PC-0789</p>
                  </div>
                  <span class="affect-service">Service Finance</span>
                  <span class="affect-date">27 Mai 2025</span>
                  <button class="affect-more">⋮</button>
                </div>
                <div class="affect-item">
                  <div class="avatar">
                    <img src="images/logo.png" alt="">
                  </div>                  <div class="affect-body">
                    <p class="affect-name">Meriem Rym MALEK</p>
                    <p class="affect-sub">PC-0222</p>
                  </div>
                  <span class="affect-service">Service Comptabilité</span>
                  <span class="affect-date">27 Mai 2025</span>
                  <button class="affect-more">⋮</button>
                </div>
                <div class="affect-item">
                  <div class="avatar">
                    <img src="images/logo.png" alt="">
                  </div>                  <div class="affect-body">
                    <p class="affect-name">Aya BENLETIF</p>
                    <p class="affect-sub">PC-0666</p>
                  </div>
                  <span class="affect-service">Service RH</span>
                  <span class="affect-date">26 Mai 2025</span>
                  <button class="affect-more">⋮</button>
                </div>
              </div>
            </div>


            <div class="panel resume-panel">
              <div class="panel-header">
                <span class="panel-title">RÉSUMÉ DU PARC</span>
              </div>
              <div class="resume-body">
                <div class="resume-donut-wrap">
                  <svg viewBox="0 0 100 100" class="resume-donut">
                    
                    <circle cx="50" cy="50" r="36" fill="none" stroke="#1a2a40" stroke-width="14"/>
                    <circle cx="50" cy="50" r="36" fill="none" stroke="#ff8c00" stroke-width="14" stroke-dasharray="6.78 219.22" stroke-dashoffset="0" transform="rotate(-90 50 50)"/>
                    <circle cx="50" cy="50" r="36" fill="none" stroke="#ef4444" stroke-width="14" stroke-dasharray="2.71 223.29" stroke-dashoffset="-6.78" transform="rotate(-90 50 50)"/>
                    <circle cx="50" cy="50" r="36" fill="none" stroke="rgb(251, 125, 7)" stroke-width="14" stroke-dasharray="215.43 10.57" stroke-dashoffset="-9.49" transform="rotate(-90 50 50)"/>
                    
                    <text x="50" y="46" text-anchor="middle" fill="#fff" font-family="Rajdhani,sans-serif" font-size="16" font-weight="700">98%</text>
                    <text x="50" y="58" text-anchor="middle" fill="#8fa8c8" font-family="Noto Sans,sans-serif" font-size="7">Disponibilité</text>
                  </svg>
                </div>
                <div class="resume-legend">
                  <div class="resume-legend-item"><span class="rl-dot" style="background:rgb(251, 125, 7)"></span><span class="rl-label">En service</span><span class="rl-val">1,220</span></div>
                  <div class="resume-legend-item"><span class="rl-dot" style="background:#ef4444"></span><span class="rl-label">En panne</span><span class="rl-val">15</span></div>
                  <div class="resume-legend-item"><span class="rl-dot" style="background:#ff8c00"></span><span class="rl-label">En maintenance</span><span class="rl-val">10</span></div>
                </div>
              </div>
              <button class="rapport-btn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:15px;height:15px">
                  <rect x="2" y="16" width="4" height="6" fill="currentColor" stroke="none"/>
                  <rect x="8" y="11" width="4" height="11" fill="currentColor" stroke="none"/>
                  <rect x="14" y="6" width="4" height="16" fill="currentColor" stroke="none"/>
                  <polyline points="4 10 10 6 16 3 20 1" stroke="currentColor" stroke-width="2" fill="none"/>
                  <polyline points="17 1 20 1 20 4" stroke="currentColor" stroke-width="2" fill="none"/>
                </svg>              Voir le rapport complet
              </button>
            </div>

          </div>
        </div>
     </section>      
    </main>
  </div>

  <script src="admin.js"></script>
</body>
</html>