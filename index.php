<?php 
include 'important.php';
include 'config.php';

/* Fetch banner slides */
function make_top_slides($conn) {
    $output = '';
    $result = mysqli_query($conn, "SELECT * FROM banner ORDER BY banner_id ASC LIMIT 3");

    if(mysqli_num_rows($result) > 0){
        $count = 0;
        while($row = mysqli_fetch_assoc($result)) {
            $active = ($count == 0) ? 'active' : '';
            $output .= '<div class="slide '.$active.'">';
            $output .= '<img src="image/'.htmlspecialchars($row["banner_image"]).'" alt="'.htmlspecialchars($row["banner_title"]).'">';
            $output .= '<div class="carousel-caption"><h3>'.htmlspecialchars($row["banner_title"]).'</h3></div>';
            $output .= '</div>';
            $count++;
        }
    } else {
        $output .= '<div class="slide active">';
        $output .= '<img src="image/slider2.jpg" alt="Default Slide">';
        $output .= '</div>';
    }
    return $output;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GICW Faisalabad | Govt. Islamia Graduate College for Women</title>

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<style>

/* ================= GLOBAL ================= */
*, *::before, *::after {
  box-sizing: border-box;
}

body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  font-size: 16px;
  line-height: 1.7;
  color: #333;
  background: #f4f6fb;
  overflow-x: hidden;
}

body.preloader-done {
  background: #f4f6fb;
}

p {
  font-size: 16px;
  line-height: 1.8;
  color: #444;
  margin-bottom: 12px;
}

a {
  font-size: 15px;
}

/* ================= PRELOADER ================= */
@keyframes preloaderHide {
  0%, 75% { opacity: 1; visibility: visible; pointer-events: all; }
  100%     { opacity: 0; visibility: hidden;  pointer-events: none; }
}

@keyframes float {
  0%, 100% { transform: translateY(0);     }
  50%       { transform: translateY(-12px); }
}

#preloader {
  position: fixed;
  inset: 0;
  background: #3d1a1a !important;
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 9999;
  animation: preloaderHide 4s ease forwards;
}

.logo-wrapper {
  display: flex;
  flex-direction: column;
  align-items: center;
}

.logo-circle {
  width: 300px;
  height: 300px;
  border-radius: 22px;
  background: #fff;
  display: flex;
  justify-content: center;
  align-items: center;
  box-shadow: 0 12px 40px rgba(0, 0, 0, 0.4);
  animation: float 3s infinite ease-in-out;
}

.logo-circle img {
  width: 250px;
}

.preloader-title {
  color: #fff;
  margin-top: 28px;
  font-size: 22px;
  font-weight: 700;
  text-align: center;
  letter-spacing: 0.5px;
  line-height: 1.5;
  text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
}

.preloader-title span {
  display: block;
  font-size: 16px;
  font-weight: 400;
  color: #ffcccc;
  margin-top: 5px;
}

/* ================= HEADER ================= */
.top-header-bg {
  background: #3d1a1a;
  padding: 18px 0;
  color: #fff;
  border-bottom: 3px solid #2e1212;
}

.header-inner {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 20px;
}

.header-left {
  display: flex;
  align-items: center;
  gap: 18px;
  flex: 1;
}

.header-left img {
  width: 90px;
  flex-shrink: 0;
}

.college-name h1 {
  margin: 0;
  font-size: 36px;
  font-weight: 700;
  text-transform: uppercase;
  line-height: 1.3;
  color: #fff;
}

.college-name p {
  margin: 6px 0 0;
  font-size: 15px;
  color: #ff7261;
  font-weight: 600;
  text-transform: uppercase;
}

.header-right {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 8px;
  flex-shrink: 0;
}

.header-right .social-label {
  font-size: 12px;
  color: #ffcccc;
  text-transform: uppercase;
  letter-spacing: 1px;
  font-weight: 500;
}

.header-social-links {
  display: flex;
  align-items: center;
  gap: 10px;
}

