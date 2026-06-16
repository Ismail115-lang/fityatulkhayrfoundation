<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Our Location | Fityatulkhayr Foundation</title>

<style>
body{
    font-family: Arial, sans-serif;
    margin:0;
    background:#f5f7f6;
    color:#222;
}

/* HEADER */
header{
    background:#004d40;
    color:#fff;
    padding:25px;
    text-align:center;
}

header h1{
    margin:0;
}

/* CONTENT */
.container{
    width:90%;
    max-width:1000px;
    margin:40px auto;
}

/* MAP BOX */
.map-box{
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

/* INFO SECTION */
.info{
    margin-top:20px;
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.info h2{
    color:#ab7603;
    margin-top:0;
}

/* BUTTON */
.btn{
    display:inline-block;
    margin-top:10px;
    padding:10px 15px;
    background:#ab7603;
    color:#fff;
    text-decoration:none;
    border-radius:5px;
}

.btn:hover{
    background:#8c5c02;
}
</style>

</head>
<body>

<header>
    <h1>Fityatulkhayr Foundation</h1>
    <p>Our Physical Location</p>
</header>

<div class="container">

    <!-- MAP -->
    <div class="map-box">
        <iframe 
            src="https://www.google.com/maps/embed?"
            width="100%" 
            height="450" 
            style="border:0; border-radius:10px;"
            allowfullscreen=""
            loading="lazy">
        </iframe>

    </div>

    <!-- INFO -->
    <div class="info">
        <h2>Visit Us</h2>
        <p>
            Fityatulkhayr Foundation is dedicated to community development, education support,
            and humanitarian services. You are welcome to visit our office for inquiries,
            donations, or partnership discussions.
        </p>

        <p><strong>Address:</strong> Dar es Salaam, Tanzania (update this with exact street)</p>
        <p><strong>Phone:</strong> +255 785 138 655</p>
        <p><strong>Email:</strong> info@fityatulkhayr.org</p>

        <a class="btn" href="https://www.google.com/maps" target="_blank">
            Open in Google Maps
        </a>
    </div>

</div>

</body>
</html>