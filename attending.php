<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Fityatulkhayr Events</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

/* ===== RESET ===== */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

/* ===== BODY ===== */
body{
    font-family: "Segoe UI", sans-serif;
    background:#f8f5ee;
    color:#333;
    line-height:1.7;
}

/* ===== ISLAMIC BACKGROUND ===== */
body::before{
    content:"";
    position:fixed;
    width:100%;
    height:100%;
    background-image:
    radial-gradient(#caa64b 1px, transparent 1px);
    background-size:25px 25px;
    opacity:0.06;
    z-index:-1;
}

/* ===== HEADER ===== */
.header{
    background:linear-gradient(to right,#5b3d00,#ab7603);
    padding:20px;
    color:white;
    border-bottom:5px solid #d9b25f;
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

.header-content{
    max-width:1200px;
    margin:auto;
    display:flex;
    align-items:center;
    gap:20px;
}

.logo img{
    width:90px;
    height:90px;
    border-radius:50%;
    border:3px solid white;
    object-fit:cover;
    background:white;
}

.header-text h1{
    font-size:2.2rem;
    letter-spacing:1px;
}

.header-text p{
    color:#f5e2a9;
    margin-top:5px;
    font-style:italic;
}

/* ===== NAVIGATION ===== */
.navbar{
    background:#fff;
    padding:15px;
    box-shadow:0 3px 10px rgba(0,0,0,0.08);
}

.navbar ul{
    display:flex;
    justify-content:center;
    gap:25px;
    list-style:none;
    flex-wrap:wrap;
}

.navbar a{
    text-decoration:none;
    color:#6b4b00;
    font-weight:bold;
    transition:0.3s;
}

.navbar a:hover{
    color:#c4931f;
}

/* ===== HERO SECTION ===== */
.hero{
    max-width:1200px;
    margin:50px auto;
    padding:40px;
    background:white;
    border-radius:25px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:40px;
    align-items:center;
}

.hero-image img{
    width:100%;
    border-radius:20px;
    height:400px;
    object-fit:cover;
}

.hero-content h2{
    font-size:2.5rem;
    color:#6b4b00;
    margin-bottom:20px;
}

.hero-content p{
    margin-bottom:20px;
    color:#555;
}

.hero-btn{
    display:inline-block;
    background:#ab7603;
    color:white;
    padding:14px 28px;
    border-radius:40px;
    text-decoration:none;
    font-weight:bold;
    transition:0.3s;
}

.hero-btn:hover{
    background:#6b4b00;
}

/* ===== EVENT SECTION ===== */
.events{
    max-width:1200px;
    margin:60px auto;
    padding:20px;
}

.section-title{
    text-align:center;
    margin-bottom:40px;
}

.section-title h2{
    font-size:2.3rem;
    color:#6b4b00;
}

.section-title p{
    color:#666;
    margin-top:10px;
}

.event-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:30px;
}

/* ===== EVENT CARD ===== */
.event-card{
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
    transition:0.4s;
    border:2px solid #ead5a3;
    position:relative;
}

.event-card:hover{
    transform:translateY(-8px);
}

/* Islamic icon */
.event-card::before{
    content:"☪";
    position:absolute;
    top:15px;
    right:20px;
    font-size:28px;
    color:#d2a84c;
}

.event-card img{
    width:100%;
    height:240px;
    object-fit:cover;
}

.event-content{
    padding:25px;
}

.event-content h3{
    color:#6b4b00;
    margin-bottom:15px;
}

.event-content p{
    color:#666;
    margin-bottom:15px;
}

.event-details{
    margin-bottom:20px;
}

.event-details div{
    margin-bottom:8px;
    color:#444;
}

.event-details i{
    color:#ab7603;
    margin-right:10px;
}

.join-btn{
    display:inline-block;
    padding:12px 20px;
    background:#ab7603;
    color:white;
    border-radius:30px;
    text-decoration:none;
    font-weight:bold;
    transition:0.3s;
}

.join-btn:hover{
    background:#6b4b00;
}

/* ===== WHY ATTEND ===== */
.why-attend{
    background:white;
    margin:70px auto;
    max-width:1200px;
    padding:50px;
    border-radius:25px;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
}

.why-attend h2{
    text-align:center;
    color:#6b4b00;
    margin-bottom:40px;
    font-size:2.2rem;
}

.features{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
}

.feature-box{
    text-align:center;
    padding:25px;
    border-radius:20px;
    background:#faf6ec;
    transition:0.3s;
}

.feature-box:hover{
    transform:translateY(-5px);
}

.feature-box i{
    font-size:45px;
    color:#ab7603;
    margin-bottom:20px;
}

.feature-box h3{
    color:#6b4b00;
    margin-bottom:10px;
}

/* ===== FOOTER ===== */
.footer{
    background:#1d1d1d;
    color:#ccc;
    text-align:center;
    padding:40px 20px;
    margin-top:70px;
}

.footer p{
    margin-bottom:15px;
}

.social-icons a{
    color:#ddd;
    font-size:22px;
    margin:0 12px;
    transition:0.3s;
}

.social-icons a:hover{
    color:#d9b25f;
}

/* ===== RESPONSIVE ===== */
@media(max-width:900px){

    .hero{
        grid-template-columns:1fr;
    }

    .hero-content{
        text-align:center;
    }

}

@media(max-width:700px){

    .header-content{
        flex-direction:column;
        text-align:center;
    }

    .hero-content h2{
        font-size:2rem;
    }

}

</style>
</head>
<body>

<!-- ===== HEADER ===== -->
<header class="header">

    <div class="header-content">

        <div class="logo">
            <img src="images/motion/logo.png" alt="Logo">
        </div>

        <div class="header-text">
            <h1>FITYATULKHAYR FOUNDATION</h1>
            <p>Wema Wako Nuru Yako</p>
        </div>

    </div>

</header>

<!-- ===== NAVBAR ===== -->
<nav class="navbar">

    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="attending.php">Events</a></li>
        <li><a href="gallery.php">Gallery</a></li>
        <li><a href="donate.php">Donate</a></li>
        <li><a href="contact.php">Contact</a></li>
    </ul>

</nav>

<!-- ===== HERO SECTION ===== -->
<section class="hero">

    <div class="hero-image">
        <img src="images/asome_project/TUWAHUDUMIE_05.png" alt="">
    </div>

    <div class="hero-content">

        <h2>Attend Our Islamic Community Events</h2>

        <p>
            Join Fityatulkhayr Foundation in meaningful Islamic gatherings, charity programs,
            educational seminars, youth development sessions and humanitarian activities.
        </p>

        <p>
            Together we strengthen faith, unity, compassion and community development through
            Islamic values and social responsibility.
        </p>

        <a href="#" class="hero-btn">
            <i class="fas fa-calendar-check"></i> Attend Event
        </a>

    </div>

</section>

<!-- ===== EVENTS ===== -->
<section class="events">

    <div class="section-title">
        <h2>Upcoming Islamic Events</h2>
        <p>Participate in our community programs and charitable activities</p>
    </div>

    <div class="event-grid">

        <!-- EVENT 1 -->
        <div class="event-card">

            <img src="images/asome_project/TUWAHUDUMIE.png" alt="">

            <div class="event-content">

                <h3>Ramadhan Food Distribution</h3>

                <p>
                    Support needy families during the holy month of Ramadhan by participating
                    in our food distribution program.
                </p>

                <div class="event-details">
                    <div><i class="fas fa-calendar"></i> 20 March 2026</div>
                    <div><i class="fas fa-clock"></i> 9:00 AM</div>
                    <div><i class="fas fa-location-dot"></i> Dar es Salaam, Tanzania</div>
                </div>

                <a href="#" class="join-btn">
                    Join Event
                </a>

            </div>

        </div>

        <!-- EVENT 2 -->
        <div class="event-card">

            <img src="images/asome_project/TUWAHUDUMIE_03.png" alt="">

            <div class="event-content">

                <h3>Youth Islamic Seminar</h3>

                <p>
                    A motivational and educational seminar focused on Islamic values,
                    leadership and youth empowerment.
                </p>

                <div class="event-details">
                    <div><i class="fas fa-calendar"></i> 15 April 2026</div>
                    <div><i class="fas fa-clock"></i> 2:00 PM</div>
                    <div><i class="fas fa-location-dot"></i> Mbagala, Dar es Salaam</div>
                </div>

                <a href="#" class="join-btn">
                    Join Event
                </a>

            </div>

        </div>

        <!-- EVENT 3 -->
        <div class="event-card">

            <img src="images/asome_project/TUWAHUDUMIE_04.png" alt="">

            <div class="event-content">

                <h3>Community Charity Day</h3>

                <p>
                    Spend time helping orphans, widows and vulnerable families through
                    charity and volunteer activities.
                </p>

                <div class="event-details">
                    <div><i class="fas fa-calendar"></i> 28 May 2026</div>
                    <div><i class="fas fa-clock"></i> 8:30 AM</div>
                    <div><i class="fas fa-location-dot"></i> Kigamboni, Dar es Salaam</div>
                </div>

                <a href="#" class="join-btn">
                    Join Event
                </a>

            </div>

        </div>

    </div>

</section>

<!-- ===== WHY ATTEND ===== -->
<section class="why-attend">

    <h2>Why Attend Our Events?</h2>

    <div class="features">

        <div class="feature-box">
            <i class="fas fa-mosque"></i>
            <h3>Strengthen Faith</h3>
            <p>
                Learn Islamic teachings and grow spiritually through beneficial programs.
            </p>
        </div>

        <div class="feature-box">
            <i class="fas fa-hand-holding-heart"></i>
            <h3>Help Society</h3>
            <p>
                Participate in humanitarian projects and support vulnerable communities.
            </p>
        </div>

        <div class="feature-box">
            <i class="fas fa-users"></i>
            <h3>Build Unity</h3>
            <p>
                Meet people with shared values and strengthen community brotherhood.
            </p>
        </div>

        <div class="feature-box">
            <i class="fas fa-book-quran"></i>
            <h3>Gain Knowledge</h3>
            <p>
                Attend seminars, lectures and educational Islamic sessions.
            </p>
        </div>

    </div>

</section>

<!-- ===== FOOTER ===== -->
<footer class="footer">

    <p>© 2026 Fityatulkhayr Foundation | Wema Wako Nuru Yako</p>

    <div class="social-icons">

        <a href="https://www.instagram.com/fityatulkhayr_foundation/" target="_blank">
            <i class="fab fa-instagram"></i>
        </a>

        <a href="#">
            <i class="fab fa-facebook-f"></i>
        </a>

        <a href="#">
            <i class="fab fa-x-twitter"></i>
        </a>

    </div>

</footer>

</body>
</html>