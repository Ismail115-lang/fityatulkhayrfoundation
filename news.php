<?php
require_once 'includes/config.php';

$conn = getDBConnection();

if (!$conn) {
    die("Database connection failed.");
}

/* ✅ FIX: Removed status filter so all posts show */
$query = "SELECT id, title, slug, excerpt, featured_image, author, category, published_at, views 
          FROM news_posts 
          ORDER BY published_at DESC";

$stmt = $conn->prepare($query);

if (!$stmt) {
    die("Query preparation failed: " . $conn->error);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Latest News | Fityatulkhayr Foundation</title>
<link href="https://fonts.googleapis.com/css2?family=Scheherazade+New&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
* { margin:0; padding:0; box-sizing:border-box; }

body {
    font-family: "Segoe UI", Tahoma, sans-serif;
    background: linear-gradient(135deg, #f5f7f6, #eae3d2);
    color: #222;
    line-height: 1.6;
    position: relative;
}
body::before {
    content: "";
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background-image: url('assets/img/islamic-pattern.png');
    background-repeat: repeat;
    background-size: 200px;
    opacity: 0.05;
    z-index: -1;
}

.container { width:90%; max-width:1200px; margin:auto; }

/* HEADER */
.page-header {
    background: linear-gradient(135deg, #004d40, #ab7603);
    color: #fff;
    padding: 50px 0;
    border-bottom: 6px solid #c9a227;
    font-family: 'Scheherazade New', serif;
}
.header-flex { display:flex; align-items:center; justify-content:center; position:relative; }
.header-text { text-align:center; }
.page-title { font-size:2.5rem; margin-bottom:10px; letter-spacing:1px; }
.page-subtitle { font-size:1.2rem; opacity:0.9; }

.btn-back {
    position:absolute; left:0; top:50%; transform:translateY(-50%);
    padding:8px 14px; background:transparent; border:2px solid #fff;
    color:#fff; text-decoration:none; border-radius:6px; font-size:0.85rem;
    transition:0.3s ease;
}
.btn-back:hover { background:#c9a227; border-color:#c9a227; color:#000; }

/* NEWS SECTION */
.news-section { padding:50px 0; }
.news-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(300px,1fr)); gap:25px; }

.news-card {
    background:#fff;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 6px 18px rgba(0,0,0,0.12);
    border:2px solid #c9a227;
    transition:transform 0.3s ease, box-shadow 0.3s ease;
    display:flex;
    flex-direction:column;
}
.news-card:hover { transform:translateY(-5px); box-shadow:0 8px 20px rgba(0,0,0,0.18); }

.news-image-wrapper img { width:100%; height:200px; object-fit:cover; }
.news-content { padding:20px; }

.news-meta {
    font-size:0.85rem;
    color:#555;
    display:flex;
    flex-wrap:wrap;
    gap:15px;
    margin-bottom:12px;
}
.news-meta span {
    display:flex;
    align-items:center;
    gap:6px;
}
.news-meta i {
    color:#c9a227;
    font-size:0.9rem;
}

.news-title { font-size:1.3rem; margin-bottom:10px; font-family:'Scheherazade New', serif; }
.news-title a { text-decoration:none; color:#004d40; font-weight:600; }
.news-title a:hover { color:#c9a227; }

.news-excerpt { font-size:0.95rem; color:#555; margin-bottom:15px; }

.news-footer {
    font-size:0.85rem;
    color:#444;
    display:flex;
    flex-wrap:wrap;
    gap:15px;
    margin-bottom:15px;
}
.news-footer span {
    display:flex;
    align-items:center;
    gap:6px;
}
.news-footer i {
    color:#004d40;
    font-size:0.9rem;
}

.btn-read-more {
    display:inline-block; text-decoration:none; padding:8px 15px;
    background:#004d40; color:#fff; border-radius:5px; font-size:0.9rem;
    border:2px solid #c9a227; font-weight:bold; transition:0.3s ease;
}
.btn-read-more:hover { background:#c9a227; color:#000; }

.no-news { text-align:center; padding:40px; font-family:'Scheherazade New', serif; color:#ab7603; font-style:italic; }

/* FOOTER */
footer {
    background:#004d40;
    color:#fff;
    text-align:center;
    padding:20px;
    margin-top:40px;
    border-top:6px solid #c9a227;
    font-family:'Scheherazade New', serif;
}
footer p { margin:5px 0; }
footer span { color:#c9a227; font-style:italic; }
</style>
</head>
<body>

<header class="page-header">
    <div class="container header-flex">
        <a href="index.php" class="btn-back">← Back</a>
        <div class="header-text">
            <h1 class="page-title">Latest News</h1>
            <p class="page-subtitle">Stay updated with our latest activities and announcements</p>
        </div>
    </div>
</header>

<main class="news-section">
    <div class="container">
        <?php if ($result && $result->num_rows > 0): ?>
            <div class="news-grid">
                <?php while ($post = $result->fetch_assoc()): ?>
                    <article class="news-card">
                        <div class="news-image-wrapper">
                            <img src="uploads/news/<?php echo !empty($post['featured_image']) ? htmlspecialchars($post['featured_image']) : 'default.jpg'; ?>" 
                                 alt="<?php echo htmlspecialchars($post['title']); ?>">
                        </div>
                        <div class="news-content">
                            <div class="news-meta">
                                <span><i class="fas fa-tag"></i> <?php echo htmlspecialchars($post['category']); ?></span>
                                <span><i class="fas fa-calendar-alt"></i> <?php echo !empty($post['published_at']) ? date('F j, Y', strtotime($post['published_at'])) : ''; ?></span>
                                <span><i class="fas fa-map-marker-alt"></i> Dar es Salaam</span> <!-- Example location -->
                            </div>
                            <h2 class="news-title">
                                <a href="news_detail.php?slug=<?php echo urlencode($post['slug']); ?>">
                                    <?php echo htmlspecialchars($post['title']); ?>
                                </a>
                            </h2>
                            <p class="news-excerpt"><?php echo htmlspecialchars($post['excerpt']); ?></p>
                            <div class="news-footer">
                                <span><i class="fas fa-user"></i> By <?php echo htmlspecialchars($post['author']); ?></span>
                                <span><i class="fas fa-eye"></i> <?php echo (int)$post['views']; ?> views</span>
                            </div>
                            <a class="btn-read-more" href="news_detail.php?slug=<?php echo urlencode($post['slug']); ?>">Read More →</a>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-news">
                <p>No news posts available at the moment.</p>
            </div>
        <?php endif; ?>
    </div>
</main>

<footer>
    <p>© 2026 Fityatulkhayr Foundation</p>
    <p><span>وَمَا تَوْفِيقِي إِلَّا بِاللَّهِ</span></p>
</footer>

</body>
</html>
