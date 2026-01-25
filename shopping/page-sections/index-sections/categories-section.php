<?php
// Categories Section - Standalone PHP File
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop by Category</title>
    
    <style>
        /* Reset & Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f8f6f3;
            color: #2f2716;
            line-height: 1.6;

        }

        /* Categories Section */
        .categories-wrapper {
            max-width: 1400px;
            margin: 0 auto;
        }               

        .categories-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .categories-tagline {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 500;
            letter-spacing: 0.25em;
            text-transform: uppercase;
            color: #7e5232;
            margin-bottom: 1rem;
            padding: 0.5rem 1.25rem;
            border: 1px solid rgba(126, 82, 50, 0.3);
            border-radius: 2px;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeSlideUp 0.6s ease forwards;
        }

        .categories-heading {
            font-family: 'Georgia', 'Times New Roman', serif;
            font-size: clamp(2rem, 4vw, 3.5rem);
            font-weight: 400;
            color: #2f2716;
            line-height: 1.2;
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeSlideUp 0.6s ease forwards;
            animation-delay: 0.1s;
        }

        .categories-subheading {
            font-size: clamp(0.95rem, 1.5vw, 1.1rem);
            font-weight: 300;
            color: rgba(47, 39, 22, 0.7);
            max-width: 600px;
            margin: 0 auto;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeSlideUp 0.6s ease forwards;
            animation-delay: 0.2s;
        }

        /* Big Card Container */
        .categories-container {
            background: #ffffff;
            border-radius: 8px;
            padding: 3rem;
            box-shadow: 0 4px 20px rgba(47, 39, 22, 0.08);
            opacity: 0;
            transform: translateY(30px);
            animation: fadeSlideUp 0.6s ease forwards;
            animation-delay: 0.3s;
        }

        /* Categories Grid - 2x2 Layout */
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 2rem;
        }

        /* Category Card */
        .category-card {
            position: relative;
            overflow: hidden;
            border-radius: 6px;
            background: #faf8f5;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }

        .category-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 35px rgba(47, 39, 22, 0.15);
        }

        .category-image-wrapper {
            position: relative;
            width: 100%;
            height: 350px;
            overflow: hidden;
        }

        .category-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .category-card:hover .category-image {
            transform: scale(1.08);
        }

        .category-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(
                180deg,
                rgba(47, 39, 22, 0) 0%,
                rgba(47, 39, 22, 0.15) 60%,
                rgba(47, 39, 22, 0.5) 100%
            );
            transition: opacity 0.4s ease;
        }

        .category-card:hover .category-overlay {
            opacity: 0.8;
        }

        .category-content {
            padding: 2rem 1.75rem;
            background: #ffffff;
        }

        .category-name {
            font-family: 'Georgia', 'Times New Roman', serif;
            font-size: 1.75rem;
            font-weight: 400;
            color: #2f2716;
            margin-bottom: 0.75rem;
            letter-spacing: -0.01em;
            transition: color 0.3s ease;
        }

        .category-card:hover .category-name {
            color: #7e5232;
        }

        .category-description {
            font-size: 0.95rem;
            font-weight: 300;
            color: rgba(47, 39, 22, 0.65);
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .category-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8rem;
            font-weight: 500;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            text-decoration: none;
            color: #7e5232;
            transition: all 0.3s ease;
            padding: 0.5rem 0;
            border-bottom: 1px solid transparent;
        }

        .category-card:hover .category-btn {
            color: #2f2716;
            border-bottom-color: #2f2716;
            gap: 0.75rem;
        }

        .category-btn svg {
            width: 14px;
            height: 14px;
            transition: transform 0.3s ease;
        }

        .category-card:hover .category-btn svg {
            transform: translateX(4px);
        }

        /* Animations */
        @keyframes fadeSlideUp {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .categories-container {
                padding: 2.5rem;
            }

            .categories-grid {
                gap: 1.5rem;
            }

            .category-image-wrapper {
                height: 300px;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 3rem 1.5rem;
            }

            .categories-header {
                margin-bottom: 3rem;
            }

            .categories-container {
                padding: 2rem;
            }

            .categories-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .category-image-wrapper {
                height: 280px;
            }

            .category-content {
                padding: 1.75rem 1.5rem;
            }

            .category-name {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 2rem 1rem;
            }

            .categories-header {
                margin-bottom: 2.5rem;
            }

            .categories-tagline {
                font-size: 0.7rem;
                padding: 0.4rem 1rem;
            }

            .categories-container {
                padding: 1.5rem;
            }

            .category-image-wrapper {
                height: 240px;
            }

            .category-content {
                padding: 1.5rem 1.25rem;
            }

            .category-name {
                font-size: 1.35rem;
            }

            .category-description {
                font-size: 0.9rem;
            }
        }

        /* Reduced Motion */
        @media (prefers-reduced-motion: reduce) {
            .categories-tagline,
            .categories-heading,
            .categories-subheading,
            .categories-container {
                animation: none;
                opacity: 1;
                transform: none;
            }

            .category-card:hover {
                transform: none;
            }

            .category-image {
                transition: none;
            }

            .category-card:hover .category-image {
                transform: none;
            }

            .category-btn svg {
                transition: none;
            }

            .category-card:hover .category-btn svg {
                transform: none;
            }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #f8f6f3;
        }

        ::-webkit-scrollbar-thumb {
            background: #c6baa5;
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #b39c80;
        }

        * {
            scrollbar-width: thin;
            scrollbar-color: #c6baa5 #f8f6f3;
        }
    </style>
