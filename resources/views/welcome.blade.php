<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cimahi Techno Park</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<style>
    html { scroll-behavior: smooth; }
    body, html { margin:0; padding:0; font-family:'Poppins', sans-serif; color:#333; }

    /* Navbar */
    .navbar {
      position: fixed; top:0; width:100%;
      background-color: transparent; transition: background 0.4s, padding 0.4s;
      z-index: 2000;
      padding: 20px 0;
    }
    .navbar.scrolled { background-color: rgba(0,0,0,0.8); padding: 15px 0; }
    .navbar-brand { font-weight:700; color:white !important; }
    .navbar-nav { margin:0 auto; }
    .navbar-nav .nav-link { color:#fff; font-weight:500; margin:0 15px; transition:0.3s; position:relative; }
    .navbar-nav .nav-link:hover { color:#ffc107; transform: translateY(-2px); }
    .navbar-nav .nav-link::after { content:''; position:absolute; bottom:-5px; left:50%; width:0; height:2px; background:#ffc107; transition:0.3s; }
    .navbar-nav .nav-link:hover::after { width:100%; left:0; }
    .navbar-toggler { border:none; z-index:2100; }
    .navbar-toggler-icon { filter:invert(1); }
    .navbar-collapse { transition:0.4s; z-index:1100; }

    /* Overlay */
    #nav-overlay {
      position: fixed; top:0; left:0;
      width:100%; height:100%;
      background: rgba(0,0,0,0.5);
      z-index:1090;
      opacity:0;
      visibility:hidden;
      transition:0.3s;
    }
    #nav-overlay.show { opacity:1; visibility:visible; }

    section { 
      padding:100px 15px 80px 15px; 
    }
    .section-title { font-size:2.5rem; font-weight:700; margin-bottom:20px; position:relative; display:inline-block; }
    .section-title::after { content:''; display:block; width:6rem; height:4px; background:#ffc107; margin-top:10px; }

    /* Hero */
    .hero {
      position: relative; height:100vh;
      background: url('images/ctp.jpg') center/cover no-repeat;
      display:flex; align-items:center; justify-content:center; text-align:center;
      color:white; padding:0 15px; overflow:hidden;
    }
    .hero::before {
      content:""; position:absolute; top:0; left:0;
      width:100%; height:100%;
      background: radial-gradient(circle, rgba(0,0,0,0.2) 0%, rgba(0,0,0,0.6) 100%);
      z-index:1;
    }
    .hero-content {
      position:relative; z-index:2;
      max-width:600px;
      opacity:0; transform:translateY(30px);
      transition: all 1s ease-out;
    }
    .hero-content.show { opacity:1; transform:translateY(0); }
    .hero h1 { font-size:2.5rem; font-weight:700; line-height:1.2; text-shadow:0 4px 15px rgba(0,0,0,0.6); }
    .hero p { color:#f0f0f0; font-size:1.2rem; font-weight:400; text-shadow:0 2px 8px rgba(0,0,0,0.6); }
    .btn-cta { background-color:#ffc107; border:none; color:#333; padding:15px 35px; border-radius:50px; font-weight:700; font-size:1.1rem; transition:0.3s; box-shadow:0 5px 15px rgba(0,0,0,0.2); }
    .btn-cta:hover { transform:translateY(-5px); box-shadow:0 10px 25px rgba(0,0,0,0.4); }
    
    .fade-up { opacity:0; transform:translateY(20px); transition:1s; }
    .fade-up.show { opacity:1; transform:translateY(0); }
    
    .card {
      display: flex;
      flex-direction: column;
      height: 100%;
    }

    .card-body {
      display: flex;
      flex-direction: column;
      flex-grow: 1;
    }

    .card-text {
      flex-grow: 1; 
      margin-bottom: 1rem; 
    }

    .card-body .btn-learn {
      margin-top: auto; 
      width: auto; 
      display: inline-block;  
      align-self: center; 
    }

    .btn-learn {
        transition: transform 0.3s ease,
        box-shadow 0.3s ease;
    }

    .card-img-top {
      height: 200px;
      object-fit: cover;
    }

    .btn-learn:hover {
        transform: scale(1.1);
        box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    }

    @media(max-width:992px){
      .hero h1{ font-size:2.5rem; } 
      .hero p{ font-size:1.2rem; } 
      .btn-cta{ padding:12px 30px; font-size:1rem; } 
      .section-title{ font-size:2rem; }
    }
    @media(max-width:768px){
      .hero{ height:100vh; } 
      .hero h1{ font-size:2rem; } 
      .hero p{ font-size:1rem; } 
      .btn-cta{ padding:12px 25px; font-size:1rem; } 
    }
    @media(max-width:576px){
      .hero{ height:100vh; } 
      .hero h1{ font-size:1.5rem; } 
      .hero p{ font-size:0.9rem; } 
      .btn-cta{ padding:10px 20px; font-size:0.9rem; }
    }

    footer {
      background: #000;
      color: #fff;
      padding: 40px 0;
      text-align: center;
    }
    footer a { color: #ffc107; text-decoration: none; transition: color 0.3s; }
    footer a:hover { color: #fff; }
</style>
</head>
  <body>

  <div id="nav-overlay"></div>
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
      <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
        <ul class="navbar-nav text-center">
          <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="#services">Service</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('login')}}">Login</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <section id="home" class="hero d-flex align-items-center justify-content-center text-center">
    <div class="hero-content">
      <h1 class="fw-bold">Fasilitas Lengkap untuk Berbagai Kegiatan<br><span class="text-warning">di Cimahi Techno Park</span></h1>
      <p class="lead mt-3">Ruang modern, fasilitas lengkap, dan layanan terbaik untuk mendukung seminar, pelatihan, hingga event besar Anda.</p>
      <a href="{{ route('register')}}" class="btn btn-warning btn-lg mt-4 hero-btn btn-cta">Daftar Sekarang</a>
    </div>
  </section>

  <section id="about">
      <div class="container">
        <div class="row align-items-center fade-up">
          <div class="col-md-6 mb-4 mb-md-0">
            <h2 class="section-title">Cimahi Techno Park</h2>
            <p class="lead">Technopark menjadi salah satu prioritas pemerintah periode 2014–2019 yang tertuang dalam Nawacita keenam, yaitu meningkatkan produktivitas dan daya saing bangsa. Salah satu langkahnya adalah membangun Science dan Technopark di berbagai daerah, termasuk Kota Cimahi.</p>
          </div>
          <div class="col-md-6 mb-4">
            <img src="{{ asset('images/ctp2.jpg') }}" alt="Cimahi Techno Park" class="img-fluid rounded shadow-sm">
          </div>
        </div>

        <div class="row align-items-center mb-5 fade-up">
          <div class="col-md-6 order-md-2">
            <p class="lead">Cimahi Techno Park memfasilitasi kegiatan yang berkaitan dengan 16 sub sektor industri kreatif atau yang disebut dengan konsep kolaborasi Penta Helix (Akademisi, Bisnis, Komunitas, Pemerintah dan Media).</p>
          </div>
          <div class="col-md-6 mb-4 mb-md-0 order-md-1">
            <img src="{{ asset('images/ctp3.jpg') }}" alt="Aktivitas Cimahi Techno Park" class="img-fluid rounded shadow-sm">
          </div>
        </div>
      </div>
  </section>

  <section id="services" class="py-5">
    <div class="container">
      <h2 class="section-title text-center mx-auto mb-5 mt-5">Layanan & Program</h2>
      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 text-center">
        
        <div class="col fade-up">
          <div class="card shadow-sm h-100">
            <img src="images/ruangan.jpg" class="card-img-top" alt="Peminjaman Ruangan">
            <div class="card-body">
              <h5 class="card-title">Peminjaman Ruangan</h5>
              <p class="card-text">
                Menyediakan ruangan yang nyaman untuk akademik, workshop, rapat, hingga acara komunitas, 
                dilengkapi fasilitas modern sesuai kebutuhanmu.
              </p>
              {{-- <a href="#" class="btn btn-warning btn-learn">Learn More</a> --}}
            </div>
          </div>
        </div>

        <div class="col fade-up">
          <div class="card shadow-sm h-100">
            <img src="images/kp2.png" class="card-img-top" alt="Kerja Praktik">
            <div class="card-body">
              <h5 class="card-title">Kerja Praktik</h5>
              <p class="card-text">
                Asah keterampilan praktismu dengan pengalaman langsung di proyek industri kreatif dan teknologi.
              </p>
              {{-- <a href="#" class="btn btn-warning btn-learn">Learn More</a> --}}
            </div>
          </div>
        </div>

        <div class="col fade-up">
          <div class="card shadow-sm h-100">
            <img src="images/penelitian.png" class="card-img-top" alt="Penelitian">
            <div class="card-body">
              <h5 class="card-title">Penelitian & Riset Inovatif</h5>
              <p class="card-text">
                Kembangkan ide dan inovasi melalui fasilitas laboratorium dan dukungan riset profesional.
              </p>
              {{-- <a href="#" class="btn btn-warning btn-learn">Learn More</a> --}}
            </div>
          </div>
        </div>

        <div class="col fade-up">
          <div class="card shadow-sm h-100">
            <img src="images/magang.jpg" class="card-img-top" alt="Praktik Kerja Lapangan">
            <div class="card-body">
              <h5 class="card-title">Praktik Kerja Lapangan</h5>
              <p class="card-text">
                Dapatkan pengalaman nyata di lingkungan kerja, sekaligus mengasah kompetensi dan skill profesional.
              </p>
              {{-- <a href="#" class="btn btn-warning btn-learn">Learn More</a> --}}
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <footer>
    <div class="container">
      <p>&copy; 2025 Dibuat oleh Muhamad Aldi Nur Hidayat Putra.</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    const heroContent = document.querySelector('.hero-content');
    const heroObserver = new IntersectionObserver(entries=>{
      entries.forEach(entry=>{
        if(entry.isIntersecting) heroContent.classList.add('show');
        else heroContent.classList.remove('show');
      });
    },{ threshold:0.3 });
    heroObserver.observe(document.querySelector('.hero'));

    const faders = document.querySelectorAll('.fade-up');
    const appearOnScroll = new IntersectionObserver(entries=>{
      entries.forEach(entry=>{
        if(entry.isIntersecting) entry.target.classList.add('show');
        else entry.target.classList.remove('show');
      });
    },{ threshold:0.2, rootMargin:"0px 0px -50px 0px" });
    faders.forEach(fader=>appearOnScroll.observe(fader));

    window.addEventListener('scroll', ()=>{
      const navbar = document.querySelector('.navbar');
      if(window.scrollY > 50) navbar.classList.add('scrolled');
      else navbar.classList.remove('scrolled');
    });

    const navCollapse = document.querySelector('.navbar-collapse'); 
    const navOverlay = document.getElementById('nav-overlay');

    navCollapse.addEventListener('show.bs.collapse', ()=> navOverlay.classList.add('show'));
    navCollapse.addEventListener('hide.bs.collapse', ()=> navOverlay.classList.remove('show'));
    navOverlay.addEventListener('click', ()=> new bootstrap.Collapse(navCollapse, {toggle:true}));

    document.querySelectorAll('a.nav-link[href^="#"]').forEach(link=>{
      link.addEventListener('click', e=>{
        e.preventDefault();
        const target = document.querySelector(link.getAttribute('href'));
        if(!target) return;
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });

        const collapseInstance = bootstrap.Collapse.getInstance(navCollapse);
        if(collapseInstance && navCollapse.classList.contains('show')){
          collapseInstance.hide();
        }
      });
    });
    </script>
  </body>
</html>