.header-social-links a {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: rgba(255,255,255,0.1);
  color: #fff;
  font-size: 17px;
  text-decoration: none;
  transition: 0.3s;
  border: 1px solid rgba(255,255,255,0.25);
}

.header-social-links a:hover {
  background: #ff7261;
  transform: translateY(-3px);
  border-color: #ff7261;
  color: #fff;
}

.header-contact-info {
  color: #ffcccc;
  font-size: 12px;
}

/* ================= NAV ================= */
.nav-wrapper {
  position: absolute;
  width: 100%;
  z-index: 1000;
}

/* ================= SLIDER ================= */
.slider-container {
  position: relative;
  width: 100%;
  height: 450px;
  overflow: hidden;
  background: #000;
}

.slide {
  position: absolute;
  inset: 0;
  opacity: 0;
  transition: opacity 1.2s ease-in-out;
}

.slide.active {
  opacity: 1;
}

.slide img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  filter: brightness(0.7);
}

/* ================= MARQUEE ================= */
.marquee {
  background: #3d1a1a;
  color: #fff;
  padding: 10px 0;
  font-size: 16px;
  font-weight: 500;
}

/* ================= CONTENT ================= */
.container-fluid-main {
  padding: 60px 40px;
  background: #f4f6fb;
}

h3 {
  border-left: 6px solid #d35612;
  padding-left: 15px;
  color: #02113b;
  margin-bottom: 25px;
  font-weight: 700;
  text-transform: uppercase;
  font-size: 20px;
}

/* ================= QUICK LINKS ================= */
.list-group-item {
  border: none;
  border-bottom: 1px solid #eee;
  margin-bottom: 5px;
  font-size: 15px;       /* was tiny before */
  font-weight: 500;
  color: #333;
  padding: 12px 16px;    /* more comfortable click target */
  transition: 0.3s;
  background: #fff;
  border-radius: 4px;
}

.list-group-item:hover {
  background: #3d1a1a !important;
  color: #fff !important;
  padding-left: 25px;
}

/* ================= PRINCIPAL MESSAGE ================= */
.principal-msg-text {
  font-size: 16px;       /* was inline small size before */
  line-height: 1.9;
  text-align: justify;
  color: #444;
  margin-top: 10px;
}

.principal-img {
  width: 200px;
  border: 6px solid #fff;
  box-shadow: 0 10px 20px rgba(0,0,0,0.12);
  float: left;
  margin: 0 25px 15px 0;
  border-radius: 6px;
}

/* ================= READ MORE BUTTON ================= */
.btn-info {
  background: #d35612;
  border: none;
  padding: 12px 30px;
  border-radius: 5px;
  font-size: 15px;
  font-weight: 600;
  color: #fff;
  transition: 0.3s;
}

.btn-info:hover {
  background: #3d1a1a;
  color: #fff;
  transform: translateY(-3px);
}

/* ================= EVENTS SECTION ================= */
.events-section {
  background: #f4f6fb;
  padding: 0 40px 60px;
}

.event-slider-outer {
  position: relative;
  overflow: hidden;
  width: 100%;
}

.event-slider-track {
  display: flex;
  gap: 25px;
  transition: transform 0.7s ease-in-out;
  will-change: transform;
}

.event-card {
  min-width: calc(33.333% - 17px);
  background: #fff;
  border-radius: 14px;
  overflow: hidden;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
  flex-shrink: 0;
  transition: transform 0.3s, box-shadow 0.3s;
}

.event-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 14px 30px rgba(0, 0, 0, 0.13);
}

.event-card img {
  width: 100%;
  height: 220px;
  object-fit: cover;
}

.event-card .event-content {
  padding: 20px;
}

.event-card .event-content h4 {
  font-size: 17px;
  font-weight: 600;
  color: #02113b;
  margin-bottom: 8px;
  line-height: 1.4;
}

.event-card .event-content .event-date {
  font-size: 14px;
  color: #888;
  margin-bottom: 12px;
}

