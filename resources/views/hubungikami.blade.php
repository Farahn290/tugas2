<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hubungi Kami - Inaklug</title>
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

/* ===== GARIS ATAS & BAWAH ===== */
.logo::before,
    .logo::after {
      content: "";
      position: absolute;
      height: 4px;
      background: #ffffff;
      border-radius: 2px;
    }

    /* Garis atas (di atas huruf "g") */
    .logo::before {
      width: 60%;
      top: 15px;
      right: 0;
    }

    /* Garis bawah (di bawah huruf "k") */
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

/* ===== ATUR JARAK MASING-MASING MENU ===== */
.menu-home {
  position: relative;
  left: -80px; /* tetap */
}

.menu-tentang {
  position: relative;
  left: -90px; /* geser ke kanan */
}

.menu-layanan {
  position: relative;
  left: -100px; /* geser ke kanan */
}

.menu-artikel {
  position: relative;
  left: -120px; /* geser ke kanan */
}

.menu-hubungi {
  position: relative;
  left: -130px; /* geser ke kanan */
}

/* ===== SEARCH DAN BUTTON ===== */
.right-section {
  display: flex;
  align-items: center;
  gap: 25px;
  position: relative;
  right: 180px; /* atur jarak dari kanan navbar */
}

/* ====== KOTAK PENCARIAN ====== */
.search-box {
  display: flex;
  align-items: center;
  gap: 10px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.6);
  position: relative;
}

/* ====== TEKS INPUT ====== */
.search-box input {
  background: transparent;
  border: none !important;  /* pastikan hilang semua border */
  outline: none;
  color: #fff;
  font-size: 16px;
  width: 160px;
  box-shadow: none !important;  /* kadang garis kedua berasal dari shadow */
}

/* Placeholder */
.search-box input::placeholder {
  color: rgba(255, 255, 255, 0.8);
  font-style: italic;
}

/* ====== IKON KACA PEMBESAR ====== */
.search-box i {
  color: #fff;
  font-size: 18px;
  cursor: pointer;
}

/* ====== Efek fokus ====== */
.search-box:focus-within {
  border-bottom: 1px solid #ffde59;
}




/* ====== IKON DI SEBELAH KANAN ====== */
.search-box input {
  background: transparent;   
  border: none;              
  outline: none;             
  color: #fff;              
  font-size: 16px;           
  width: 160px;             
  border-bottom: 1px solid rgba(255, 255, 255, 0.6); /* Garis tipis bawah */
  padding-bottom: 5px; /* beri jarak agar teks tidak menempel ke garis */
  transition: border-color 0.3s ease;
}

.search-box input:focus {
  border-bottom: 1px solid #ffde59; /* warna garis berubah saat fokus */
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

    /* ===== HERO ===== */
    .hero {
      margin-top: 90px;
      position: relative;
      height: 350px;
      background: url('https://images.unsplash.com/photo-1509395176047-4a66953fd231?auto=format&fit=crop&w=1500&q=80') center/cover no-repeat;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
    }

    .hero::before {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(90deg, rgba(70,7,78,0.8), rgba(91,43,255,0.5), rgba(38,132,255,0.3));
    }

    .hero h1 {
      position: relative;
      font-size: 2rem;
      font-weight: 600;
      z-index: 2;
    }

    /* ===== FORM SECTION ===== */
    .contact-section {
      padding: 80px 60px;
      max-width: 1100px;
      margin: auto;
    }

    .contact-section h2 {
      font-size: 1.5rem;
      margin-bottom: 40px;
      color: #333;
    }

    form.contact-form {
      display: flex;
      flex-direction: column;
      gap: 25px;
    }

    .form-row {
      display: flex;
      gap: 25px;
      flex-wrap: wrap;
    }

    .form-group {
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    label {
      font-size: 0.9rem;
      font-weight: 500;
      margin-bottom: 6px;
    }

    input, textarea {
      border: none;
      border-bottom: 1px solid #ccc;
      padding: 10px 0;
      outline: none;
      font-size: 0.95rem;
      color: #333;
    }

    input::placeholder, textarea::placeholder {
      color: #bbb;
    }

    textarea {
      resize: none;
      border-bottom: 1px solid #ccc;
    }

    button {
      background: linear-gradient(90deg, #46074E, #5b2bff, #2684ff);
      color: white;
      border: none;
      border-radius: 30px;
      padding: 12px 35px;
      font-weight: 600;
      cursor: pointer;
      align-self: flex-start;
      transition: 0.3s;
    }

    button:hover {
      opacity: 0.9;
    }

    footer {
      text-align: center;
      padding: 25px;
      background: #f0f0f0;
      font-size: 0.9rem;
      color: #555;
      margin-top: 50px;
    }

    @media (max-width: 768px) {
      .form-row {
        flex-direction: column;
      }
    }
  </style>
</head>

<body>
  @include('layouts.navbar')

  <!-- HERO -->
  <section class="hero">
    <h1>HUBUNGI KAMI</h1>
  </section>

  <!-- CONTACT FORM -->
  <section class="contact-section">
    <h2>KIRIM PESAN</h2>
    <form class="contact-form">
      <div class="form-row">
        <div class="form-group">
          <label>Nama*</label>
          <input type="text" placeholder="Nama lengkap Anda" required>
        </div>
        <div class="form-group">
          <label>E-Mail*</label>
          <input type="email" placeholder="Alamat E-mail Anda" required>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Perusahaan / Organisasi</label>
          <input type="text" placeholder="Nama Perusahaan / Organisasi">
        </div>
        <div class="form-group">
          <label>Telepon</label>
          <input type="text" placeholder="Nomor Telepon Anda">
        </div>
      </div>

      <div class="form-group">
        <label>Pesan</label>
        <textarea rows="5" placeholder="Tulis pesan Anda di sini..."></textarea>
      </div>

      <button type="submit">Kirim Pesan</button>
    </form>
  </section>

  <footer>
    © 2025 Inaklug Indonesia | Hak cipta dilindungi undang-undang
  </footer>
</body>
</html>
