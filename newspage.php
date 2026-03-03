<?php
    require_once 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Snehasallapam – News</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: #fafafa;
      font-family: "Inter", sans-serif;
    }

    /* HERO */
    .hero-spotlight {
      position: relative;
      background-size: cover;
      background-position: center;
      border-radius: 20px;
      height: 360px;
      display: flex;
      align-items: flex-end;
      padding: 30px;
      color: white;
      overflow: hidden;
    }
    .hero-spotlight::after {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(0deg, rgba(0,0,0,.6), rgba(0,0,0,0));
    }
    .hero-content {
      position: relative;
      z-index: 2;
    }

    /* NEWS CARD */
    .news-card {
      border-radius: 15px;
      overflow: hidden;
      background: white;
      box-shadow: 0 4px 16px rgba(0,0,0,0.07);
      transition: .25s;
    }
    .news-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 30px rgba(0,0,0,0.10);
    }
    .news-card img {
      height: 180px;
      width: 100%;
      object-fit: cover;
    }

    /* TRENDING */
    .trending-item img {
      width: 80px; height: 60px;
      border-radius: 8px;
      object-fit: cover;
    }

    /* CATEGORY BADGE */
    .category-pill {
      display: inline-block;
      padding: 6px 12px;
      background: #ffe7cc;
      color: #cc5a00;
      border-radius: 20px;
      font-size: 13px;
      margin-right: 6px;
      white-space: nowrap;
      cursor: pointer;
      transition: .25s;
    }
    .category-pill:hover {
      background: #ffd8a4;
    }
  </style>
</head>

<body>

<!-- NAV -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold text-primary">Snehasallapam</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
  </div>
</nav>

<!-- <div class="container py-5">

  <!-- HERO SPOTLIGHT -->
  <!-- <div class="hero-spotlight mb-5"
       style="background-image:url('https://images.unsplash.com/photo-1509099836639-18ba1795216d?w=1200');">
    <div class="hero-content">
      <span class="badge bg-primary mb-2">Featured</span>
      <h2 class="fw-bold">Snehasallapam Launches New Community Food Drive</h2>
      <p class="small">Providing meals to over 300 families every week.</p>
    </div>
  </div> -->

  <!-- NEWS + SIDEBAR -->
  <!-- <div class="row g-4"> -->

    <!-- NEWS LIST -->
    <!-- <div class="col-lg-8"> -->

      <!-- Categories -->
      <!-- <div class="mb-4">
        <span class="category-pill">Community</span>
        <span class="category-pill">Awareness</span>
        <span class="category-pill">Events</span>
        <span class="category-pill">Charity</span>
        <span class="category-pill">Youth</span>
      </div> -->

      <!-- <div class="row g-4"> -->

        <!-- CARD -->
        <!-- <div class="col-md-6">
          <div class="news-card">
            <img src="https://images.unsplash.com/photo-1542744173-05336fcc7ad4?w=900" alt="">
            <div class="p-3">
              <h5 class="fw-bold">Health Camp Organized for Senior Citizens</h5>
              <p class="small text-muted">A free check-up program in partnership with local hospitals.</p>
              <a href="#" class="text-primary small fw-semibold">Read More →</a>
            </div>
          </div>
        </div> -->

        <!-- CARD -->
        <!-- <div class="col-md-6">
          <div class="news-card">
            <img src="https://images.unsplash.com/photo-1496307042754-b4aa456c4a2d?w=900" alt="">
            <div class="p-3">
              <h5 class="fw-bold">Volunteers Join Hands to Clean Public Parks</h5>
              <p class="small text-muted">A community-driven initiative to restore cleanliness.</p>
              <a href="#" class="text-primary small fw-semibold">Read More →</a>
            </div>
          </div>
        </div> -->

        <!-- CARD -->
        <!-- <div class="col-md-6">
          <div class="news-card">
            <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?w=900" alt="">
            <div class="p-3">
              <h5 class="fw-bold">Youth Mentorship Program Sees Huge Participation</h5>
              <p class="small text-muted">Guidance sessions for students & young adults.</p>
              <a href="#" class="text-primary small fw-semibold">Read More →</a>
            </div>
          </div>
        </div> -->

        <!-- CARD -->
        <!-- <div class="col-md-6">
          <div class="news-card">
            <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=900" alt="">
            <div class="p-3">
              <h5 class="fw-bold">New Fundraising Event Raises ₹2 Lakhs</h5>
              <p class="small text-muted">Funds to support educational programs.</p>
              <a href="#" class="text-primary small fw-semibold">Read More →</a>
            </div>
          </div>
        </div>

      </div> -->

      <!-- Pagination -->
      <!-- <div class="mt-4 d-flex justify-content-center">
        <nav>
          <ul class="pagination">
            <li class="page-item"><a class="page-link" href="#">«</a></li>
            <li class="page-item active"><a class="page-link" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li>
            <li class="page-item"><a class="page-link" href="#">»</a></li>
          </ul>
        </nav>
      </div>

    </div> -->

    <!-- SIDEBAR -->
    <!-- <div class="col-lg-4"> -->

      <!-- TRENDING -->
      <!-- <div class="bg-white shadow-sm rounded-4 p-4 mb-4">
        <h5 class="fw-bold mb-3">Trending</h5>

        <div class="d-flex gap-3 mb-3 trending-item">
          <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?w=300" alt="">
          <div>
            <div class="fw-semibold small">Back-to-School Kit Distribution</div>
            <div class="text-muted small">500+ Students Helped</div>
          </div>
        </div>

        <div class="d-flex gap-3 mb-3 trending-item">
          <img src="https://images.unsplash.com/photo-1542736667-069246bdbc6d?w=300" alt="">
          <div>
            <div class="fw-semibold small">Women Empowerment Workshop</div>
            <div class="text-muted small">Top Event of the Month</div>
          </div>
        </div>

        <div class="d-flex gap-3 trending-item">
          <img src="https://images.unsplash.com/photo-1556905055-8f358a7a47b2?w=300" alt="">
          <div>
            <div class="fw-semibold small">Food Kits Delivered</div>
            <div class="text-muted small">1200+ Families Supported</div>
          </div>
        </div>
      </div> -->

      <!-- NEWSLETTER -->
      <!-- <div class="bg-white shadow-sm rounded-4 p-4">
        <h5 class="fw-bold mb-2">Subscribe</h5>
        <p class="text-muted small">Get weekly updates from our community initiatives.</p>
        <form>
          <input class="form-control mb-2" placeholder="Email Address">
          <button class="btn btn-primary w-100">Subscribe</button>
        </form>
      </div>

    </div>

  </div>