.event-card .event-content a {
  color: #d35612;
  font-weight: 600;
  text-decoration: none;
  font-size: 15px;
}

.event-card .event-content a:hover {
  color: #3d1a1a;
  text-decoration: underline;
}

/* ================= EVENT NAV BUTTONS ================= */
.event-nav-btn {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  background: #3d1a1a;
  color: #fff;
  border: none;
  width: 42px;
  height: 42px;
  border-radius: 50%;
  font-size: 18px;
  cursor: pointer;
  z-index: 10;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
  transition: background 0.3s;
}

.event-nav-btn:hover {
  background: #d35612;
}

.event-prev-btn { left: -20px; }
.event-next-btn { right: -20px; }

/* ================= EVENT DOTS ================= */
.event-dots {
  text-align: center;
  margin-top: 18px;
}

.event-dot {
  display: inline-block;
  width: 10px;
  height: 10px;
  border-radius: 50%;
  background: #ccc;
  margin: 0 5px;
  cursor: pointer;
  transition: background 0.3s;
}

.event-dot.active {
  background: #d35612;
}

/* ================= SCROLL FADE-IN ================= */
.fade-up {
  opacity: 0;
  transform: translateY(40px);
  transition: opacity 0.7s ease, transform 0.7s ease;
}

.fade-up.visible {
  opacity: 1;
  transform: translateY(0);
}

/* ================= RESPONSIVE ================= */
@media (max-width: 768px) {

  body {
    font-size: 15px;
  }

  .logo-circle {
    width: 200px;
    height: 200px;
  }

  .logo-circle img {
    width: 160px;
  }

  .preloader-title {
    font-size: 17px;
  }

  .header-left img {
    width: 70px;
  }

  .college-name h1 {
    font-size: 15px;
  }

  .header-right {
    text-align: center;
    margin-top: 15px;
  }

  .container-fluid-main {
    padding: 30px 20px;
  }

  .principal-img {
    width: 140px;
    margin: 0 15px 10px 0;
  }

  .principal-msg-text {
    font-size: 15px;
  }

  .event-card {
    min-width: calc(100% - 0px);
  }

  .event-card img {
    height: 220px;
  }

  .events-section {
    padding: 0 20px 40px;
  }

  .list-group-item {
    font-size: 14px;
  }

}

@media (min-width: 769px) and (max-width: 1024px) {
  .event-card {
    min-width: calc(50% - 13px);
  }
}

</style>
</head>

<body>

<!-- ================= PRELOADER ================= -->
<div id="preloader">
  <div class="logo-wrapper">
    <div class="logo-circle">
      <img src="image/logo.png" alt="College Logo">
    </div>
    <p class="preloader-title">
      Govt. Islamia Graduate College For Women
      <span>Eid Gah Road, Faisalabad</span>
    </p>
  </div>
</div>

<!-- ================= HEADER ================= -->
<div class="top-header-bg">
  <div class="container-fluid" style="padding:0 40px;">
    <div class="header-inner">

      <div class="header-left">
        <img src="image/logo.png" alt="College Logo">
        <div class="college-name">
          <h1>Govt. Islamia Graduate College for Women</h1>
          <p>Eidgah Road, Faisalabad</p>
        </div>
      </div>

      <div class="header-right">
        <div class="social-label">Follow Us</div>
        <div class="header-social-links">
          <a href="https://www.facebook.com/..." target="_blank" title="Facebook">
            <i class="fab fa-facebook-f"></i>
          </a>
          <a href="mailto:Info@gicwf.edu.pk" title="Email">
            <i class="fas fa-envelope"></i>
          </a>
          <a href="tel:0419200557" title="Phone">
            <i class="fas fa-phone"></i>
          </a>
        </div>
        <div class="header-contact-info">📍 Eid Gah Road &nbsp;|&nbsp; 📞 041 9200557</div>
      </div>

    </div>
  </div>
</div>

<div class="nav-wrapper">
  <?php include 'main_header.php'; ?>
</div>

