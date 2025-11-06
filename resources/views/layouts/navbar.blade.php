<nav class="navbar">
  <div class="logo">KLUG</div>

  <ul class="nav-links">
    <li><a href="{{ route('home') }}" class="{{ \Route::is('home') ? 'active' : '' }}">Home</a></li>
    <li><a href="{{ route('tentang') }}" class="{{ \Route::is('tentang') ? 'active' : '' }}">Tentang Kami</a></li>
    <li><a href="{{ route('layanan') }}" class="{{ \Route::is('layanan') ? 'active' : '' }}">Layanan Kami</a></li>
    <li><a href="{{ route('artikel') }}" class="{{ \Route::is('artikel') ? 'active' : '' }}">Artikel</a></li>
    <li><a href="{{ route('hubungi') }}" class="{{ \Route::is('hubungi') ? 'active' : '' }}">Hubungi Kami</a></li>
  </ul>

  <div class="right-section">
    <div class="search-box">
      <i class="fa-solid fa-magnifying-glass"></i>
      <input type="text" placeholder="Cari sesuatu..." />
    </div>
    <button class="btn-online">Daftar Online</button>
  </div>
</nav>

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

/* Tombol */
.btn-online {
  background-color: #ffd700;
  color: #333;
  border: none;
  padding: 8px 18px;
  border-radius: 30px;
  font-weight: 600;
  cursor: pointer;
  transition: 0.3s ease;
}

.btn-online:hover {
  background-color: #ffea4d;
  transform: scale(1.05);
}

/* Responsive */
@media (max-width: 992px) {
  .navbar {
    flex-direction: column;
    gap: 10px;
    padding: 15px 30px;
  }

  .nav-links {
    flex-wrap: wrap;
    justify-content: center;
    gap: 15px;
  }

  .right-section {
    flex-direction: column;
    gap: 10px;
  }
}
</style>
