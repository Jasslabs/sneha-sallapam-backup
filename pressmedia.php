<!-- Press & Media Section HTML -->
<section class="press-media-section">
    <div class="press-container">
        <div class="section-header">
            <span class="section-label">Media Coverage</span>
            <h2 class="press-heading">Press & Media</h2>
            <p class="section-desc">Discover our journey through the eyes of leading industry publications</p>
        </div>
        
        <div class="press-grid">
            <article class="press-article featured">
                <div class="article-badge">Featured Story</div>
                <div class="article-header">
                    <div class="publication-logo">TechCrunch</div>
                    <span class="article-date">December 8, 2025</span>
                </div>
                <h3 class="article-title">Transforming Education Through Innovation and Excellence</h3>
                <p class="article-excerpt">An exclusive deep dive into how cutting-edge methodology and personalized learning approaches are reshaping competitive exam preparation.</p>
                <a href="#" class="article-link">
                    <span>Read full coverage</span>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
            </article>

            <article class="press-article">
                <div class="article-header">
                    <div class="publication-logo">The Hindu</div>
                    <span class="article-date">November 25, 2025</span>
                </div>
                <h3 class="article-title">Record Success Rates Mark New Era in Coaching Excellence</h3>
                <p class="article-excerpt">Celebrating unprecedented achievements with highest selection rates in IIT JEE and NEET examinations.</p>
                <a href="#" class="article-link">
                    <span>Read article</span>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
            </article>

            <article class="press-article">
                <div class="article-header">
                    <div class="publication-logo">Education Times</div>
                    <span class="article-date">November 15, 2025</span>
                </div>
                <h3 class="article-title">Leading the Digital Learning Revolution</h3>
                <p class="article-excerpt">How innovative online programs are making quality education accessible to thousands of aspiring students.</p>
                <a href="#" class="article-link">
                    <span>Read article</span>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
            </article>
        </div>

        <div class="media-partners">
            <p class="partners-label">As Featured In</p>
            <div class="partners-logos">
                <div class="partner-logo">Times of India</div>
                <div class="partner-logo">The Hindu</div>
                <div class="partner-logo">Indian Express</div>
                <div class="partner-logo">Education World</div>
                <div class="partner-logo">Business Standard</div>
            </div>
        </div>
    </div>
</section>

<style>
/* Press & Media Section Styles */
.press-media-section {
    padding: 100px 20px;
    background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    position: relative;
}

.press-container {
    max-width: 1200px;
    margin: 0 auto;
}

.section-header {
    text-align: center;
    margin-bottom: 60px;
}

.section-label {
    display: inline-block;
    font-size: 0.875rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #4a5fc4;
    margin-bottom: 12px;
}

.press-heading {
    font-size: 3rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0 0 16px 0;
    letter-spacing: -0.5px;
}

.section-desc {
    font-size: 1.125rem;
    color: #64748b;
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.7;
}

.press-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
    gap: 30px;
    margin-bottom: 80px;
}

.press-article {
    background: white;
    border-radius: 16px;
    padding: 32px;
    border: 1px solid #e2e8f0;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.press-article::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, #4a5fc4 0%, #7c3aed 100%);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.3s ease;
}

.press-article:hover::before {
    transform: scaleX(1);
}

.press-article:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    border-color: #cbd5e1;
}

.press-article.featured {
    background: linear-gradient(135deg, #4a5fc4 0%, #7c3aed 100%);
    color: white;
    border: none;
}

.press-article.featured .article-title,
.press-article.featured .article-excerpt {
    color: white;
}

.press-article.featured .article-date,
.press-article.featured .publication-logo {
    color: rgba(255, 255, 255, 0.9);
}

.article-badge {
    display: inline-block;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    color: white;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 20px;
}

.article-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.publication-logo {
    font-size: 1rem;
    font-weight: 700;
    color: #1e293b;
    letter-spacing: -0.3px;
}

.article-date {
    font-size: 0.875rem;
    color: #64748b;
    font-weight: 500;
}

.article-title {
    font-size: 1.375rem;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.4;
    margin: 0 0 16px 0;
    letter-spacing: -0.3px;
}

.article-excerpt {
    font-size: 0.9375rem;
    color: #475569;
    line-height: 1.7;
    margin: 0 0 24px 0;
}

.article-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #4a5fc4;
    font-weight: 600;
    font-size: 0.9375rem;
    text-decoration: none;
    transition: all 0.3s ease;
}

.press-article.featured .article-link {
    color: white;
}

.article-link:hover {
    gap: 12px;
}

.article-link svg {
    transition: transform 0.3s ease;
}

.article-link:hover svg {
    transform: translateX(4px);
}

.media-partners {
    text-align: center;
    padding: 50px 0;
    border-top: 1px solid #e2e8f0;
}

.partners-label {
    font-size: 0.875rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #94a3b8;
    margin-bottom: 30px;
}

.partners-logos {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    align-items: center;
    gap: 40px;
}

.partner-logo {
    font-size: 1.125rem;
    font-weight: 600;
    color: #64748b;
    padding: 12px 24px;
    border-radius: 8px;
    background: #f8fafc;
    transition: all 0.3s ease;
}

.partner-logo:hover {
    color: #4a5fc4;
    background: #eef2ff;
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .press-heading {
        font-size: 2rem;
    }
    
    .press-grid {
        grid-template-columns: 1fr;
    }
    
    .partners-logos {
        gap: 20px;
    }
    
    .partner-logo {
        font-size: 0.9375rem;
    }
}
</style>