<!-- ================= SLIDER ================= -->
<div class="slider-container">
  <?php echo make_top_slides($conn); ?>
</div>

<!-- ================= MARQUEE ================= -->
<div class="marquee">
  <marquee behavior="scroll" direction="left" onmouseover="this.stop();" onmouseout="this.start();">
    ✨ Admission Open for Session 2026 coming soon! |
    📚 Merit Lists of BS Programs have been uploaded. |
    🎓 Proudly serving since 1958. |
    🏆 Academic Excellence &amp; Women Empowerment.
  </marquee>
</div>

<!-- ================= MAIN CONTENT ================= -->
<div class="container-fluid-main">
  <div class="row">

    <!-- Quick Links -->
    <div class="col-md-3">
      <h3>Quick Links</h3>
      <div class="list-group">
        <a href="#"             class="list-group-item">🗓️ Academic Calendar</a>
        <a href="downloads.php" class="list-group-item">📄 Downloads Portal</a>
        <a href="#"             class="list-group-item">🎓 Scholarship Info</a>
        <a href="gallery.php"   class="list-group-item">📸 Campus Gallery</a>
        <a href="#"             class="list-group-item">📋 Admission Forms</a>
      </div>
    </div>

    <!-- Principal's Message -->
    <div class="col-md-5">
      <h3>Principal's Message</h3>
      <?php
        $sql    = "SELECT * FROM principalmsg LIMIT 1";
        $result = mysqli_query($conn, $sql);
        if($row = mysqli_fetch_assoc($result)){
          if(!empty($row['Principal_img'])){
            echo '<img src="admin/upload/'.htmlspecialchars($row['Principal_img']).'" class="principal-img" alt="Principal">';
          }
          echo '<p class="principal-msg-text">'.htmlspecialchars(substr($row['Principal_msg'], 0, 650)).'...</p>';
          echo '<div class="clearfix"></div>';
          echo '<a href="PrincipalMessage.php" class="btn btn-info mt-3">Read Full Message</a>';
        }
      ?>
    </div>

    <!-- Latest News -->
    <div class="col-md-4">
      <?php include "latest-news.php"; ?>
    </div>

  </div>
</div>

<!-- ================= EVENTS SECTION ================= -->
<div class="events-section">
  <h3>Events</h3>

  <div style="position:relative;">
    <button class="event-nav-btn event-prev-btn" id="eventPrevBtn">&#8592;</button>

    <div class="event-slider-outer">
      <div class="event-slider-track" id="eventSliderTrack">

        <?php
          $postResult = mysqli_query($conn,
            "SELECT post_id, title, post_date, post_img
             FROM post
             WHERE status = 1
             ORDER BY post_id DESC
             LIMIT 12"
          );

          if($postResult && mysqli_num_rows($postResult) > 0){
            while($ev = mysqli_fetch_assoc($postResult)){
              $title = htmlspecialchars($ev['title']);
              $id    = (int)$ev['post_id'];
              $ts    = strtotime($ev['post_date']);
              $date  = $ts ? date('d M Y', $ts) : htmlspecialchars($ev['post_date']);
              $img   = !empty($ev['post_img'])
                       ? 'admin/upload/'.htmlspecialchars($ev['post_img'])
                       : 'image/slider2.jpg';

              echo '<div class="event-card">';
              echo '<img src="'.$img.'" alt="'.$title.'" onerror="this.src=\'image/slider2.jpg\'">';
              echo '<div class="event-content">';
              echo '<h4>'.$title.'</h4>';
              echo '<p class="event-date">'.$date.'</p>';
              echo '<a href="post-detail.php?id='.$id.'">Read More &rarr;</a>';
              echo '</div>';
              echo '</div>';
            }
          } else {
            echo '<p style="padding:20px;color:#888;font-size:16px;">No events found.</p>';
          }
        ?>

      </div>
    </div>

    <button class="event-nav-btn event-next-btn" id="eventNextBtn">&#8594;</button>
  </div>

  <div class="event-dots" id="eventDots"></div>
