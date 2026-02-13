<?php
  $nombreImagen_b = "libs/images/pru/DNV.png";
  $imagenBase64_b = "data:image/png;base64," . base64_encode(file_get_contents($nombreImagen_b));
  $nombreImagen_1 = "libs/images/rep/rc-logo-rep-3.svg";
  $imagenBase64_1 = "data:image/svg;base64," . base64_encode(file_get_contents($nombreImagen_1));
  $nombreImagen_2 = "libs/images/rep/rc-logo-rep-2.svg";
  $imagenBase64_2 = "data:image/svg;base64," . base64_encode(file_get_contents($nombreImagen_2));
  $nombreImagen_3 = "libs/images/rep/escudo-nl2.svg";
  $imagenBase64_3 = "data:image/svg;base64," . base64_encode(file_get_contents($nombreImagen_3));
  $nombreImagen_4 = "libs/images/rep/rc-logo-rep-footer.svg";
  $imagenBase64_4 = "data:image/svg;base64," . base64_encode(file_get_contents($nombreImagen_4));
  $imagenBase64_5 = "data:image/png;base64," . base64_encode(file_get_contents($sign));
  $fecha = $data_day." de ".$monthName." de ".$data_year;
  ?>

<style>
:root{
  --orange: #FD7B01;
  --text: #333;
  --muted: #b25b00;
  --bg: #fff;
  --max-width: 1100px;
  --font-sans: 'Montserrat', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
}

*{box-sizing: border-box}
html,body{height:100%}
body{
  margin:0;
  font-family: var(--font-sans);
  background: var(--bg);
  color: var(--text);
  -webkit-font-smoothing:antialiased;
  -moz-osx-font-smoothing:grayscale;
  line-height:1.35;
}

/* HERO */
.hero{
  position: relative;
  background: var(--orange);
  color: white;
  padding: 3.2rem 0 0;
  overflow: visible;
}

/* The SVG curved shape sits inside header but we keep it at top */
.hero-shape{
  position:absolute;
  left:0;
  right:0;
  top:0;
  width:100%;
  height:180px;
  display:block;
  z-index:0;
}

/* Centered big titles */
.hero-content{
  position: relative;
  z-index: 2;
  max-width: var(--max-width);
  margin: 0 auto;
  padding: 2.2rem 1.25rem 4rem;
  text-align:center;
}

.hero-content h1{
  font-size: clamp(1.6rem, 3.4vw, 2.8rem);
  margin: 0.2rem 0 0.4rem;
  font-weight:700;
  letter-spacing: 0.6px;
  text-shadow: 0 1px 0 rgba(0,0,0,0.05);
}

.hero-content h2{
  margin:0;
  font-size: clamp(1.8rem, 4vw, 3.6rem);
  font-weight:900;
  line-height:1;
}

/* Main content container */
.sheet{
  max-width: var(--max-width);
  margin: 1.5rem auto 3rem;
  padding: 2rem 2.2rem;
}

/* Table header labels */
.table-header{
  display:grid;
  grid-template-columns: 70px 1fr 160px;
  align-items:center;
  margin-bottom: 1.2rem;
  color: var(--orange);
  font-weight:700;
  font-size: 1.05rem;
}

.table-header .col{
  padding: 0.25rem 0;
}

/* List (rows) */
.tarifas-list{
  list-style: none;
  padding:0;
  margin:0;
  display:block;
}

.tarifas-list li{
  display:grid;
  grid-template-columns: 70px 1fr 160px;
  gap: 1rem;
  align-items:start;
  padding: 0.9rem 0;
  border-bottom: 0px solid rgba(0,0,0,0.03);
}

/* Number column */
.no{
  color: var(--orange);
  font-weight:700;
  font-size: 1.05rem;
  padding-top:4px;
}

/* Trámite column */
.tramite strong{
  display:block;
  color: #bf4f00;
  text-transform: uppercase;
  letter-spacing: 0.6px;
  font-weight:700;
  font-size: .95rem;
}

.tramite .small{
  margin-top:0.5rem;
  color: #8e4d08;
  font-weight:500;
  font-size: .9rem;
}

/* Cost column */
.costo{
  justify-self:end;
  font-weight:700;
  color: var(--orange);
  font-size: 1rem;
  text-align:right;
}

/* Footer notes */
.footnotes{
  margin-top: 2.2rem;
  font-size: 0.95rem;
  color: #bf4f00;
  text-align:center;
  padding: 0 1rem;
}

.footnotes .important{
  margin-top: 1rem;
  font-weight:700;
  text-transform: uppercase;
  letter-spacing: 0.6px;
}

/* Responsive behavior */
@media (max-width: 860px){
  .table-header, .tarifas-list li{
    grid-template-columns: 40px 1fr;
  }
  .costo{
    grid-column: 1 / -1;
    justify-self:flex-start;
    text-align:left;
    margin-top: 0.35rem;
    color: var(--muted);
    font-weight:700;
  }
  .table-header .costo-title{ display:none; }
  .hero-shape{ height: 140px; }
  .hero-content{ padding-bottom: 3rem; }
}

@media (max-width:420px){
  .hero-content h2{ font-size: 1.6rem; }
  .hero-content h1{ font-size: 1rem; }
  .sheet{ padding: 1rem; }
  .tramite strong{ font-size: .92rem; }
  .tramite .small{ font-size: .85rem;}
} 
</style>

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Tarifas Año 2025 - Gobierno NL</title>

  <!-- Tipografía similar (puedes cambiarla si quieres) -->
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;700;900&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header class="hero">
    <!-- SVG para la forma curva -->
    <svg class="hero-shape" viewBox="0 0 1440 300" preserveAspectRatio="none" aria-hidden="true">
      <path d="M0,0 H1440 V120 Q720 240 0 120 Z" fill="#FD7B01"></path>
    </svg>

    <div class="hero-content">
      <h1>Gobierno del Estado de Nuevo León</h1>
      <h2>Tarifas Año 2025</h2>
    </div>
  </header>

  <main class="sheet">
    <div class="table-header">
      <div class="col no-title">No.</div>
      <div class="col tramite-title">Trámite</div>
      <div class="col costo-title">Costo</div>
    </div>


    <?php foreach ($precio_docs as $precio_doc):?>
          <ol class="tarifas-list">
      <li>
        <div class="no"><?php echo $precio_doc['id'] ?>.</div>
        <div class="tramite">
          <strong> <?php echo $precio_doc['Name'] ?> </strong>
          <!-- <div class="small">Los menores a 7 años, es GRATUITO incluye copia CERTIFICADA</div> -->
        </div>
        <div class="costo">$ <?php echo $precio_doc['price'] ?></div>
      </li>

    <?php endforeach?>

    <div class="footnotes">
      <p>** FUENTE ART 270 DE LA LEY DE HACIENDA DEL ESTADO DE NUEVO LEÓN.</p>
      <p class="important">IMPORTANTE: SI TE COBRAN MÁS DE LO AQUÍ INDICADO, DENUNCIALO A LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL (WASHINGTON NO. 2000, COLONIA OBRERA)</p>
    </div>