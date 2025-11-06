<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Layanan Kami - Inaklug</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    /* ===== RESET ===== */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      color: #333;
      background-color: #fff;
    }
   /* ===== NAVBAR ===== */
    .navbar {
      width: 100%;
      background: linear-gradient(90deg, #4b006e, #2576ff);
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 60px;
      position: fixed;
      top: 0;
      z-index: 1000;
    }

    .logo {
      position: relative;
      color: #ffffff;
      font-size: 69px;
      font-weight: 500;
      text-transform: lowercase;
      letter-spacing: 2px;
      display: inline-block;
      top: -10px;
      left: 80px;
      font-family: "Arial", sans-serif;
    }

    .logo::before,
    .logo::after {
      content: "";
      position: absolute;
      height: 4px;
      background: #ffffff;
      border-radius: 2px;
    }

    .logo::before {
      width: 60%;
      top: 15px;
      right: 0;
    }

    .logo::after {
      width: 70%;
      bottom: 9px;
      left: 0;
    }

    .navbar ul {
      list-style: none;
      display: flex;
      gap: 60px;
      align-items: center;
    }

    .navbar ul li a {
      color: #fff;
      text-decoration: none;
      font-weight: 500;
      position: relative;
      transition: 0.3s;
    }

    .navbar ul li a:hover::after {
      content: "";
      position: absolute;
      bottom: -5px;
      left: 0;
      width: 100%;
      height: 2px;
      background-color: #fff;
    }

    .menu-home { position: relative; left: -80px; }
    .menu-tentang { position: relative; left: -90px; }
    .menu-layanan { position: relative; left: -100px; }
    .menu-artikel { position: relative; left: -120px; }
    .menu-hubungi { position: relative; left: -130px; }

    .right-section {
      display: flex;
      align-items: center;
      gap: 25px;
      position: relative;
      right: 180px;
    }

    .search-box {
      display: flex;
      align-items: center;
      gap: 10px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.6);
      position: relative;
    }

    .search-box input {
      background: transparent;
      border: none !important;
      outline: none;
      color: #fff;
      font-size: 16px;
      width: 160px;
      box-shadow: none !important;
    }

    .search-box input::placeholder {
      color: rgba(255, 255, 255, 0.8);
      font-style: italic;
    }

    .search-box i {
      color: #fff;
      font-size: 18px;
      cursor: pointer;
    }

    .search-box:focus-within {
      border-bottom: 1px solid #ffde59;
    }

    .btn-online {
      background-color: #0a3c8f;
      color: #fff;
      border: none;
      border-radius: 25px;
      padding: 8px 22px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }

    .btn-online:hover {
      background-color: #0044cc;
      transform: translateY(-2px);
    }

    /* ===== HERO SECTION ===== */
    .hero {
      position: relative;
      width: 100%;
      height: 400px;
      background: url('../image/kantor.jpeg') center/cover no-repeat;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-top: 70px;
    }

    .hero::before {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(75, 0, 110, 0.6);
    }

    .hero h1 {
      position: relative;
      color: #fff;
      font-size: 2.5rem;
      font-weight: 600;
      z-index: 2;
      text-transform: uppercase;
    }

    /* ===== SERVICES SECTION ===== */
    .services-section {
      max-width: 1200px;
      margin: 60px auto;
      padding: 0 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .services-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 30px;
      width: 100%;
    }

    .service-card {
      position: relative;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
      cursor: pointer;
      transition: transform 0.3s ease;
    }

    .service-card:hover {
      transform: translateY(-5px);
    }

    .service-card img {
      width: 100%;
      height: 230px;
      object-fit: cover;
      display: block;
    }

    .service-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(to top right, rgba(75, 0, 110, 0.7), rgba(37, 118, 255, 0.6));
    }

    .service-title {
      position: absolute;
      bottom: 15px;
      left: 20px;
      color: #fff;
      font-size: 1.2rem;
      font-weight: 500;
      text-shadow: 0 2px 5px rgba(0, 0, 0, 0.4);
    }
    /* ===== HUBUNGI KAMI ===== */
    .contact {
      text-align: center;
      padding: 80px 40px;
    }

    .contact h2 {
      font-size: 1.9rem;
      font-weight: 700;
      color: #333;
      margin-bottom: 10px;
    }

    .contact h3 {
      font-size: 1.2rem;
      color: #555;
      margin-bottom: 25px;
    }

    .contact p {
      font-size: 1rem;
      color: #444;
      margin-bottom: 8px;
    }

    .contact-buttons {
      display: flex;
      justify-content: center;
      gap: 25px;
      margin-top: 35px;
    }

    .contact-buttons a {
      display: inline-block;
      padding: 12px 32px;
      border-radius: 40px;
      text-decoration: none;
      font-weight: 500;
      font-size: 1rem;
      transition: all 0.3s ease;
    }

    .btn-lokasi {
      background: linear-gradient(90deg, #4b0082, #3b1fa8, #2684ff);
      color: white;
    }

    .btn-lokasi:hover {
      opacity: 0.9;
    }

    .btn-pesan {
      border: 2px solid #4b0082;
      color: #4b0082;
      background: transparent;
    }

    .btn-pesan:hover {
      background: #4b0082;
      color: white;
    }

    /* ===== FOOTER ===== */
    footer {
      background: linear-gradient(90deg, #2b003f, #3b1fa8, #5b8de6);
      color: white;
      text-align: center;
      padding: 20px 10px;
      font-size: 0.95rem;
    }

    @media (max-width: 768px) {
      .hero h1 { font-size: 2rem; }
      .about p { text-align: justify; }
      .visi-misi { flex-direction: column; }
    }
  </style>
</head>
      }
    }
  </style>
