<?php

// ===== DATABASE CONNECTION =====
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "fityatulkhayr_db"
);

// ===== CHECK CONNECTION =====
if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

// ===== FETCH EVENTS =====
$sql = "SELECT * FROM events ORDER BY id DESC";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Fityatulkhayr Events</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

/* ===== RESET ===== */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

/* ===== BODY ===== */
body{
    font-family:"Segoe UI",sans-serif;
    background:#f8f5ee;
    color:#333;
    overflow-x:hidden;
}

/* ===== ISLAMIC PATTERN ===== */
body::before{
    content:"";
    position:fixed;
    width:100%;
    height:100%;
    background-image:
    radial-gradient(#d4b063 1px, transparent 1px);
    background-size:25px 25px;
    opacity:0.06;
    z-index:-1;
}

/* ===== HEADER ===== */
.header{
    background:linear-gradient(to right,#5a3b00,#ab7603);
    padding:20px;
    border-bottom:5px solid #d4b063;
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

.header-container{
    max-width:1200px;
    margin:auto;
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
}

.logo-section{
    display:flex;
    align-items:center;
    gap:20px;
}

.logo-section img{
    width:90px;
    height:90px;
    border-radius:50%;
    border:3px solid white;
    background:white;
    object-fit:cover;
}

.logo-text h1{
    color:white;
    font-size:2rem;
}

.logo-text p{
    color:#f5e3b0;
    margin-top:5px;
    font-style:italic;
}

/* ===== NAVBAR ===== */
.navbar{
    background:white;
    padding:15px;
    box-shadow:0 3px 10px rgba(0,0,0,0.08);
}

.navbar ul{
    display:flex;
    justify-content:center;
    gap:30px;
    list-style:none;
    flex-wrap:wrap;
}

.navbar ul li a{
    text-decoration:none;
    color:#6b4b00;
    font-weight:bold;
    transition:0.3s;
}

.navbar ul li a:hover{
    color:#c99722;
}

/* ===== HERO ===== */
.hero{
    max-width:1200px;
    margin:50px auto;
    background:white;
    border-radius:30px;
    overflow:hidden;
    box-shadow:0 8px 25px rgba(0,0,0,0.1);
    display:grid;
    grid-template-columns:1fr 1fr;
    align-items:center;
}

.hero-image img{
    width:100%;
    height:500px;
    object-fit:cover;
}

.hero-content{
    padding:50px;
}

.hero-content h2{
    font-size:2.8rem;
    color:#6b4b00;
    margin-bottom:20px;
}

.hero-content p{
    color:#555;
    line-height:1.8;
    margin-bottom:20px;
}

.hero-btn{
    display:inline-block;
    padding:14px 28px;
    background:#ab7603;
    color:white;
    text-decoration:none;
    border-radius:40px;
    font-weight:bold;
    transition:0.3s;
}

.hero-btn:hover{
    background:#5a3b00;
}

/* ===== TITLE ===== */
.section-title{
    text-align:center;
    margin-top:70px;
}

.section-title h2{
    color:#6b4b00;
    font-size:2.5rem;
}

.section-title p{
    color:#777;
    margin-top:10px;
}

/* ===== EVENT SECTION ===== */
.events-container{
    max-width:1300px;
    margin:50px auto;
    padding:20px;
}

.events-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(340px,1fr));
    gap:35px;
}

/* ===== EVENT CARD ===== */
.event-card{
    background:white;
    border-radius:25px;
    overflow:hidden;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
    transition:0.4s;
    position:relative;
    border:2px solid #ecd9a9;
}

.event-card:hover{
    transform:translateY(-10px);
    box-shadow:0 15px 30px rgba(0,0,0,0.18);
}

/* Islamic icon */
.event-card::before{
    content:"☪";
    position:absolute;
    top:15px;
    right:20px;
    font-size:28px;
    color:#d4b063;
    z-index:2;
}

.event-card img{
    width:100%;
    height:260px;
    object-fit:cover;
}

.event-content{
    padding:25px;
}

.event-content h3{
    color:#6b4b00;
    margin-bottom:15px;
    font-size:1.5rem;
}

.event-content p{
    color:#666;
    margin-bottom:20px;
    line-height:1.7;
}

/* ===== DETAILS ===== */
.event-details{
    margin-bottom:20px;
}

.detail-item{
    display:flex;
    align-items:center;
    gap:12px;
    margin-bottom:12px;
    color:#444;
}

.detail-item i{
    color:#ab7603;
    width:20px;
}

/* ===== BUTTON ===== */
.join-btn{
    display:inline-block;
    padding:12px 22px;
    background:#ab7603;
    color:white;
    text-decoration:none;
    border-radius:30px;
    font-weight:bold;
    transition:0.3s;
}

.join-btn:hover{
    background:#5a3b00;
}

/* ===== EMPTY ===== */
.empty{
    text-align:center;
    background:white;
    padding:60px;
    border-radius:25px;
    color:#666;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

.empty i{
    font-size:70px;
    color:#d4b063;
    margin-bottom:20px;
}

/* ===== FOOTER ===== */
.footer{
    background:#1c1c1c;
    color:#ccc;
    text-align:center;
    padding:50px 20px;
    margin-top:80px;
}

.footer p{
    margin-bottom:15px;
}

.social-icons a{
    color:#ddd;
    margin:0 12px;
    font-size:22px;
    transition:0.3s;
}

.social-icons a:hover{
    color:#d4b063;
}

/* ===== RESPONSIVE ===== */
@media(max-width:900px){

    .hero{
        grid-template-columns:1fr;
    }

    .hero-content{
        text-align:center;
    }

    .hero-content h2{
        font-size:2.2rem;
    }

}

@media(max-width:700px){

    .header-container{
        flex-direction:column;
        text-align:center;
        gap:20px;
    }

    .logo-section{
        flex-direction:column;
    }

    .hero-content{
        padding:30px;
    }

}

</style>
</head>
<body>

<!-- ===== HEADER ===== -->
<header class="header">

    <div class="header-container">

        <div class="logo-section">

            <img src="images/motion/logo.png" alt="Logo">

            <div class="logo-text">
                <h1>FITYATULKHAYR FOUNDATION</h1>
                <p>Wema Wako Nuru Yako</p>
            </div>

        </div>

    </div>

</header>

<!-- ===== NAVIGATION ===== -->
<nav class="navbar">

    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="gallery.php">Gallery</a></li>
        <li><a href="event.php">Events</a></li>
        <li><a href="donate.php">Donate</a></li>
        <li><a href="contact.php">Contact</a></li>
    </ul>

</nav>

<!-- ===== HERO ===== -->
<section class="hero">

    <div class="hero-image">
        <img src="images/asome_project/TUWAHUDUMIE_05.png" alt="">
    </div>

    <div class="hero-content">

        <h2>Islamic Community Events</h2>

        <p>
            Welcome to Fityatulkhayr Foundation Events Page.
            Discover our Islamic seminars, charity activities,
            youth empowerment programs, food distributions,
            volunteer activities and humanitarian events.
        </p>

        <p>
            Together we build unity, compassion and positive
            community impact through Islamic values and service.
        </p>

        <a href="admin_event.php" class="hero-btn">
            <i class="fas fa-calendar-plus"></i>
            Add New Event
        </a>

    </div>

</section>

<!-- ===== SECTION TITLE ===== -->
<div class="section-title">

    <h2>Upcoming Events</h2>

    <p>
        Participate in our Islamic programs and community activities
    </p>

</div>

<!-- ===== EVENTS ===== -->
<div class="events-container">

<?php
if(mysqli_num_rows($result) > 0){
?>

<div class="events-grid">

<?php
while($row = mysqli_fetch_assoc($result)){
?>

    <div class="event-card">

        <img src="uploads/<?php echo $row['image']; ?>" alt="">

        <div class="event-content">

            <h3>
                <?php echo $row['title']; ?>
            </h3>

            <p>
                <?php echo $row['description']; ?>
            </p>

            <div class="event-details">

                <div class="detail-item">
                    <i class="fas fa-calendar"></i>
                    <?php echo $row['event_date']; ?>
                </div>

                <div class="detail-item">
                    <i class="fas fa-clock"></i>
                    <?php echo $row['event_time']; ?>
                </div>

                <div class="detail-item">
                    <i class="fas fa-location-dot"></i>
                    <?php echo $row['location']; ?>
                </div>

            </div>

            <a href="#" class="join-btn">
                <i class="fas fa-handshake"></i>
                Attend Event
            </a>

        </div>

    </div>

<?php
}
?>

</div>

<?php
}else{
?>

<div class="empty">

    <i class="fas fa-calendar-xmark"></i>

    <h2>No Events Available Yet</h2>

    <p style="margin-top:15px;">
        Admin can add upcoming Islamic events from the admin panel.
    </p>

</div>

<?php
}
?>

</div>

<!-- ===== FOOTER ===== -->
<footer class="footer">

    <p>
        © 2026 Fityatulkhayr Foundation | Wema Wako Nuru Yako
    </p>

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