</div>

<?php include "office-links.php"; ?>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

<script>

/* ================= PRELOADER: switch body bg after fade ================= */
window.addEventListener("load", function () {
  setTimeout(function () {
    document.body.classList.add("preloader-done");
  }, 1500); /* switch bg early so no brown bleed */
});

/* ================= TOP SLIDER ================= */
document.addEventListener("DOMContentLoaded", () => {
  const slides = document.querySelectorAll(".slide");
  let current = 0;
  if(slides.length > 1){
    setInterval(() => {
      slides[current].classList.remove("active");
      current = (current + 1) % slides.length;
      slides[current].classList.add("active");
    }, 5000);
  }
});

/* ================= EVENTS SLIDER ================= */
document.addEventListener("DOMContentLoaded", function(){
  (function(){
    const track    = document.getElementById("eventSliderTrack");
    const prevBtn  = document.getElementById("eventPrevBtn");
    const nextBtn  = document.getElementById("eventNextBtn");
    const dotsWrap = document.getElementById("eventDots");

    if(!track) return;
    const cards = track.querySelectorAll(".event-card");
    if(cards.length === 0) return;

    function visibleCount(){
      if(window.innerWidth <= 768)  return 1;
      if(window.innerWidth <= 1024) return 2;
      return 3;
    }

    let currentIndex = 0;
    let autoTimer;

    function buildDots(){
      dotsWrap.innerHTML = "";
      const total = Math.ceil(cards.length / visibleCount());
      for(let i = 0; i < total; i++){
        const d = document.createElement("span");
        d.className = "event-dot" + (i === 0 ? " active" : "");
        d.addEventListener("click", () => { goTo(i); resetTimer(); });
        dotsWrap.appendChild(d);
      }
    }

    function updateDots(){
      dotsWrap.querySelectorAll(".event-dot").forEach((d, i) =>
        d.classList.toggle("active", i === currentIndex)
      );
    }

    function goTo(index){
      const total = Math.ceil(cards.length / visibleCount());
      if(index < 0)      index = total - 1;
      if(index >= total) index = 0;
      currentIndex = index;
      const cardW = cards[0].offsetWidth;
      const gap   = 25;
      const shift = currentIndex * visibleCount() * (cardW + gap);
      track.style.transform = "translateX(-" + shift + "px)";
      updateDots();
    }

    function next(){ goTo(currentIndex + 1); }
    function prev(){ goTo(currentIndex - 1); }

    function resetTimer(){
      clearInterval(autoTimer);
      autoTimer = setInterval(next, 3500);
    }

    buildDots();
    resetTimer();

    prevBtn.addEventListener("click", () => { prev(); resetTimer(); });
    nextBtn.addEventListener("click", () => { next(); resetTimer(); });

    window.addEventListener("resize", () => { buildDots(); goTo(0); });

    track.addEventListener("mouseenter", () => clearInterval(autoTimer));
    track.addEventListener("mouseleave", () => resetTimer());

  })();
});

/* ================= SCROLL FADE-IN ================= */
document.addEventListener("DOMContentLoaded", function(){
  const selectors = [
    '.top-header-bg',
    '.marquee',
    '.container-fluid-main .col-md-3',
    '.container-fluid-main .col-md-5',
    '.container-fluid-main .col-md-4',
    '.events-section',
    '.list-group-item',
    '.office-links-section',
    'footer',
    '.footer'
  ];

  const targets = document.querySelectorAll(selectors.join(','));
  if(!targets.length) return;

  const observer = new IntersectionObserver(function(entries){
    entries.forEach(function(entry){
      if(entry.isIntersecting){
        entry.target.classList.add('visible');
      } else {
        entry.target.classList.remove('visible');
      }
    });
  }, { threshold: 0.1 });

  targets.forEach(function(el){
    el.classList.add('fade-up');
    observer.observe(el);
  });
});

</script>

<?php include 'main_footer.php'; ?>

</body>
</html>