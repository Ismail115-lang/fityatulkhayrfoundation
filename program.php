 <!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Programs | Fityatulkhayr Foundation</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
body {
    font-family: "Segoe UI", Arial, sans-serif;
    background: #f4f4f4;
    margin: 0;
    color: #333;
}

.header {
    background: #ab7603;
    color: #fff;
    padding: 20px 30px;
    text-align: center;
}

.header h1 {
    margin: 0;
    font-size: 2rem;
}
.back-button-container {
    max-width: 1200px;
    margin: 20px auto;
    text-align: right; /* aligns button to the right */
}

.back-button-container button {
    background: darkred;
    color: #fff;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    font-size: 1rem;
    cursor: pointer;
    font-weight: bold;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: background 0.3s, transform 0.3s;
}

.back-button-container button:hover {
    background:darkred;
    transform: translateY(-2px);
}


.programs-container {
    max-width: 1100px;
    margin: 50px auto;
    text-align: center;
}

.programs-container h2 {
    color: #ab7603;
    margin-bottom: 40px;
}

.program-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
}

.program-card {
    background: #fff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    transition: transform 0.3s, box-shadow 0.3s;
}

.program-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.2);
}

.program-card i {
    font-size: 35px;
    color: #ab7603;
    margin-bottom: 15px;
}

.program-card h3 {
    margin-bottom: 10px;
}

.program-card p {
    text-align: justify;
}

/* Footer */
.footer {
    background: #222;
    color: #ccc;
    text-align: center;
    padding: 25px 15px;
    margin-top: 50px;
}

.social-icons a {
    color: #ccc;
    font-size: 20px;
    margin: 0 10px;
    text-decoration: none;
    transition: color 0.3s, transform 0.3s;
}

.social-icons a:hover {
    color: #ab7603;
    transform: translateY(-3px);
}

@media (max-width: 600px) {
    .program-card {
        padding: 20px;
    }
}
</style>
</head>
<body>

<div class="header">
    <h1>Our Programs</h1>

    <div class="back-button-container">
    <button onclick="goBack()"><i class="fas fa-arrow-left"></i> Back</button>
</div>

<script>
function goBack() {
    window.history.back();
}
</script>

</div>

<div class="programs-container">
    <h2>What We Do</h2>
    <div class="program-grid">
        <div class="program-card">
            <i class="fas fa-book-open"></i>
            <h3>Education</h3>
            <p>Providing access to quality education for children and youth in underserved communities.</p>
        </div>
        <div class="program-card">
            <i class="fas fa-heartbeat"></i>
            <h3>Healthcare</h3>
            <p>Medical support, health awareness campaigns, and preventive healthcare services.</p>
        </div>
        <div class="program-card">
            <i class="fas fa-hand-holding-heart"></i>
            <h3>Poverty Alleviation</h3>
            <p>Empowering families through sustainable livelihoods, skills training, and economic initiatives.</p>
        </div>
        <div class="program-card">
            <i class="fas fa-seedling"></i>
            <h3>Environmental Projects</h3>
            <p>Supporting tree planting, clean water projects, and environmental education.</p>
        </div>
    </div>
</div>

<div class="footer">
    <p>© 2026 Fityatulkhayr Foundation | Wema Wako Nuru Yako</p>
    <div class="social-icons">
        <a href="https://www.instagram.com/fityatulkayr_foundation/" target="_blank"><i class="fab fa-instagram"></i></a>
        <a href="https://www.facebook.com/YourPageName/" target="_blank"><i class="fab fa-facebook-f"></i></a>
        <a href="https://x.com/YourPageName" target="_blank"><i class="fab fa-x-twitter"></i></a>
    </div>
</div>

</body>
</html>
