<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us | Fityatulkhayr Foundation</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
    body {
        font-family: "Segoe UI", Arial, sans-serif;
        background: #f4f4f4;
        margin: 0;
        padding: 0;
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
    background: darkred;
    transform: translateY(-2px);
}


    .contact-container {
        max-width: 900px;
        margin: 50px auto;
        background: #fff;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    .contact-container h2 {
        color: #ab7603;
        margin-bottom: 20px;
        border-left: 5px solid #ab7603;
        padding-left: 10px;
    }

    .contact-info {
        margin-bottom: 30px;
    }

    .contact-info p {
        margin: 10px 0;
    }

    .contact-form label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
    }

    .contact-form input,
    .contact-form textarea {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-family: inherit;
    }

    .contact-form button {
        background: #ab7603;
        color: #fff;
        border: none;
        padding: 12px 25px;
        border-radius: 5px;
        cursor: pointer;
        font-weight: bold;
        transition: background 0.3s;
    }

    .contact-form button:hover {
        background: #8c5c02;
    }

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
        .contact-container {
            margin: 20px;
            padding: 25px;
        }
    }
</style>
</head>
<body>

<div class="header">
    <h1>Contact Fityatulkhayr Foundation</h1>

    <div class="back-button-container">
    <button onclick="goBack()"><i class="fas fa-arrow-left"></i> Back</button>
</div>

<script>
function goBack() {
    window.history.back();
}
</script>

</div>

<div class="contact-container">
    <h2>Get in Touch</h2>

    <div class="contact-info">
        <p><i class="fas fa-phone"></i> +255 785 138 655</p>
        <p><i class="fas fa-envelope"></i> fityatulkhayr@gmail.com</p>
        <p><i class="fas fa-map-marker-alt"></i> Dar es Salaam, Tanzania</p>
    </div>

    <div class="contact-form">
        <form action="handlers/contact-handler.php" method="post">
            <label for="name">Your Name</label>
            <input type="text" id="name" name="name" placeholder="Enter your name" required>

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>

            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" placeholder="+255...">

            <label for="subject">Subject</label>
            <input type="text" id="subject" name="subject" placeholder="Subject of your message">

            <label for="message">Message</label>
            <textarea id="message" name="message" rows="6" placeholder="Write your message here..." required></textarea>

            <button type="submit">Send Message</button>
        </form>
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
