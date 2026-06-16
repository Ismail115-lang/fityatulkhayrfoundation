<?php
session_start();
require_once 'includes/config.php';

// Get news ID from URL
$news_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($news_id === 0) {
    header('Location: news.php');
    exit();
}

// Get news post
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT * FROM news_posts WHERE id = ? AND status = 'published'");
$stmt->bind_param("i", $news_id);
$stmt->execute();
$result = $stmt->get_result();
$news = $result->fetch_assoc();
$stmt->close();

if (!$news) {
    header('Location: news.php');
    exit();
}

// Get related news (same category, exclude current)
$stmt = $conn->prepare("SELECT id, title, created_at, category FROM news_posts WHERE category = ? AND id != ? AND status = 'published' ORDER BY created_at DESC LIMIT 3");
$stmt->bind_param("si", $news['category'], $news_id);
$stmt->execute();
$related_result = $stmt->get_result();
$related_news = $related_result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$conn->close();

$page_title = $news['title'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> - Fityatulkhayr Foundation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/main-style.css">
    <style>
        .news-detail-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .news-header {
            margin-bottom: 30px;
        }
        
        .news-category {
            display: inline-block;
            background: #ab7603;
            color: #fff;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .news-title {
            font-size: 2.5rem;
            color: #2c3e50;
            margin-bottom: 20px;
            line-height: 1.3;
        }
        
        .news-meta {
            display: flex;
            gap: 25px;
            color: #666;
            font-size: 0.95rem;
            padding-bottom: 20px;
            border-bottom: 2px solid #eee;
        }
        
        .news-meta span {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .news-meta i {
            color: #ab7603;
        }
        
        .news-content {
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            margin: 30px 0;
            line-height: 1.8;
            font-size: 1.1rem;
        }
        
        .news-content p {
            margin-bottom: 20px;
        }
        
        .news-actions {
            display: flex;
            gap: 15px;
            margin: 30px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 12px;
        }
        
        .share-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .share-facebook { background: #3b5998; color: #fff; }
        .share-twitter { background: #1da1f2; color: #fff; }
        .share-whatsapp { background: #25d366; color: #fff; }
        
        .share-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }
        
        .related-news {
            margin-top: 60px;
        }
        
        .related-news h2 {
            font-size: 2rem;
            color: #2c3e50;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .related-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }
        
        .related-card {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        
        .related-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        
        .related-card h3 {
            font-size: 1.2rem;
            margin-bottom: 10px;
            color: #2c3e50;
        }
        
        .related-card a {
            color: #ab7603;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-top: 10px;
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #ab7603;
            font-weight: 600;
            margin-bottom: 20px;
            transition: all 0.3s;
        }
        
        .back-link:hover {
            gap: 12px;
        }
        
        @media (max-width: 768px) {
            .news-title { font-size: 1.8rem; }
            .news-content { padding: 25px; font-size: 1rem; }
            .news-meta { flex-direction: column; gap: 10px; }
            .news-actions { flex-direction: column; }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="news-detail-container">
        <a href="news.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Back to News
        </a>
        
        <article class="news-header">
            <span class="news-category">
                <i class="fas fa-tag"></i> <?php echo ucfirst($news['category']); ?>
            </span>
            
            <h1 class="news-title"><?php echo htmlspecialchars($news['title']); ?></h1>
            
            <div class="news-meta">
                <span>
                    <i class="fas fa-user"></i>
                    <?php echo htmlspecialchars($news['author']); ?>
                </span>
                <span>
                    <i class="fas fa-calendar"></i>
                    <?php echo date('F d, Y', strtotime($news['created_at'])); ?>
                </span>
                <span>
                    <i class="fas fa-clock"></i>
                    <?php echo date('g:i A', strtotime($news['created_at'])); ?>
                </span>
            </div>
        </article>
        
        <div class="news-content">
            <?php echo nl2br(htmlspecialchars($news['content'])); ?>
        </div>
        
        <div class="news-actions">
            <strong style="margin-right: 10px;">Share this article:</strong>
            <button onclick="shareOnFacebook()" class="share-btn share-facebook">
                <i class="fab fa-facebook-f"></i> Facebook
            </button>
            <button onclick="shareOnTwitter()" class="share-btn share-twitter">
                <i class="fab fa-twitter"></i> Twitter
            </button>
            <button onclick="shareOnWhatsApp()" class="share-btn share-whatsapp">
                <i class="fab fa-whatsapp"></i> WhatsApp
            </button>
        </div>
        
        <?php if (!empty($related_news)): ?>
            <div class="related-news">
                <h2>Related Articles</h2>
                <div class="related-grid">
                    <?php foreach ($related_news as $related): ?>
                        <div class="related-card">
                            <span class="news-category" style="font-size: 0.75rem; padding: 4px 12px;">
                                <?php echo ucfirst($related['category']); ?>
                            </span>
                            <h3><?php echo htmlspecialchars($related['title']); ?></h3>
                            <p style="color: #666; font-size: 0.9rem;">
                                <i class="fas fa-calendar"></i> <?php echo date('M d, Y', strtotime($related['created_at'])); ?>
                            </p>
                            <a href="news-detail.php?id=<?php echo $related['id']; ?>">
                                Read More <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script src="js/main.js"></script>
    <script>
        const pageUrl = encodeURIComponent(window.location.href);
        const pageTitle = encodeURIComponent('<?php echo addslashes($news['title']); ?>');
        
        function shareOnFacebook() {
            window.open('https://www.facebook.com/sharer/sharer.php?u=' + pageUrl, '_blank', 'width=600,height=400');
        }
        
        function shareOnTwitter() {
            window.open('https://twitter.com/intent/tweet?url=' + pageUrl + '&text=' + pageTitle, '_blank', 'width=600,height=400');
        }
        
        function shareOnWhatsApp() {
            window.open('https://wa.me/?text=' + pageTitle + ' ' + pageUrl, '_blank');
        }
    </script>
</body>
</html>