</head>

<body>
  @include('layouts.navbar')

  <section class="hero">
    <h1>LAYANAN KAMI</h1>
  </section>

  <section class="services-section">
    <div class="services-grid">
      <div class="service-card">
        <img src="../image/wisuda.jpeg" alt="Kegiatan Belajar">
        <div class="service-overlay"></div>
        <div class="service-title">Studi S1 - Bachelor</div>
      </div>

      <div class="service-card">
        <img src="../image/master.png" alt="Kegiatan Belajar">">
        <div class="service-overlay"></div>
        <div class="service-title">Studi S2 - Master</div>
      </div>

      <div class="service-card">
        <img src="../image/gunung.jpeg" alt="Kursus">
        <div class="service-overlay"></div>
        <div class="service-title">Kursus Bahasa Asing</div>
      </div>

      <div class="service-card">
        <img src="./image/kursus.png" alt="S3">
        <div class="service-overlay"></div>
        <div class="service-title">Studi S3 - Ph.D</div>
      </div>

      <div class="service-card">
        <img src="../image/studytour.png" alt="Tour">
        <div class="service-overlay"></div>
        <div class="service-title">Study Tour</div>
      </div>

      <div class="service-card">
        <img src="../image/suntik.jpeg" alt="Kegiatan Belajar"
        <div class="service-overlay"></div>
        <div class="service-title"></div>
      </div>
    </div>
  </section>

  <hr class="pemisah">

  <!-- ===== HUBUNGI KAMI ===== -->

<section class="contact" id="hubungi">
  <h2>HUBUNGI KAMI</h2>
  <h3>KANTOR PUSAT</h3>
  <p>Gedung Ir. H. M. Suseno - Jl. R.P Soeroso No.6, Menteng, Jakarta Pusat</p>
  <p>Phone : (+62 21) 398 38706 - Fax: (+62 21) 316 1701</p>
  <p>Hotline: +6281519040071 / +62811998167</p>

  <div class="contact-buttons">
    <a href="#" class="btn-lokasi">LOKASI KAMI</a>
    <a href="#" class="btn-pesan">KIRIM PESAN</a>
  </div>
</section>

  <footer>
    © 2025 Inaklug Indonesia | Hak cipta dilindungi undang-undang
  </footer>
</body>
</html>