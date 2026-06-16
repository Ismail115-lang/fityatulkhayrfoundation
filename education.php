<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Education Support | Fityatulkhayr Foundation</title>

</head>
<style>
    /* ========= RESET ========= */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: "Segoe UI", Tahoma, sans-serif;
    background: #f5f7f6;
    color: #222;
    line-height: 1.6;
}

/* ========= HEADER ========= */
header {
    background: #004d40;
    color: #fff;
    text-align: center;
    padding: 20px 0;
}

header h1 {
    font-size: 1.6rem;
    letter-spacing: 1px;
}

/* ========= HERO ========= */
.hero {
    background: linear-gradient(rgba(0,77,64,0.85), rgba(0,77,64,0.85));
    color: #fff;
    text-align: center;
    padding: 80px 20px;
}

.hero h1 {
    font-size: 2.5rem;
    margin-bottom: 10px;
}

.hero p {
    font-size: 1.1rem;
    opacity: 0.9;
}

/* ========= CONTAINER ========= */
.container {
    width: 90%;
    max-width: 1100px;
    margin: 50px auto;
}

/* ========= SECTIONS ========= */
.section {
    margin-bottom: 40px;
}

.section h2 {
    font-size: 1.6rem;
    margin-bottom: 15px;
    color: #004d40;
    position: relative;
}

.section h2::after {
    content: "";
    width: 50px;
    height: 3px;
    background: #ab7603;
    display: block;
    margin-top: 8px;
}

.section p {
    color: #555;
    font-size: 0.95rem;
}

/* ========= CARDS ========= */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.card {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    border-left: 4px solid #ab7603;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    transition: 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
}

.card h3 {
    color: #004d40;
    margin-bottom: 10px;
    font-size: 1.2rem;
}

.card p {
    font-size: 0.9rem;
    color: #555;
}

/* ========= CTA ========= */
.cta {
    background: #004d40;
    color: #fff;
    text-align: center;
    padding: 60px 20px;
}

.cta h2 {
    margin-bottom: 10px;
    font-size: 1.8rem;
}

.cta p {
    margin-bottom: 20px;
    opacity: 0.9;
}

.cta button {
    background: #ab7603;
    border: none;
    padding: 12px 25px;
    font-size: 1rem;
    color: #fff;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s;
}

.cta button:hover {
    background: #c9921a;
    color: #000;
}

/* ========= FOOTER ========= */
footer {
    background: #002f2a;
    color: #ccc;
    text-align: center;
    padding: 15px;
    font-size: 0.85rem;
}

/* ========= RESPONSIVE ========= */
@media (max-width: 768px) {
    .hero h1 {
        font-size: 2rem;
    }

    .section h2 {
        font-size: 1.4rem;
    }
}
</style>
<body>
<header>
    <h1>Fityatulkhayr Foundation</h1>
</header>
<section class="hero">
    <h1>Education Support</h1>
    <p>Empowering young minds through access to quality education</p>
</section>
<div class="container">

    <div class="section">
        <h2>Our Mission</h2>
        <p>
            At Fityatulkhayr Foundation, we believe education is the foundation of a better future.
            Our mission is to remove barriers that prevent children from accessing education by
            providing financial support, learning materials, and improved school environments.
        </p>
    </div>

    <div class="section">
        <h2>What We Provide</h2>

        <div class="cards">
            <div class="card">
                <h3>Scholarships</h3>
                <p>
                    We support students from low-income families by covering school fees,
                    ensuring they stay in school and complete their education.
                </p>
            </div>

            <div class="card">
                <h3>School Supplies</h3>
                <p>
                    Providing books, uniforms, and essential learning materials to give
                    every child the tools they need to succeed.
                </p>
            </div>

            <div class="card">
                <h3>Infrastructure Development</h3>
                <p>
                    Improving classrooms, libraries, and learning spaces to create
                    safe and effective educational environments.
                </p>
            </div>

            <div class="card">
                <h3>Community Programs</h3>
                <p>
                    Engaging communities through awareness programs that promote
                    the importance of education for all children.
                </p>
            </div>
        </div>
    </div>

    <div class="section">
        <h2>Impact</h2>
        <p>
            Through our education initiatives, we have helped students return to school,
            improved learning conditions, and inspired communities to prioritize education.
            Every contribution brings us closer to a future where no child is left behind.
        </p>
    </div>

</div>

<section class="cta">
    <h2>Be Part of the Change</h2>
    <p>Your support can transform a child’s future through education.</p>
    <a href="donation-success.php" class="btn btn-primary">
        <i class="fas fa-heart"></i> Donate Now
    </a>
</section>

<footer>
    <p>&copy; 2026 Fityatulkhayr Foundation. All Rights Reserved.</p>
</footer>

</body>
</html>