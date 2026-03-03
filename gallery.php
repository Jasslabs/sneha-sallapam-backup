<?php require_once 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinterest-Style Masonry Layout</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        header {
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
            padding: 15px 0;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.8rem;
            font-weight: 700;
            color: #e60023;
        }
        
        .logo i {
            font-size: 2rem;
        }
        
        .search-bar {
            flex: 1;
            max-width: 700px;
            margin: 0 30px;
        }
        
        .search-bar input {
            width: 100%;
            padding: 12px 20px;
            border-radius: 24px;
            border: 2px solid #ddd;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .search-bar input:focus {
            outline: none;
            border-color: #e60023;
            box-shadow: 0 0 0 3px rgba(230, 0, 35, 0.1);
        }
        
        .user-actions {
            display: flex;
            gap: 15px;
        }
        
        .user-actions button {
            padding: 10px 20px;
            border-radius: 24px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background-color: #e60023;
            color: white;
        }
        
        .btn-secondary {
            background-color: #efefef;
            color: #333;
        }
        
        .btn-primary:hover {
            background-color: #c4001e;
        }
        
        .btn-secondary:hover {
            background-color: #ddd;
        }
        
        .filter-container {
            background-color: #fff;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
            margin-bottom: 20px;
            overflow-x: auto;
            white-space: nowrap;
        }
        
        .filter-buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        
        .filter-btn {
            padding: 8px 16px;
            border-radius: 20px;
            border: none;
            background-color: #efefef;
            color: #555;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .filter-btn:hover, .filter-btn.active {
            background-color: #e60023;
            color: white;
        }
        
        .loading-indicator {
            text-align: center;
            padding: 20px;
            display: none;
        }
        
        .loading-indicator.active {
            display: block;
        }
        
        .masonry-grid {
            column-count: 5;
            column-gap: 20px;
            margin: 0 auto;
            padding: 20px 0;
        }
        
        .masonry-item {
            break-inside: avoid;
            margin-bottom: 20px;
            background-color: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            animation: fadeInUp 0.6s ease forwards;
            opacity: 0;
            transform: translateY(20px);
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        
        .masonry-item:hover {
            transform: translateY(-8px);
        }
        
        .masonry-item img {
            width: 100%;
            height: auto;
            display: block;
            transition: transform 0.5s ease;
        }
        
        .masonry-item:hover img {
            transform: scale(1.05);
        }
        
        .item-content {
            padding: 15px;
        }
        
        .item-title {
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }
        
        .item-description {
            font-size: 0.9rem;
            color: #777;
            margin-bottom: 12px;
        }
        
        .item-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.8rem;
            color: #999;
        }
        
        .item-category {
            background-color: #f0f0f0;
            padding: 3px 10px;
            border-radius: 12px;
        }
        
        .lightbox-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.9);
            z-index: 1000;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .lightbox-modal.active {
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: 1;
        }
        
        .lightbox-content {
            max-width: 90%;
            max-height: 90%;
            position: relative;
            animation: zoomIn 0.4s ease;
        }
        
        .lightbox-img {
            max-width: 100%;
            max-height: 85vh;
            border-radius: 8px;
        }
        
        .lightbox-info {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 20px;
            border-radius: 0 0 8px 8px;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .lightbox-title {
            font-size: 1.5rem;
            margin-bottom: 10px;
            color: #333;
        }
        
        .lightbox-description {
            color: #666;
            margin-bottom: 15px;
        }
        
        .lightbox-close {
            position: absolute;
            top: -40px;
            right: -10px;
            background: none;
            border: none;
            color: white;
            font-size: 2.5rem;
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        
        .lightbox-close:hover {
            transform: scale(1.2);
        }
        
        .lightbox-nav {
            position: absolute;
            top: 50%;
            width: 100%;
            display: flex;
            justify-content: space-between;
            transform: translateY(-50%);
            padding: 0 20px;
        }
        
        .lightbox-nav button {
            background-color: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            font-size: 1.5rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        
        .lightbox-nav button:hover {
            background-color: rgba(255, 255, 255, 0.4);
        }
        
        footer {
            text-align: center;
            padding: 30px 0;
            color: #777;
            border-top: 1px solid #eee;
            margin-top: 40px;
        }
        
        /* Animations */
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes zoomIn {
            from {
                transform: scale(0.8);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }
        
        /* Responsive adjustments */
        @media (max-width: 1200px) {
            .masonry-grid {
                column-count: 4;
            }
        }
        
        @media (max-width: 900px) {
            .masonry-grid {
                column-count: 3;
            }
            
            .header-content {
                flex-direction: column;
                gap: 15px;
            }
            
            .search-bar {
                margin: 0;
                width: 100%;
            }
        }
        
        @media (max-width: 600px) {
            .masonry-grid {
                column-count: 2;
            }
            
            .filter-buttons {
                justify-content: flex-start;
            }
        }
        
        @media (max-width: 400px) {
            .masonry-grid {
                column-count: 1;
            }
        }
        
        /* Staggered animation delays for masonry items */
        .masonry-item:nth-child(1) { animation-delay: 0.1s; }
        .masonry-item:nth-child(2) { animation-delay: 0.2s; }
        .masonry-item:nth-child(3) { animation-delay: 0.3s; }
        .masonry-item:nth-child(4) { animation-delay: 0.4s; }
        .masonry-item:nth-child(5) { animation-delay: 0.5s; }
        .masonry-item:nth-child(6) { animation-delay: 0.6s; }
        .masonry-item:nth-child(7) { animation-delay: 0.7s; }
        .masonry-item:nth-child(8) { animation-delay: 0.8s; }
        .masonry-item:nth-child(9) { animation-delay: 0.9s; }
        .masonry-item:nth-child(10) { animation-delay: 1.0s; }
        
        /* Filter transition */
        .masonry-item.filtered {
            animation: fadeOut 0.4s ease forwards;
        }
        
        @keyframes fadeOut {
            to {
                opacity: 0;
                transform: scale(0.8);
            }
        }
        
        /* Loading spinner */
        .spinner {
            display: inline-block;
            width: 40px;
            height: 40px;
            border: 4px solid rgba(0, 0, 0, 0.1);
            border-radius: 50%;
            border-top-color: #e60023;
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <header>
        <div class="container header-content">
            <div class="logo">
                <i class="fab fa-pinterest"></i>
                <span>Snehasallapam PinBoard</span>
            </div>
            <div class="search-bar">
                <input type="text" placeholder="Search for ideas..." id="searchInput">
            </div>
            <div class="user-actions">
                <button class="btn-primary"><a href="index.php"><i class="fas fa-plus"></i> Home</a></button>
                <button class="btn-secondary"><a href="hierarchy,php"><i class="fas fa-user"></i>Office Bearers</a> </button>
            </div>
        </div>
    </header>
    
    <div class="filter-container">
    <div class="container filter-buttons" id="filterButtons">
        <button class="filter-btn active" data-filter="all">All</button>
        
        <?php
        // Fetch every unique category currently in the pins table
        $cat_sql = "SELECT DISTINCT category FROM pins WHERE category != '' ORDER BY category ASC";
        $cat_result = $conn->query($cat_sql);

        if ($cat_result && $cat_result->num_rows > 0) {
            while($cat_row = $cat_result->fetch_assoc()) {
                $cat_name = $cat_row['category'];
                // We use htmlspecialchars for safety and ucfirst to capitalize the first letter
                echo '<button class="filter-btn" data-filter="' . htmlspecialchars($cat_name) . '">' . 
                      htmlspecialchars(ucfirst($cat_name)) . 
                     '</button>';
            }
        }
        ?>
        </div>
    </div>
    
    <main class="container">
        <div class="masonry-grid" id="masonryGrid">
            <!-- Masonry items will be dynamically loaded here -->
        </div>
        
        <div class="loading-indicator" id="loadingIndicator">
            <div class="spinner"></div>
            <p>Loading more amazing content...</p>
        </div>
    </main>
    
    <!-- Lightbox Modal -->
    <div class="lightbox-modal" id="lightboxModal">
        <button class="lightbox-close" id="closeLightbox">&times;</button>
        <div class="lightbox-nav">
            <button id="prevBtn"><i class="fas fa-chevron-left"></i></button>
            <button id="nextBtn"><i class="fas fa-chevron-right"></i></button>
        </div>
        <div class="lightbox-content">
            <img class="lightbox-img" id="lightboxImage" src="" alt="">
            <div class="lightbox-info">
                <h2 id="lightboxTitle"></h2>
                <p id="lightboxDescription"></p>
                <div class="item-footer">
                    <span id="lightboxAuthor"></span>
                    <span id="lightboxCategory"></span>
                </div>
            </div>
        </div>
    </div>
    
    <footer>
        <div class="container">
            <p>© 2023 PinBoard - Pinterest-style Masonry Layout Demo</p>
            <p>Infinite scroll, filtering, lightbox, and animations</p>
        </div>
    </footer>

    <script>
        // Sample data for masonry items
        // Load data from PHP/Database into JS variable
    // Load data from PHP/Database into JS variable
   const itemData = <?php
    $sql = "SELECT * FROM pins ORDER BY id DESC";
    $result = $conn->query($sql);
    $items = [];
    while($row = $result->fetch_assoc()) {
        $items[] = [
            'id' => $row['id'],
            'title' => $row['title'],
            'description' => $row['description'],
            'category' => $row['category'], // This must match the data-filter above
            'author' => $row['author'],
            'img' => $row['image_path']
        ];
    }
    echo json_encode($items);
?>;
        // Variables
        let currentPage = 1;
        const itemsPerPage = 6;
        let currentFilter = 'all';
        let isLoading = false;
        let allItems = [...itemData];
        let lightboxIndex = 0;
        let filteredItems = [];

        // DOM Elements
        const masonryGrid = document.getElementById('masonryGrid');
        const loadingIndicator = document.getElementById('loadingIndicator');
        const filterButtons = document.querySelectorAll('.filter-btn');
        const lightboxModal = document.getElementById('lightboxModal');
        const lightboxImage = document.getElementById('lightboxImage');
        const lightboxTitle = document.getElementById('lightboxTitle');
        const lightboxDescription = document.getElementById('lightboxDescription');
        const lightboxAuthor = document.getElementById('lightboxAuthor');
        const lightboxCategory = document.getElementById('lightboxCategory');
        const closeLightbox = document.getElementById('closeLightbox');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const searchInput = document.getElementById('searchInput');

        // Initialize the page
        function init() {
            renderItems();
            setupEventListeners();
            setupInfiniteScroll();
        }

        // Render masonry items
        function renderItems() {
            // Clear existing items if it's the first page
            if (currentPage === 1) {
                masonryGrid.innerHTML = '';
            }
            
            // Filter items based on current filter
            filteredItems = currentFilter === 'all' 
                ? allItems 
                : allItems.filter(item => item.category === currentFilter);
            
            // Calculate which items to show for current page
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const itemsToShow = filteredItems.slice(startIndex, endIndex);
            
            // Create and append items to masonry grid
            itemsToShow.forEach((item, index) => {
                const itemElement = createMasonryItem(item);
                masonryGrid.appendChild(itemElement);
                
                // Add staggered animation delay
                const delay = (startIndex + index) * 0.1;
                itemElement.style.animationDelay = `${delay}s`;
                
                // Trigger animation
                setTimeout(() => {
                    itemElement.style.opacity = '1';
                    itemElement.style.transform = 'translateY(0)';
                }, 10);
            });
            
            // Hide loading indicator
            loadingIndicator.classList.remove('active');
            isLoading = false;
        }

        // Create a masonry item element
        function createMasonryItem(item) {
            const itemElement = document.createElement('div');
            itemElement.className = 'masonry-item';
            itemElement.dataset.id = item.id;
            itemElement.dataset.category = item.category;
            
            itemElement.innerHTML = `
                <img src="${item.img}" alt="${item.title}" loading="lazy">
                <div class="item-content">
                    <h3 class="item-title">${item.title}</h3>
                    <p class="item-description">${item.description}</p>
                    <div class="item-footer">
                        <span>By ${item.author}</span>
                        <span class="item-category">${item.category}</span>
                    </div>
                </div>
            `;
            
            // Add click event to open lightbox
            itemElement.addEventListener('click', () => openLightbox(item.id));
            
            return itemElement;
        }

        // Setup event listeners
        function setupEventListeners() {
            // Filter buttons
            filterButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const filter = button.dataset.filter;
                    applyFilter(filter);
                    
                    // Update active button
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    button.classList.add('active');
                });
            });
            
            // Lightbox controls
            closeLightbox.addEventListener('click', closeLightboxModal);
            prevBtn.addEventListener('click', showPrevImage);
            nextBtn.addEventListener('click', showNextImage);
            
            // Close lightbox when clicking outside the image
            lightboxModal.addEventListener('click', (e) => {
                if (e.target === lightboxModal) {
                    closeLightboxModal();
                }
            });
            
            // Keyboard navigation for lightbox
            document.addEventListener('keydown', (e) => {
                if (lightboxModal.classList.contains('active')) {
                    if (e.key === 'Escape') closeLightboxModal();
                    if (e.key === 'ArrowLeft') showPrevImage();
                    if (e.key === 'ArrowRight') showNextImage();
                }
            });
            
            // Search functionality
            searchInput.addEventListener('input', debounce(handleSearch, 300));
        }

        // Apply filter and reorganize items with animation
        function applyFilter(filter) {
            currentFilter = filter;
            currentPage = 1;
            
            // Animate out current items
            const items = document.querySelectorAll('.masonry-item');
            items.forEach(item => {
                item.classList.add('filtered');
            });
            
            // After animation completes, render new items
            setTimeout(() => {
                renderItems();
            }, 400);
        }

        // Open lightbox with selected image
        function openLightbox(itemId) {
            // Find the item index
            const items = currentFilter === 'all' 
                ? allItems 
                : allItems.filter(item => item.category === currentFilter);
            
            lightboxIndex = items.findIndex(item => item.id === itemId);
            
            if (lightboxIndex === -1) return;
            
            // Update lightbox content
            updateLightboxContent(items[lightboxIndex]);
            
            // Show lightbox
            lightboxModal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        // Update lightbox content
        function updateLightboxContent(item) {
            lightboxImage.src = item.img;
            lightboxImage.alt = item.title;
            lightboxTitle.textContent = item.title;
            lightboxDescription.textContent = item.description;
            lightboxAuthor.textContent = `By ${item.author}`;
            lightboxCategory.textContent = item.category;
        }

        // Close lightbox modal
        function closeLightboxModal() {
            lightboxModal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Show previous image in lightbox
        function showPrevImage() {
            const items = currentFilter === 'all' 
                ? allItems 
                : allItems.filter(item => item.category === currentFilter);
            
            lightboxIndex = (lightboxIndex - 1 + items.length) % items.length;
            updateLightboxContent(items[lightboxIndex]);
        }

        // Show next image in lightbox
        function showNextImage() {
            const items = currentFilter === 'all' 
                ? allItems 
                : allItems.filter(item => item.category === currentFilter);
            
            lightboxIndex = (lightboxIndex + 1) % items.length;
            updateLightboxContent(items[lightboxIndex]);
        }

        // Setup infinite scroll
        function setupInfiniteScroll() {
            window.addEventListener('scroll', () => {
                const scrollPosition = window.innerHeight + window.scrollY;
                const pageHeight = document.documentElement.scrollHeight;
                
                // If scrolled near bottom and not currently loading
                if (scrollPosition >= pageHeight - 500 && !isLoading) {
                    loadMoreItems();
                }
            });
        }

        // Load more items for infinite scroll
        function loadMoreItems() {
            // Don't load more if we've shown all items
            const totalFilteredItems = currentFilter === 'all' 
                ? allItems.length 
                : allItems.filter(item => item.category === currentFilter).length;
            
            const totalPages = Math.ceil(totalFilteredItems / itemsPerPage);
            
            if (currentPage >= totalPages) return;
            
            // Show loading indicator
            loadingIndicator.classList.add('active');
            isLoading = true;
            
            // Simulate loading delay
            setTimeout(() => {
                currentPage++;
                renderItems();
            }, 800);
        }

        // Handle search functionality
        function handleSearch() {
            const searchTerm = searchInput.value.toLowerCase().trim();
            
            if (searchTerm === '') {
                // Reset to all items if search is empty
                allItems = [...itemData];
            } else {
                // Filter items based on search term
                allItems = itemData.filter(item => 
                    item.title.toLowerCase().includes(searchTerm) ||
                    item.description.toLowerCase().includes(searchTerm) ||
                    item.category.toLowerCase().includes(searchTerm) ||
                    item.author.toLowerCase().includes(searchTerm)
                );
            }
            
            // Reset to first page and re-render
            currentPage = 1;
            renderItems();
        }

        // Debounce function for search input
        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }

        // Initialize the application
        document.addEventListener('DOMContentLoaded', init);
    </script>
</body>
</html>