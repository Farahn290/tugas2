<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tentang Kami - Inaklug</title>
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
      height: 420px;
      background: linear-gradient(
          rgba(75, 0, 110, 0.5),
          rgba(37, 118, 255, 0.3)
        ),
        url('../image/kami.jpg') center/cover no-repeat;
      display: flex;
      align-items: flex-end;
      justify-content: flex-start;
      margin-top: 65px;
      padding: 50px 120px;
    }

    .hero h1 {
      position: relative;
      color: #fff;
      font-size: 2.8rem;
      font-weight: 700;
      text-transform: uppercase;
      z-index: 2;
    }

    /* ===== PROFIL SECTION ===== */
    .container {
      width: 90%;
      max-width: 1200px;
      margin: 120px auto 80px; /* jarak atas dan bawah */
      padding-left: 40px;      /* jarak kiri lebih kecil agar konten lebih ke kiri */
      padding-right: 40px;
    }

    .about {
      max-width: 1000px;
      text-align: left;
    }

    .about h2 {
      color: #46074E;
      font-size: 1.8rem;
      margin-bottom: 20px;
      text-transform: uppercase;
    }

    .about p {
      font-size: 1.1rem;
      color: #555;
      line-height: 1.8;
      margin-bottom: 50px;
    }

    .about-images {
      display: flex;
      justify-content: space-between;  
      align-items: center;
      flex-wrap: nowrap;
      gap: 30px;
    }

    .about-images img {
      flex: 1;                /* ❗ Masing-masing gambar otomatis ambil ruang sama besar */
      height: 300px;
      object-fit: cover;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }

    .about-images img:hover {
      transform: scale(1.03);
    }

    /* ===== TAMBAHAN UNTUK VISI & MISI ===== */
    .visi-misi {
      display: flex;
      justify-content: space-between;
      gap: 40px;
      flex-wrap: wrap;
      margin-top: 60px;
    }

    .visi, .misi {
      flex: 1;
      min-width: 300px;
    }

    .visi h3, .misi h3 {
      color: #46074E;
      font-size: 1.5rem;
      margin-bottom: 15px;
      text-transform: uppercase;
    }

    .visi p, .misi p {
      font-size: 1.05rem;
      color: #555;
      line-height: 1.8;
    }
    
    /* Tombol layanan kami */
    .btn-layanan {
      display: inline-block;
      margin-top: 40px;
      padding: 12px 35px;
      font-size: 16px;
      font-weight: 600;
      text-decoration: none;
      color: #007bff; /* teks biru */
      border: 2px solid;
      border-image: linear-gradient(to right, #6c2eb9, #00aaff) 1;
      border-radius: 30px;
      transition: all 0.3s ease;
    }

    /* Hover efek gradasi */
    .btn-layanan:hover {
      background: linear-gradient(to right, #6c2eb9, #00aaff);
      color: #fff;
      border-color: transparent;
    }

    /* Posisikan tombol di tengah bawah section */
    .tombol-layanan-container {
      text-align: left;
      margin-top: 60px;
      margin-bottom: 100px;
      padding-left: 370px; /* geser sedikit dari kiri */
    }



    /* Garis pemisah di bawah tombol */
    .pemisah {
      border: none;
      border-top: 1px solid #ddd;
      width: 85%;
      margin: 80px auto;
    }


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

<body>
  @include('layouts.navbar')

  <!-- HERO SECTION -->
  <section class="hero">
    <h1>TENTANG KAMI</h1>
  </section>

  <!-- ABOUT / PROFIL -->
  <section class="about container">
    <h2>PROFIL</h2>
    <p>
      Didirikan pada tahun 2018, ini membuktikan bahwa INAKLUG merupakan konsultan pendidikan internasional
      yang berpengalaman, terbesar, terpercaya dan juga memiliki jam terbang tinggi untuk melayani para anak-anak
      muda Indonesia untuk menuntut ilmu di berbagai negara maju dunia.
    </p>

    <div class="about-images">
      <img src="../image/visi.png" alt="Tour" />
      <img src="../image/misi.png" alt="Tour" /> 
    </div>

    <!-- ===== TAMBAHAN VISI & MISI ===== -->
    <div class="visi-misi">
      <div class="visi">
        <h3>VISI</h3>
        <p>
          Membangun Sumber Daya Indonesia yang mempunyai daya saing tinggi, tangguh secara internasional untuk menghadapi
          persaingan di era globalisasi serta membangun karakter pemimpin Indonesia masa depan yang tangguh, mandiri, dan profesional.
        </p>
      </div>

      <div class="misi">
        <h3>MISI</h3>
        <p>
          Memfasilitasi siswa Indonesia untuk mengenyam pendidikan di berbagai perguruan tinggi di lebih dari 25 negara maju di dunia
          dengan layanan yang profesional.
        </p>
      </div>
    </div>
  </section>

  <div class="tombol-layanan-container">
  <a href="layanan.html" class="btn-layanan">LAYANAN KAMI</a>
</div>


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
