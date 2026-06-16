<?php
require_once 'includes/config.php';

// DATABASE CONNECTION
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "fityatulkhayr_db"
);

// CHECK CONNECTION
if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

// QUERY
$sql = "SELECT * FROM gallery ORDER BY id DESC";

$result = mysqli_query($conn,$sql);

?>  

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Fityatulkhayr Islamic Gallery</title>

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
    background:#f8f4ea;
    color:#333;
    line-height:1.6;
    overflow-x:hidden;
}

/* ===== ISLAMIC BACKGROUND ===== */
body::before{
    content:"";
    position:fixed;
    width:100%;
    height:100%;
    background-image:
    radial-gradient(#c9a24d 1px, transparent 1px);
    background-size:24px 24px;
    opacity:0.07;
    z-index:-1;
}

/* ===== HEADER ===== */
.header{
    background:linear-gradient(to right,#5b3b00,#ab7603);
    padding:20px;
    border-bottom:5px solid #d8b15d;
    box-shadow:0 4px 15px rgba(0,0,0,0.2);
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
    letter-spacing:1px;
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
    font-size:16px;
}

.navbar ul li a:hover{
    color:#c9951d;
}

/* ===== HERO ===== */
.hero{
    max-width:1200px;
    margin:50px auto;
    padding:50px;
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:40px;
    align-items:center;
    background:white;
    border-radius:30px;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
}

.hero-image img{
    width:100%;
    border-radius:20px;
    height:450px;
    object-fit:cover;
}

.hero-content h2{
    font-size:2.8rem;
    color:#6b4b00;
    margin-bottom:20px;
}

.hero-content p{
    margin-bottom:20px;
    color:#555;
    font-size:17px;
}

.hero-btn{
    display:inline-block;
    padding:14px 30px;
    background:#ab7603;
    color:white;
    text-decoration:none;
    border-radius:40px;
    transition:0.3s;
    font-weight:bold;
}

.hero-btn:hover{
    background:#5b3b00;
}

/* ===== SECTION TITLE ===== */
.section-title{
    text-align:center;
    margin-top:60px;
}

.section-title h2{
    font-size:2.5rem;
    color:#6b4b00;
}

.section-title p{
    color:#777;
    margin-top:10px;
}

/* ===== GALLERY ===== */
.gallery-container{
    max-width:1300px;
    margin:50px auto;
    padding:20px;
}

.gallery-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:30px;
}

/* ===== CARD ===== */
.gallery-card{
    background:white;
    border-radius:25px;
    overflow:hidden;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
    transition:0.4s;
    border:2px solid #ecd9a9;
    position:relative;
}

.gallery-card:hover{
    transform:translateY(-8px);
    box-shadow:0 12px 30px rgba(0,0,0,0.2);
}

/* Islamic Decoration */
.gallery-card::before{
    content:"☪";
    position:absolute;
    top:15px;
    right:18px;
    font-size:28px;
    color:#d8b15d;
    z-index:1;
}

.gallery-card img{
    width:100%;
    height:260px;
    object-fit:cover;
}

/* ===== CONTENT ===== */
.card-content{
    padding:25px;
}

.card-content h3{
    color:#6b4b00;
    margin-bottom:12px;
    font-size:1.4rem;
}

.card-content p{
    color:#666;
    margin-bottom:20px;
    font-size:15px;
}

/* ===== TAG ===== */
.gallery-tag{
    display:inline-block;
    background:#f5e6b8;
    color:#6b4b00;
    padding:10px 18px;
    border-radius:30px;
    font-weight:bold;
    font-size:14px;
}

.gallery-tag i{
    margin-right:6px;
}

/* ===== EMPTY ===== */
.empty{
    text-align:center;
    padding:60px;
    background:white;
    border-radius:20px;
    color:#666;
    font-size:20px;
}

/* ===== FOOTER ===== */
.footer{
    background:#1d1d1d;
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
    font-size:22px;
    margin:0 12px;
    transition:0.3s;
}

.social-icons a:hover{
    color:#d8b15d;
    transform:translateY(-4px);
}

/* ===== RESPONSIVE ===== */
@media(max-width:900px){

    .hero{
        grid-template-columns:1fr;
        padding:30px;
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

    .hero{
        margin:20px;
    }

    .section-title h2{
        font-size:2rem;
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
        <li><a href="events.php">Events</a></li>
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

        <h2>Islamic Charity Gallery</h2>

        <p>
            Welcome to the Fityatulkhayr Foundation Gallery where moments
            of kindness, unity, Islamic charity and humanitarian support
            are shared with the community.
        </p>

        <p>
            Explore our activities including food distribution, Islamic
            education, volunteer programs, youth empowerment and charity events.
        </p>

        <a href="admin_gallery.php" class="hero-btn">
            <i class="fas fa-image"></i>
            Upload New Picture
        </a>

    </div>

</section>

<!-- ===== TITLE ===== -->
<div class="section-title">

    <h2>Our Recent Activities</h2>

    <p>
        Moments captured from our Islamic community programs and charity event
    </p>

</div>

<!-- ===== GALLERY ===== -->
<div class="gallery-container">

<?php
if(mysqli_num_rows($result) > 0){
?>

    <div class="gallery-grid">

    <?php
    while($row = mysqli_fetch_assoc($result)){
    ?>

        <div class="gallery-card">

            <img src="uploads/<?php echo $row['image']; ?>" alt="">

            <div class="card-content">

                <h3>
                    <?php echo $row['title']; ?>
                </h3>

                <p>
                    <?php echo $row['description']; ?>
                </p>

                <span class="gallery-tag">

                    <i class="fas fa-heart"></i>

                    <?php echo $row['category']; ?>
                </span>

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

    <i class="fas fa-image"
    style="font-size:60px;color:#c9a24d;margin-bottom:20px;"></i>

    <h3>No Gallery Images Uploaded Yet</h3>

    <p style="margin-top:10px;">
        Admin can upload pictures from the admin panel.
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