</div> --> -->
<section class="py-5" style="background-color: #fafafa;">
    <div class="container">
        
        <?php
        $hero_query = "SELECT * FROM news WHERE is_featured = 1 ORDER BY publish_date DESC LIMIT 1";
        $hero_result = $conn->query($hero_query);
        
        if ($hero_result && $hero_result->num_rows > 0) {
            $hero = $hero_result->fetch_assoc();
            $hero_img = !empty($hero['image_url']) ? htmlspecialchars($hero['image_url']) : 'https://placehold.co/1200x600?text=Featured';
        ?>
        <div class="hero-spotlight mb-5" style="background-image:url('<?php echo $hero_img; ?>');">
            <div class="hero-content">
                <span class="badge bg-primary mb-2">Featured</span>
                <h2 class="fw-bold"><?php echo htmlspecialchars($hero['title']); ?></h2>
                <p class="small mb-0"><?php echo substr(htmlspecialchars($hero['content']), 0, 100) . '...'; ?></p>
            </div>
        </div>
        <?php } ?>

        <div class="row g-4">

            <div class="col-lg-8">
                
                <div class="mb-4">
                    <span class="category-pill">Community</span>
                    <span class="category-pill">Awareness</span>
                    <span class="category-pill">Charity</span>
                    <span class="category-pill">Events</span>
                </div>

                <div class="row g-4">
                    <?php
                    // Fetch latest news (excluding the featured one if you want, but simpler to show all)
                    $news_query = "SELECT * FROM news ORDER BY publish_date DESC LIMIT 8";
                    $news_result = $conn->query($news_query);

                    if ($news_result && $news_result->num_rows > 0) {
                        while($news = $news_result->fetch_assoc()):
                            // Skip if this is the featured post we just showed (Optional)
                            if(isset($hero) && $news['id'] == $hero['id']) continue; 
                    ?>
                    <div class="col-md-6" data-aos="fade-up">
                        <div class="news-card h-100 d-flex flex-column">
                            <img src="<?php echo htmlspecialchars($news['image_url'] ?: 'https://placehold.co/600x400?text=News'); ?>" alt="<?php echo htmlspecialchars($news['title']); ?>">
                            <div class="p-3 flex-grow-1 d-flex flex-column">
                                <h5 class="fw-bold mb-2"><?php echo htmlspecialchars($news['title']); ?></h5>
                                <p class="small text-muted flex-grow-1">
                                    <?php echo substr(htmlspecialchars($news['content']), 0, 80) . '...'; ?>
                                </p>
                                <a href="#" class="text-primary small fw-semibold text-decoration-none mt-3">Read More →</a>
                            </div>
                        </div>
                    </div>
                    <?php 
                        endwhile;
                    } else {
                        echo '<p>No news found.</p>';
                    }
                    ?>
                </div>

                <div class="mt-5 d-flex justify-content-center">
                    <nav>
                        <ul class="pagination">
                            <li class="page-item disabled"><a class="page-link" href="#">«</a></li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">»</a></li>
                        </ul>
                    </nav>
                </div>
            </div>

            <div class="col-lg-4">
                
                <div class="bg-white shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold mb-3">Trending</h5>
                    
                    <?php
                    $trend_query = "SELECT * FROM news WHERE is_trending = 1 LIMIT 4";
                    $trend_result = $conn->query($trend_query);

                    if ($trend_result && $trend_result->num_rows > 0) {
                        while($trend = $trend_result->fetch_assoc()):
                    ?>
                    <div class="d-flex gap-3 mb-3 trending-item">
                        <img src="<?php echo htmlspecialchars($trend['image_url'] ?: 'https://placehold.co/100x100'); ?>" alt="">
                        <div>
                            <div class="fw-semibold small line-clamp-2"><?php echo htmlspecialchars($trend['title']); ?></div>
                            <div class="text-muted small" style="font-size: 0.75rem;">
                                <?php echo date('M d', strtotime($trend['publish_date'])); ?>
                            </div>
                        </div>
                    </div>
                    <?php 
                        endwhile; 
                    } else {
                        echo '<p class="text-muted small">No trending news.</p>';
                    }
                    ?>
                </div>

                <div class="bg-white shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold mb-2">Subscribe</h5>
                    <p class="text-muted small">Get weekly updates from our community initiatives.</p>
                    <form>
                        <input class="form-control mb-2" placeholder="Email Address">
                        <button class="btn btn-primary w-100">Subscribe</button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
