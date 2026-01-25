<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Testimonials</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* ========================================
           CSS VARIABLES & RESET
           ======================================== */
        :root {
            /* Brand Color Palette */
            --color-taupe: #b39c80;
            --color-sand: #c6baa5;
            --color-camel: #a8845e;
            --color-coffee: #7e5232;
            --color-espresso: #2f2716;
            --color-cream: #faf8f5;
            --color-white: #ffffff;
            
            --font-display: 'Cormorant Garamond', Georgia, serif;
            --font-body: 'Inter', -apple-system, sans-serif;
            
            --shadow-sm: 0 2px 8px rgba(47, 39, 22, 0.06);
            --shadow-md: 0 8px 24px rgba(47, 39, 22, 0.1);
            --shadow-lg: 0 16px 48px rgba(47, 39, 22, 0.15);
            
            --transition-fast: 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            --transition-smooth: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-body);
            background: linear-gradient(180deg, var(--color-cream) 0%, #f5f1ec 100%);
            position: relative;
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* ========================================
           TESTIMONIALS SECTION
           ======================================== */
        .testimonials-section {
            padding: 100px 24px;
            background: linear-gradient(180deg, rgba(250, 248, 245, 0.8) 0%, rgba(198, 186, 165, 0.1) 100%);
            position: relative;
            overflow: hidden;
        }

        .testimonials-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--color-sand), transparent);
        }

        .testimonials-container {
            max-width: 1400px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        /* Section Header */
        .section-header {
            text-align: center;
            margin-bottom: 70px;
            position: relative;
        }

        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            font-family: var(--font-body);
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--color-camel);
            margin-bottom: 16px;
        }

        .section-label::before,
        .section-label::after {
            content: '';
            width: 24px;
            height: 1px;
            background: var(--color-taupe);
        }

        .section-title {
            font-family: var(--font-display);
            font-size: clamp(2.5rem, 5vw, 3.5rem);
            font-weight: 500;
            color: var(--color-espresso);
            margin-bottom: 16px;
            letter-spacing: -0.5px;
        }

        .section-subtitle {
            font-size: 1rem;
            color: var(--color-coffee);
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.7;
        }

        /* ========================================
           TESTIMONIALS GRID
           ======================================== */
        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
            margin-bottom: 60px;
        }

        /* Testimonial Card */
        .testimonial-card {
            background: var(--color-white);
            border-radius: 16px;
            padding: 40px 32px;
            box-shadow: var(--shadow-sm);
            transition: all var(--transition-smooth);
            border: 1px solid rgba(179, 156, 128, 0.15);
            position: relative;
            overflow: hidden;
        }

        .testimonial-card::before {
            content: '"';
            position: absolute;
            top: -20px;
            left: 20px;
            font-family: var(--font-display);
            font-size: 120px;
            color: rgba(198, 186, 165, 0.15);
            line-height: 1;
            z-index: 0;
        }

        .testimonial-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
            border-color: var(--color-taupe);
        }

        /* Rating Stars */
        .testimonial-rating {
            display: flex;
            gap: 4px;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }

        .star {
            width: 18px;
            height: 18px;
            color: var(--color-camel);
        }

        .star.filled {
            fill: var(--color-camel);
        }

        .star.empty {
            fill: none;
            stroke: var(--color-sand);
            stroke-width: 2;
        }

        /* Review Text */
        .testimonial-text {
            font-family: var(--font-body);
            font-size: 0.95rem;
            line-height: 1.7;
            color: var(--color-coffee);
            margin-bottom: 24px;
            position: relative;
            z-index: 1;
        }

        /* Customer Info */
        .customer-info {
            display: flex;
            align-items: center;
            gap: 16px;
            position: relative;
            z-index: 1;
        }

        .customer-avatar {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--color-taupe), var(--color-sand));
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--font-display);
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--color-white);
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(179, 156, 128, 0.2);
        }

        .customer-details {
            flex: 1;
        }

        .customer-name {
            font-family: var(--font-body);
            font-size: 1rem;
            font-weight: 600;
            color: var(--color-espresso);
            margin-bottom: 4px;
        }

        .customer-location {
            font-size: 0.85rem;
            color: var(--color-taupe);
        }

        /* Verified Badge */
        .verified-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            background: rgba(168, 132, 94, 0.1);
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 600;
            color: var(--color-camel);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 8px;
        }

        .verified-icon {
            width: 12px;
            height: 12px;
            fill: var(--color-camel);
        }

        /* ========================================
           STATS SECTION
           ======================================== */
        .testimonials-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 32px;
            padding: 60px 0;
            border-top: 1px solid rgba(179, 156, 128, 0.2);
        }

        .stat-item {
            text-align: center;
            padding: 24px;
            background: rgba(255, 255, 255, 0.6);
            border-radius: 12px;
            transition: all var(--transition-smooth);
        }

        .stat-item:hover {
            background: var(--color-white);
            transform: translateY(-4px);
            box-shadow: var(--shadow-md);
        }

        .stat-number {
            font-family: var(--font-display);
            font-size: 2.5rem;
            font-weight: 600;
            color: var(--color-coffee);
            margin-bottom: 8px;
            line-height: 1;
        }

        .stat-label {
            font-size: 0.9rem;
            color: var(--color-taupe);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* ========================================
           CTA SECTION
           ======================================== */
        .testimonials-cta {
            text-align: center;
            margin-top: 60px;
        }

        .cta-button {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 16px 36px;
            background: transparent;
            border: 2px solid var(--color-espresso);
            color: var(--color-espresso);
            font-family: var(--font-body);
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            text-decoration: none;
            border-radius: 50px;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: all var(--transition-smooth);
        }

        .cta-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 0;
            height: 100%;
            background: var(--color-espresso);
            transition: width var(--transition-smooth);
            z-index: -1;
        }

        .cta-button:hover {
            color: var(--color-white);
        }

        .cta-button:hover::before {
            width: 100%;
        }

        .cta-button svg {
            width: 18px;
            height: 18px;
            transition: transform var(--transition-fast);
        }

        .cta-button:hover svg {
            transform: translateX(4px);
        }

        /* ========================================
           RESPONSIVE STYLES
           ======================================== */
        @media (max-width: 1200px) {
            .testimonials-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .testimonials-stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 900px) {
            .testimonials-section {
                padding: 80px 20px;
            }

            .section-header {
                margin-bottom: 50px;
            }

            .testimonials-grid {
                gap: 24px;
            }

            .testimonial-card {
                padding: 32px 24px;
            }
        }

        @media (max-width: 600px) {
            .testimonials-section {
                padding: 60px 16px;
            }

            .testimonials-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .testimonials-stats {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .testimonial-card {
                padding: 28px 20px;
            }

            .stat-number {
                font-size: 2rem;
            }

            .cta-button {
                padding: 14px 28px;
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>

<section class="testimonials-section" aria-label="Customer Testimonials">
    <div class="testimonials-container">
        <!-- Section Header -->
        <header class="section-header">
            <span class="section-label">What Our Customers Say</span>
            <h2 class="section-title">Testimonials</h2>
            <p class="section-subtitle">Discover why thousands of fashion lovers trust us for their wardrobe essentials</p>
        </header>

        <!-- Testimonials Grid -->
        <div class="testimonials-grid">
            
            <!-- Testimonial Card 1 -->
            <article class="testimonial-card">
                <div class="testimonial-rating">
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                </div>
                <p class="testimonial-text">
                    "Absolutely love the quality and fit! The cashmere sweater I ordered exceeded my expectations. The attention to detail and premium materials make every piece worth the investment."
                </p>
                <div class="customer-info">
                    <div class="customer-avatar">SM</div>
                    <div class="customer-details">
                        <h3 class="customer-name">Sarah Mitchell</h3>
                        <p class="customer-location">New York, NY</p>
                        <span class="verified-badge">
                            <svg class="verified-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                            </svg>
                            Verified Purchase
                        </span>
                    </div>
                </div>
            </article>

            <!-- Testimonial Card 2 -->
            <article class="testimonial-card">
                <div class="testimonial-rating">
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                </div>
                <p class="testimonial-text">
                    "Fast shipping and impeccable packaging. The wool overcoat is stunning and fits perfectly. This is my third purchase and I'm always impressed by the consistent quality."
                </p>
                <div class="customer-info">
                    <div class="customer-avatar">JC</div>
                    <div class="customer-details">
                        <h3 class="customer-name">James Chen</h3>
                        <p class="customer-location">San Francisco, CA</p>
                        <span class="verified-badge">
                            <svg class="verified-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                            </svg>
                            Verified Purchase
                        </span>
                    </div>
                </div>
            </article>

            <!-- Testimonial Card 3 -->
            <article class="testimonial-card">
                <div class="testimonial-rating">
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                </div>
                <p class="testimonial-text">
                    "The customer service team went above and beyond to help me find the perfect size. The leather boots are comfortable and stylish. Highly recommend for anyone looking for timeless pieces."
                </p>
                <div class="customer-info">
                    <div class="customer-avatar">ER</div>
                    <div class="customer-details">
                        <h3 class="customer-name">Emma Rodriguez</h3>
                        <p class="customer-location">Austin, TX</p>
                        <span class="verified-badge">
                            <svg class="verified-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                            </svg>
                            Verified Purchase
                        </span>
                    </div>
                </div>
            </article>

            <!-- Testimonial Card 4 -->
            <article class="testimonial-card">
                <div class="testimonial-rating">
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                </div>
                <p class="testimonial-text">
                    "Sustainable fashion at its finest! I appreciate the eco-friendly packaging and ethical sourcing. The merino wool scarf is incredibly soft and the craftsmanship is evident in every stitch."
                </p>
                <div class="customer-info">
                    <div class="customer-avatar">MK</div>
                    <div class="customer-details">
                        <h3 class="customer-name">Michael Kim</h3>
                        <p class="customer-location">Seattle, WA</p>
                        <span class="verified-badge">
                            <svg class="verified-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                            </svg>
                            Verified Purchase
                        </span>
                    </div>
                </div>
            </article>

            <!-- Testimonial Card 5 -->
            <article class="testimonial-card">
                <div class="testimonial-rating">
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                </div>
                <p class="testimonial-text">
                    "I've been searching for the perfect winter jacket and finally found it here. The quilted puffer is warm, lightweight, and incredibly stylish. Worth every penny!"
                </p>
                <div class="customer-info">
                    <div class="customer-avatar">LP</div>
                    <div class="customer-details">
                        <h3 class="customer-name">Lisa Parker</h3>
                        <p class="customer-location">Boston, MA</p>
                        <span class="verified-badge">
                            <svg class="verified-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                            </svg>
                            Verified Purchase
                        </span>
                    </div>
                </div>
            </article>

            <!-- Testimonial Card 6 -->
            <article class="testimonial-card">
                <div class="testimonial-rating">
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <svg class="star filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                </div>
                <p class="testimonial-text">
                    "Exceptional quality and timeless designs. The attention to detail in every piece shows true craftsmanship. My entire wardrobe is now filled with pieces from this collection!"
                </p>
                <div class="customer-info">
                    <div class="customer-avatar">DW</div>
                    <div class="customer-details">
                        <h3 class="customer-name">David Wilson</h3>
                        <p class="customer-location">Chicago, IL</p>
                        <span class="verified-badge">
                            <svg class="verified-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                            </svg>
                            Verified Purchase
                        </span>
                    </div>
                </div>
            </article>

        </div>

        <!-- Stats Section -->
        <div class="testimonials-stats">
            <div class="stat-item">
                <div class="stat-number">15K+</div>
                <div class="stat-label">Happy Customers</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">4.9</div>
                <div class="stat-label">Average Rating</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">98%</div>
                <div class="stat-label">Satisfaction Rate</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">12K+</div>
                <div class="stat-label">5-Star Reviews</div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="testimonials-cta">
            <a href="#" class="cta-button">
                Read All Reviews
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>
    </div>
</section>

</body>
</html>