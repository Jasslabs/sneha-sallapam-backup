<?php
// -------------------------------
// FACEBOOK GRAPH API SETTINGS
// -------------------------------
$page_id = "YOUR_PAGE_ID";
$access_token = "YOUR_ACCESS_TOKEN"; 
$limit = 10; // number of posts to load

// Graph API endpoint
$feed_url = "https://graph.facebook.com/$page_id/posts?fields=message,full_picture,attachments,created_time,permalink_url&limit=$limit&access_token=$access_token";

// Pull the feed
$feed_data = json_decode(file_get_contents($feed_url), true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Snehasallapam – Facebook Live Feed</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: #fff8e1;
        font-family: "Inter", sans-serif;
    }

    .page-header {
        padding: 80px 20px;
        text-align: center;
        background: linear-gradient(90deg, #ff7a5c, #ffb347, #ffd95e);
        color: white;
        border-bottom-left-radius: 60px;
        border-bottom-right-radius: 60px;
    }

    .feed-container {
        margin-top: -40px;
    }

    .post-card {
        border: none;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        transition: 0.3s;
        background: white;
    }

    .post-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.15);
    }

    .post-header {
        padding: 18px;
    }

    .post-date {
        font-size: 0.85rem;
        color: #888;
    }

    .post-img {
        max-height: 350px;
        object-fit: cover;
    }

    .btn-read {
        margin-top: 8px;
        border-radius: 15px;
        background: #ff8c42;
        border: none;
    }

    .btn-read:hover {
        background: #ff6f1e;
    }

    .loading {
        text-align: center;
        padding: 50px 0;
        font-size: 22px;
        color: #ff7a5c;
    }
</style>
</head>

<body>

<!-- Header -->
<div class="page-header">
    <h1 class="fw-bold">Live Facebook Feed</h1>
    <p class="lead">Latest updates from our community</p>
</div>

<div class="container feed-container pb-5">
    <div class="row g-4">

        <?php if(isset($feed_data['data'])): ?>
            <?php foreach($feed_data['data'] as $post): ?>

                <div class="col-lg-4 col-md-6">
                    <div class="post-card">

                        <?php if(isset($post['full_picture'])): ?>
                            <img src="<?= $post['full_picture']; ?>" class="w-100 post-img" alt="Facebook Post">
                        <?php endif; ?>

                        <div class="post-header">
                            <div class="post-date mb-2">
                                <?= date("F d, Y h:i A", strtotime($post['created_time'])); ?>
                            </div>

                            <p><?= isset($post['message']) ? nl2br($post['message']) : "No text content"; ?></p>

                            <a href="<?= $post['permalink_url']; ?>" target="_blank" 
                               class="btn btn-read text-white px-3">
                               View on Facebook
                            </a>
                        </div>

                    </div>
                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="loading">Unable to load Facebook feed. Check access token.</div>

        <?php endif; ?>

    </div>
</div>

</body>
</html>
