<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Theme Styles -->
<style>
 root {
    --theme-color: #3B2A3E;    /* main brand color (dark purple) */
    --theme-light: #F7F3F1;    /* light background / sections */
    --theme-pink: #FFD1DC;     /* soft pink accent */
    --theme-accent: #EA9BCB;   /* secondary accent / hover */
    --theme-lilac: #D6C3E2;    /* subtle lilac shade */
    --text-color: #222;        /* primary text color */
    --bg-color: #ffffff;       /* general background */
}



  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: var(--text-color);
    background: var(--bg-color);
    line-height: 1.6;
  }

  a { text-decoration: none; transition: 0.3s; }
  a:hover { opacity: 0.8; }

  .text-theme { color: var(--theme-color) !important; }
  .bg-theme { background: var(--theme-color) !important; color: #fff !important; }

  .btn-theme {
    background: var(--theme-color);
    color: #fff !important;
    border: none;
    border-radius: 30px;
    padding: 0.6rem 1.4rem;
    transition: 0.3s;
  }
  .btn-theme:hover { background: var(--theme-dark); }

  .card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    transition: 0.3s;
  }
  .card:hover { transform: translateY(-5px); }

  footer {
    background: var(--theme-color);
    color: #fff;
    padding: 3rem 1rem;
    margin-top: 3rem;
  }
  footer h5 { font-weight: 600; margin-bottom: 1rem; }
  footer a { color: #fff; }
  footer .copy { margin-top: 1.5rem; font-size: 0.9rem; opacity: 0.8; }
</style>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
