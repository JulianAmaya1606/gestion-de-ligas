<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>LeagueHub — Gestión de Ligas</title>


  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/style.custom.css') }}" />
</head>
<body>

  <!-- NAV -->
  <nav>
    <span class="logo">LeagueHub</span>
    <a href="/login" class="nav-btn">Iniciar sesión</a>
  </nav>

  <!-- HERO -->
  <section class="hero">
    <span class="hero-badge">⚽ Plataforma de gestión deportiva</span>

    <h1 class="hero-title">
      Gestiona tus<br><span>Ligas &amp;</span><br>Equipos
    </h1>

    <p class="hero-sub">
      Administra ligas y equipos desde un solo lugar. Crea, edita y organiza toda la información de tu competición de forma simple y rápida.
    </p>

    <div class="cta-group">
      <!-- BOTÓN PRINCIPAL → /login -->
      <a href="/login" class="btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
          <polyline points="10 17 15 12 10 7"/>
          <line x1="15" y1="12" x2="3" y2="12"/>
        </svg>
        Acceder al panel
      </a>
      <a href="#features" class="btn-ghost">Ver funciones</a>
    </div>

    <div class="stats">
      <div class="stat">
        <div class="stat-num">CRUD</div>
        <div class="stat-label">Ligas</div>
      </div>
      <div class="stat-divider"></div>
      <div class="stat">
        <div class="stat-num">CRUD</div>
        <div class="stat-label">Equipos</div>
      </div>
      <div class="stat-divider"></div>
      <div class="stat">
        <div class="stat-num">100%</div>
        <div class="stat-label">Control total</div>
      </div>
    </div>
  </section>

  <!-- FEATURES -->
  <section class="features" id="features">
    <p class="section-label">¿Qué puedes hacer?</p>
    <h2 class="section-title">Todo lo que necesitas</h2>

    <div class="cards">
      <!-- Ligas -->
      <div class="card">
        <div class="card-icon">
          <svg viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
        </div>
        <h3>Gestión de Ligas</h3>
        <p>Crea, consulta, edita y elimina ligas. Mantén toda la información de cada competición organizada y actualizada.</p>
      </div>

      <!-- Equipos -->
      <div class="card">
        <div class="card-icon">
          <svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 6-6h6a6 6 0 0 1 6 6v1"/><circle cx="17" cy="8" r="3"/></svg>
        </div>
        <h3>Gestión de Equipos</h3>
        <p>Administra los equipos de cada liga. Agrega nuevos, modifica sus datos o dálos de baja cuando sea necesario.</p>
      </div>

      <!-- Relación -->
      <div class="card">
        <div class="card-icon">
          <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M17.5 17.5m-2.5 0a2.5 2.5 0 1 0 5 0a2.5 2.5 0 1 0 -5 0"/></svg>
        </div>
        <h3>Ligas y Equipos vinculados</h3>
        <p>Cada equipo pertenece a una liga. La relación entre tablas te da visibilidad completa de tu estructura deportiva.</p>
      </div>
    </div>
  </section>

  <!-- CTA BOTTOM -->
  <section class="cta-bottom">
    <p class="section-label">Listo para empezar</p>
    <h2>Empieza a gestionar<br>hoy mismo</h2>
    <p>Accede al panel de administración y toma el control de tus ligas y equipos en minutos.</p>

    <!-- BOTÓN SECUNDARIO → /login -->
    <a href="/login" class="btn-primary">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
        <polyline points="10 17 15 12 10 7"/>
        <line x1="15" y1="12" x2="3" y2="12"/>
      </svg>
      Ir al login
    </a>
  </section>

  <!-- FOOTER -->
  <footer>
    <span class="logo">LeagueHub</span>
    <p>©️ 2026 · Plataforma de gestión de ligas y equipos</p>
  </footer>

</body>
</html>