</head>
<body>
    <div class="categories-wrapper">
        <!-- Section Header -->
        <div class="categories-header">
            <span class="categories-tagline">Explore Our Collections</span>
            <h2 class="categories-heading">Shop by Category</h2>
            <p class="categories-subheading">
                Discover curated selections across our premium product ranges
            </p>
        </div>

        <!-- Big Card Container with 4 Categories -->
        <div class="categories-container">
            <div class="categories-grid">
                <!-- Men's Fashion -->
                <article class="category-card" data-category="men">
                    <div class="category-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1617127365659-c47fa864d8bc?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" 
                             alt="Men's Fashion Collection" 
                             class="category-image"
                             loading="lazy">
                        <div class="category-overlay"></div>
                    </div>
                    <div class="category-content">
                        <h3 class="category-name">Men</h3>
                        <p class="category-description">Sophisticated suits, shirts, and essentials for the distinguished gentleman</p>
                        <a href="/category/men" class="category-btn">
                            <span>Shop Now</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </article>

                <!-- Women's Fashion -->
                <article class="category-card" data-category="women">
                    <div class="category-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" 
                             alt="Women's Fashion Collection" 
                             class="category-image"
                             loading="lazy">
                        <div class="category-overlay"></div>
                    </div>
                    <div class="category-content">
                        <h3 class="category-name">Women</h3>
                        <p class="category-description">Elegant dresses, tops, and accessories crafted for the modern woman</p>
                        <a href="/category/women" class="category-btn">
                            <span>Shop Now</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </article>

                <!-- Kids Fashion -->
                <article class="category-card" data-category="kids">
                    <div class="category-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1434389677669-e08b4cac3105?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" 
                             alt="Kids Fashion Collection" 
                             class="category-image"
                             loading="lazy">
                        <div class="category-overlay"></div>
                    </div>
                    <div class="category-content">
                        <h3 class="category-name">Kids</h3>
                        <p class="category-description">Playful and comfortable styles for the little ones</p>
                        <a href="/category/kids" class="category-btn">
                            <span>Shop Now</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </article>

                <!-- Accessories -->
                <article class="category-card" data-category="accessories">
                    <div class="category-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1606760227091-3dd870d97f1d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" 
                             alt="Accessories Collection" 
                             class="category-image"
                             loading="lazy">
                        <div class="category-overlay"></div>
                    </div>
                    <div class="category-content">
                        <h3 class="category-name">Accessories</h3>
                        <p class="category-description">Exquisite bags, watches, and jewelry to complete your look</p>
                        <a href="/category/accessories" class="category-btn">
                            <span>Shop Now</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </div>

    <script>
        // Categories Section JavaScript
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Categories section loaded successfully!');

            // Add intersection observer for scroll animations
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('in-view');
                    }
                });
            }, observerOptions);

            // Observe category cards
            const categoryCards = document.querySelectorAll('.category-card');
            categoryCards.forEach(card => {
                observer.observe(card);
            });

            // Add loading state for images
            const categoryImages = document.querySelectorAll('.category-image');
            categoryImages.forEach(img => {
                img.addEventListener('load', function() {
                    this.classList.add('loaded');
                });
            });

            // Track category clicks
            categoryCards.forEach(card => {
                card.addEventListener('click', function(e) {
                    if (!e.target.closest('.category-btn')) {
                        const categoryName = this.dataset.category;
                        console.log(`Category card clicked: ${categoryName}`);
                        window.location.href = `/category/${categoryName}`;
                    }
                });
            });

            // Track button clicks
            const categoryButtons = document.querySelectorAll('.category-btn');
            categoryButtons.forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const categoryName = this.closest('.category-card').dataset.category;
                    console.log(`Shop Now clicked for: ${categoryName}`);
                });
            });
        });
    </script>
</body>
</html>