<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - E-Commerce Store</title>
    <link rel="stylesheet" href="checkout-styles.css">

    <style>
        /* ========================================
   PREMIUM CHECKOUT STYLES - ENHANCED
   Old Money / Luxury / Minimal Aesthetic
   ======================================== */

/* ========================================
   COLOR PALETTE
   ======================================== */
:root {
    --primary: #2f2716;        /* Deep dark brown */
    --secondary: #7e5232;      /* Warm brown */
    --accent: #a8845e;         /* Muted gold */
    --bg-light: #c6baa5;       /* Beige / sand */
    --bg-soft: #b39c80;        /* Light taupe */
    --text-dark: #2f2716;
    --text-light: #c6baa5;
    --white: #ffffff;
    --shadow-soft: rgba(47, 39, 22, 0.08);
    --shadow-medium: rgba(47, 39, 22, 0.15);
    --shadow-dark: rgba(47, 39, 22, 0.25);
}

/* ========================================
   GLOBAL STYLES
   ======================================== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Cormorant', serif;
    background: linear-gradient(135deg, var(--bg-soft) 0%, #d4c8b0 100%);
    min-height: 100vh;
    padding: 40px 20px;
    color: var(--text-dark);
    line-height: 1.6;
    transition: background 0.8s cubic-bezier(0.23, 1, 0.32, 1);
}

/* ========================================
   TOAST NOTIFICATION - ENHANCED
   ======================================== */
.toast {
    position: fixed;
    top: 30px;
    right: 30px;
    background: var(--primary);
    color: var(--text-light);
    padding: 18px 28px;
    border-radius: 2px;
    box-shadow: 0 6px 25px var(--shadow-dark);
    transform: translateX(400px) translateY(-20px);
    opacity: 0;
    transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    z-index: 10000;
    font-size: 15px;
    font-weight: 400;
    letter-spacing: 0.5px;
    backdrop-filter: blur(10px);
    border-left: 3px solid var(--accent);
}

.toast.show {
    transform: translateX(0) translateY(0);
    opacity: 1;
}

.toast.error {
    background: #8b4513;
    border-left-color: #ff6b6b;
}

.toast.success {
    background: var(--secondary);
    border-left-color: #9bc53d;
}

/* ========================================
   MAIN CONTAINER - ENHANCED
   ======================================== */
.checkout-container {
    max-width: 900px;
    margin: 0 auto;
    background: var(--white);
    box-shadow: 0 15px 50px var(--shadow-dark);
    transform: translateY(20px);
    opacity: 0;
    animation: containerReveal 0.8s cubic-bezier(0.23, 1, 0.32, 1) 0.2s forwards;
    overflow: hidden;
    border-radius: 2px;
}

@keyframes containerReveal {
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

/* ========================================
   HEADER - ENHANCED
   ======================================== */
.checkout-header {
    background: linear-gradient(135deg, var(--primary) 0%, #3a3020 100%);
    padding: 50px 60px;
    color: var(--text-light);
    position: relative;
    overflow: hidden;
}

.checkout-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, transparent 30%, rgba(168, 132, 94, 0.1) 50%, transparent 70%);
    animation: shimmer 8s infinite linear;
}

@keyframes shimmer {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

.header-content {
    display: flex;
    flex-direction: column;
    gap: 20px;
    position: relative;
    z-index: 2;
}

.back-link {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: var(--bg-light);
    text-decoration: none;
    font-size: 14px;
    font-weight: 400;
    letter-spacing: 1px;
    text-transform: uppercase;
    transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    width: fit-content;
    padding: 8px 16px;
    border-radius: 2px;
    background: rgba(198, 186, 165, 0.1);
}

.back-link:hover {
    color: var(--accent);
    background: rgba(168, 132, 94, 0.2);
    transform: translateX(-5px);
}

.checkout-title {
    font-family: 'Playfair Display', serif;
    font-size: 42px;
    font-weight: 600;
    letter-spacing: 1px;
    color: var(--text-light);
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.header-divider {
    width: 60px;
    height: 2px;
    background: var(--accent);
    margin-top: 10px;
    transform-origin: left;
    animation: expandWidth 1s cubic-bezier(0.23, 1, 0.32, 1) 0.5s forwards;
    transform: scaleX(0);
}

@keyframes expandWidth {
    to { transform: scaleX(1); }
}

/* ========================================
   PROGRESS BAR - ENHANCED
   ======================================== */
.progress-wrapper {
    background: var(--bg-light);
    padding: 50px 60px;
    position: relative;
    overflow: hidden;
}

.progress-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
}

.progress-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    position: relative;
    z-index: 2;
    transition: all 0.4s ease;
}

.progress-step:hover:not(.active):not(.completed) .step-indicator {
    transform: scale(1.05);
    border-color: var(--accent);
}

.step-indicator {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: var(--white);
    border: 2px solid var(--bg-soft);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    box-shadow: 0 4px 12px var(--shadow-soft);
    position: relative;
    overflow: hidden;
}

.step-indicator::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle at center, transparent 30%, rgba(168, 132, 94, 0.1) 100%);
    opacity: 0;
    transition: opacity 0.4s ease;
}

.step-indicator:hover::after {
    opacity: 1;
}

.step-number {
    font-family: 'Playfair Display', serif;
    font-size: 20px;
    font-weight: 500;
    color: var(--bg-soft);
    transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    position: relative;
    z-index: 2;
}

.progress-step.active .step-indicator {
    border-color: var(--accent);
    background: var(--accent);
    transform: scale(1.1);
    box-shadow: 0 6px 20px rgba(168, 132, 94, 0.4);
}

.progress-step.active .step-number {
    color: var(--white);
}

.progress-step.completed .step-indicator {
    border-color: var(--secondary);
    background: var(--secondary);
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(126, 82, 50, 0.4); }
    70% { box-shadow: 0 0 0 10px rgba(126, 82, 50, 0); }
    100% { box-shadow: 0 0 0 0 rgba(126, 82, 50, 0); }
}

.progress-step.completed .step-number {
    color: var(--white);
}

.step-label {
    font-size: 13px;
    font-weight: 400;
    color: var(--text-dark);
    text-align: center;
    letter-spacing: 1px;
    text-transform: uppercase;
    opacity: 0.6;
    transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    transform: translateY(5px);
}

.progress-step.active .step-label,
.progress-step.completed .step-label {
    opacity: 1;
    transform: translateY(0);
    font-weight: 500;
}

.progress-step.active .step-label {
    color: var(--accent);
}

/* ========================================
   PROGRESS LINE - ENHANCED
   ======================================== */
.progress-line-container {
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 3px;
    transform: translateY(-50%);
    z-index: 1;
}

.progress-line-background {
    width: 100%;
    height: 100%;
    background: var(--bg-soft);
    position: relative;
    border-radius: 3px;
    overflow: hidden;
}

.progress-line-background::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
    animation: shimmerLine 3s infinite linear;
}

@keyframes shimmerLine {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

.progress-line-fill {
    position: absolute;
    top: 0;
    left: 0;
    height: 100%;
    width: 0%;
    background: linear-gradient(90deg, var(--secondary) 0%, var(--accent) 100%);
    border-radius: 3px;
    transition: width 0.8s cubic-bezier(0.23, 1, 0.32, 1);
    box-shadow: 0 0 10px rgba(168, 132, 94, 0.5);
}

.progress-line-fill::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    animation: fillShimmer 2s infinite linear;
}

@keyframes fillShimmer {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

/* Progress line connection dots */
.progress-connector {
    position: absolute;
    top: 50%;
    width: 12px;
    height: 12px;
    background: var(--bg-soft);
    border-radius: 50%;
    transform: translateY(-50%);
    transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    z-index: 3;
}

.progress-connector.active {
    background: var(--accent);
    transform: translateY(-50%) scale(1.2);
    box-shadow: 0 0 10px rgba(168, 132, 94, 0.7);
}

.progress-connector.completed {
    background: var(--secondary);
    transform: translateY(-50%) scale(1.1);
    box-shadow: 0 0 8px rgba(126, 82, 50, 0.5);
}

/* ========================================
   CHECKOUT CONTENT
   ======================================== */
.checkout-content {
    padding: 60px;
    background: var(--white);
    position: relative;
    overflow: hidden;
}

.checkout-step {
    animation: fadeInUp 0.6s cubic-bezier(0.23, 1, 0.32, 1);
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.step-title {
    font-family: 'Playfair Display', serif;
    font-size: 32px;
    font-weight: 600;
    margin-bottom: 20px;
    color: var(--text-dark);
    letter-spacing: 0.5px;
    position: relative;
    display: inline-block;
}

.step-title::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 0;
    width: 40px;
    height: 2px;
    background: var(--accent);
    transition: width 0.4s ease;
}

.step-title:hover::after {
    width: 100px;
}

/* ========================================
   CART ITEMS (STEP 1) - ENHANCED
   ======================================== */
.cart-items-container {
    display: flex;
    flex-direction: column;
    gap: 24px;
    margin-bottom: 40px;
}

.cart-item-checkout {
    display: flex;
    gap: 24px;
    padding: 30px;
    background: var(--bg-light);
    transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    border-left: 3px solid transparent;
    position: relative;
    overflow: hidden;
}

.cart-item-checkout:hover {
    background: var(--bg-soft);
    transform: translateY(-3px);
    box-shadow: 0 8px 20px var(--shadow-soft);
    border-left-color: var(--accent);
}

.cart-item-checkout::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.7s ease;
}

.cart-item-checkout:hover::before {
    left: 100%;
}

.item-image {
    width: 120px;
    height: 120px;
    object-fit: cover;
    background: var(--white);
    transition: all 0.4s ease;
    box-shadow: 0 4px 12px var(--shadow-soft);
}

.cart-item-checkout:hover .item-image {
    transform: scale(1.03);
    box-shadow: 0 6px 18px var(--shadow-medium);
}

.item-details {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.item-name {
    font-family: 'Playfair Display', serif;
    font-size: 20px;
    font-weight: 500;
    color: var(--text-dark);
    letter-spacing: 0.5px;
    transition: color 0.3s ease;
}

.cart-item-checkout:hover .item-name {
    color: var(--primary);
}

.item-variant {
    display: flex;
    gap: 20px;
    font-size: 14px;
    color: var(--secondary);
    letter-spacing: 0.5px;
}

.variant-item {
    display: flex;
    align-items: center;
    gap: 8px;
    transition: transform 0.3s ease;
}

.variant-item:hover {
    transform: translateX(3px);
}

.color-swatch {
    width: 18px;
    height: 18px;
    border-radius: 50%;
    border: 1px solid var(--bg-soft);
    transition: all 0.3s ease;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
}

.color-swatch:hover {
    transform: scale(1.2);
    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.15);
}

.item-price-qty {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: auto;
}

.item-qty {
    font-size: 14px;
    color: var(--secondary);
    letter-spacing: 0.5px;
    padding: 4px 12px;
    background: rgba(126, 82, 50, 0.1);
    border-radius: 2px;
    transition: all 0.3s ease;
}

.item-qty:hover {
    background: rgba(126, 82, 50, 0.2);
}

.item-price {
    font-family: 'Playfair Display', serif;
    font-size: 22px;
    font-weight: 500;
    color: var(--primary);
    transition: all 0.3s ease;
    position: relative;
}

.item-price::after {
    content: '';
    position: absolute;
    bottom: -3px;
    left: 0;
    width: 0;
    height: 1px;
    background: var(--accent);
    transition: width 0.4s ease;
}

.cart-item-checkout:hover .item-price::after {
    width: 100%;
}

/* ========================================
   CART SUMMARY - ENHANCED
   ======================================== */
.cart-summary {
    background: var(--bg-light);
    padding: 40px;
    margin-bottom: 40px;
    border-radius: 2px;
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
}

.cart-summary:hover {
    box-shadow: inset 0 0 0 1px var(--accent);
}

.summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 0;
    font-size: 16px;
    transition: all 0.3s ease;
    position: relative;
}

.summary-row:hover {
    transform: translateX(5px);
}

.summary-label {
    color: var(--secondary);
    letter-spacing: 1px;
    text-transform: uppercase;
    font-size: 13px;
    transition: color 0.3s ease;
}

.summary-row:hover .summary-label {
    color: var(--primary);
}

.summary-value {
    font-family: 'Playfair Display', serif;
    font-size: 18px;
    font-weight: 500;
    color: var(--text-dark);
    transition: color 0.3s ease;
}

.summary-row:hover .summary-value {
    color: var(--accent);
}

.summary-divider {
    width: 100%;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--accent), transparent);
    margin: 20px 0;
    opacity: 0.5;
}

.summary-total {
    padding-top: 20px;
}

.summary-total .summary-label {
    font-size: 15px;
}

.summary-total .summary-value {
    font-size: 26px;
    font-weight: 600;
    color: var(--primary);
    position: relative;
    padding-right: 10px;
}

.summary-total .summary-value::after {
    content: '';
    position: absolute;
    bottom: -5px;
    right: 0;
    width: 0;
    height: 2px;
    background: var(--accent);
    transition: width 0.6s ease;
}

.summary-total:hover .summary-value::after {
    width: 100%;
}

/* ========================================
   FORMS (STEP 2 & 3) - ENHANCED
   ======================================== */
.checkout-form {
    display: flex;
    flex-direction: column;
    gap: 28px;
    margin-bottom: 40px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 28px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 10px;
    position: relative;
}

.form-group label {
    font-size: 13px;
    font-weight: 400;
    color: var(--secondary);
    letter-spacing: 1px;
    text-transform: uppercase;
    transition: color 0.3s ease;
}

.form-group:focus-within label {
    color: var(--accent);
}

.form-group input,
.form-group select {
    padding: 16px 20px;
    border: 1px solid var(--bg-soft);
    background: var(--white);
    font-size: 15px;
    font-family: 'Cormorant', serif;
    color: var(--text-dark);
    transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    border-radius: 2px;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(168, 132, 94, 0.2);
    transform: translateY(-2px);
}

.form-group input::placeholder {
    color: var(--bg-soft);
    transition: color 0.3s ease;
}

.form-group input:focus::placeholder {
    color: transparent;
}

/* ========================================
   PAYMENT METHODS (STEP 3) - ENHANCED
   ======================================== */
.payment-methods {
    display: flex;
    flex-direction: column;
    gap: 16px;
    margin-bottom: 40px;
}

.payment-method {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 28px;
    border: 1px solid var(--bg-soft);
    background: var(--white);
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    position: relative;
    overflow: hidden;
}

.payment-method:hover {
    border-color: var(--accent);
    background: var(--bg-light);
    transform: translateX(5px);
}

.payment-method.active {
    border-color: var(--accent);
    background: var(--bg-light);
    box-shadow: 0 5px 15px rgba(168, 132, 94, 0.15);
}

.payment-method::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
    transition: left 0.6s ease;
}

.payment-method:hover::before {
    left: 100%;
}

.method-radio {
    width: 24px;
    height: 24px;
    border: 2px solid var(--bg-soft);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    position: relative;
}

.payment-method.active .method-radio {
    border-color: var(--accent);
    transform: scale(1.1);
}

.radio-inner {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: var(--accent);
    transform: scale(0);
    transition: transform 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
}

.payment-method.active .radio-inner {
    transform: scale(1);
}

.method-content {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.method-title {
    font-family: 'Playfair Display', serif;
    font-size: 18px;
    font-weight: 500;
    color: var(--text-dark);
    transition: color 0.3s ease;
}

.payment-method.active .method-title {
    color: var(--accent);
}

.method-subtitle {
    font-size: 13px;
    color: var(--secondary);
    letter-spacing: 0.5px;
    transition: color 0.3s ease;
}

.payment-method.active .method-subtitle {
    color: var(--primary);
}

.payment-form {
    margin-top: 30px;
    animation: fadeIn 0.6s ease;
}

.cod-info {
    margin-top: 30px;
    animation: fadeIn 0.6s ease 0.1s both;
}

.info-content {
    padding: 30px;
    background: var(--bg-light);
    border-left: 3px solid var(--accent);
    transition: all 0.4s ease;
}

.info-content:hover {
    background: var(--bg-soft);
    transform: translateX(3px);
}

.info-title {
    font-family: 'Playfair Display', serif;
    font-size: 18px;
    font-weight: 500;
    color: var(--text-dark);
    margin-bottom: 12px;
    transition: color 0.3s ease;
}

.info-content:hover .info-title {
    color: var(--primary);
}

.info-text {
    font-size: 15px;
    color: var(--secondary);
    line-height: 1.8;
    transition: color 0.3s ease;
}

.info-content:hover .info-text {
    color: var(--text-dark);
}

/* ========================================
   CONFIRMATION (STEP 4) - ENHANCED
   ======================================== */
.confirmation-content {
    text-align: center;
    padding: 40px 0;
    animation: fadeInUp 0.8s ease;
}

.confirmation-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--secondary) 0%, var(--accent) 100%);
    color: var(--white);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 48px;
    font-weight: 300;
    animation: iconPulse 2s infinite ease-in-out;
    box-shadow: 0 8px 25px rgba(126, 82, 50, 0.4);
}

@keyframes iconPulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.confirmation-title {
    font-family: 'Playfair Display', serif;
    font-size: 36px;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 20px;
    letter-spacing: 0.5px;
    animation: titleReveal 0.8s ease 0.3s both;
}

@keyframes titleReveal {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.confirmation-message {
    font-size: 16px;
    color: var(--secondary);
    margin-bottom: 50px;
    line-height: 1.8;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
    animation: fadeIn 0.8s ease 0.5s both;
}

.order-summary {
    background: var(--bg-light);
    padding: 50px;
    margin-bottom: 40px;
    text-align: left;
    border-radius: 2px;
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
}

.order-summary:hover {
    box-shadow: 0 8px 30px var(--shadow-soft);
    transform: translateY(-3px);
}

.summary-title {
    font-family: 'Playfair Display', serif;
    font-size: 24px;
    font-weight: 600;
    margin-bottom: 20px;
    color: var(--text-dark);
    letter-spacing: 0.5px;
    position: relative;
    display: inline-block;
}

.summary-title::after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 0;
    width: 40px;
    height: 2px;
    background: var(--accent);
    transition: width 0.4s ease;
}

.order-summary:hover .summary-title::after {
    width: 100px;
}

.summary-details {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    padding: 14px 0;
    border-bottom: 1px solid var(--bg-soft);
    transition: all 0.3s ease;
}

.summary-item:hover {
    transform: translateX(3px);
    border-bottom-color: var(--accent);
}

.summary-item:last-child {
    border-bottom: none;
}

.summary-item strong {
    color: var(--secondary);
    letter-spacing: 0.5px;
    font-size: 14px;
    text-transform: uppercase;
    transition: color 0.3s ease;
}

.summary-item:hover strong {
    color: var(--primary);
}

.summary-item span {
    font-family: 'Playfair Display', serif;
    color: var(--text-dark);
    font-size: 16px;
    transition: color 0.3s ease;
}

.summary-item:hover span {
    color: var(--accent);
}

.confirmation-actions {
    display: flex;
    justify-content: center;
    gap: 20px;
    animation: fadeIn 0.8s ease 0.7s both;
}

/* ========================================
   BUTTONS - ENHANCED
   ======================================== */
.step-actions {
    display: flex;
    gap: 20px;
    justify-content: flex-end;
}

.btn {
    padding: 16px 40px;
    border: none;
    font-size: 13px;
    font-weight: 400;
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    font-family: 'Cormorant', serif;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    border-radius: 2px;
    position: relative;
    overflow: hidden;
}

.btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.7s ease;
}

.btn:hover::before {
    left: 100%;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary) 0%, #3a3020 100%);
    color: var(--text-light);
    box-shadow: 0 4px 15px rgba(47, 39, 22, 0.3);
}

.btn-primary:hover {
    background: linear-gradient(135deg, #3a3020 0%, var(--primary) 100%);
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(47, 39, 22, 0.4);
}

.btn-primary:active {
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(47, 39, 22, 0.3);
}

.btn-primary:disabled {
    background: var(--bg-soft);
    cursor: not-allowed;
    opacity: 0.5;
    transform: none;
    box-shadow: none;
}

.btn-secondary {
    background: var(--bg-light);
    color: var(--text-dark);
    border: 1px solid var(--bg-soft);
    box-shadow: 0 4px 10px var(--shadow-soft);
}

.btn-secondary:hover {
    background: var(--bg-soft);
    transform: translateY(-3px);
    box-shadow: 0 8px 15px var(--shadow-medium);
    border-color: var(--accent);
}

.btn-secondary:active {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px var(--shadow-soft);
}

/* ========================================
   RESPONSIVE DESIGN - ENHANCED
   ======================================== */
@media (max-width: 768px) {
    body {
        padding: 20px 10px;
        background: var(--bg-soft);
    }

    .checkout-container {
        box-shadow: 0 10px 30px var(--shadow-dark);
    }

    .checkout-header {
        padding: 40px 30px;
    }

    .checkout-title {
        font-size: 32px;
    }

    .progress-wrapper {
        padding: 40px 20px;
    }

    .progress-bar {
        overflow-x: auto;
        padding-bottom: 10px;
    }

    .step-indicator {
        width: 44px;
        height: 44px;
    }

    .step-number {
        font-size: 18px;
    }

    .step-label {
        font-size: 11px;
    }

    .progress-line-container {
        display: none;
    }

    .checkout-content {
        padding: 40px 30px;
    }

    .step-title {
        font-size: 26px;
    }

    .form-row {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .cart-item-checkout {
        flex-direction: column;
        padding: 24px;
    }

    .item-image {
        width: 100%;
        height: 200px;
    }

    .item-price-qty {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }

    .step-actions {
        flex-direction: column-reverse;
        gap: 15px;
    }

    .btn {
        width: 100%;
        padding: 18px 20px;
    }

    .confirmation-actions {
        flex-direction: column;
        gap: 15px;
    }

    .cart-summary,
    .order-summary {
        padding: 30px;
    }

    .toast {
        right: 10px;
        left: 10px;
        top: 20px;
    }
}

@media (max-width: 480px) {
    .checkout-header {
        padding: 30px 20px;
    }

    .checkout-title {
        font-size: 28px;
    }

    .progress-wrapper {
        padding: 30px 15px;
    }

    .step-indicator {
        width: 40px;
        height: 40px;
    }

    .step-number {
        font-size: 16px;
    }

    .step-label {
        display: none;
    }

    .checkout-content {
        padding: 30px 20px;
    }

    .step-title {
        font-size: 24px;
    }

    .cart-summary,
    .order-summary {
        padding: 24px;
    }
    
    .confirmation-title {
        font-size: 28px;
    }
}

/* ========================================
   PRINT STYLES
   ======================================== */
@media print {
    body {
        background: var(--white);
        padding: 0;
    }

    .checkout-container {
        box-shadow: none;
    }

    .back-link,
    .progress-wrapper,
    .step-actions,
    .confirmation-actions {
        display: none !important;
    }

    .checkout-header {
        background: var(--white);
        color: var(--text-dark);
        border-bottom: 2px solid var(--accent);
    }

    .checkout-title {
        color: var(--text-dark);
    }
    
    .cart-item-checkout,
    .cart-summary,
    .order-summary {
        box-shadow: none !important;
        transform: none !important;
    }
}
    </style>
</head>
<body>
    
    <!-- Toast Notification -->
    <div id="toast" class="toast">
        <span id="toastMessage"></span>
    </div>

    <!-- Main Container -->
    <div class="checkout-container">
        <!-- Header -->
        <header class="checkout-header">
            <div class="header-content">
                <a href="index.php" class="back-link">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="19" y1="12" x2="5" y2="12"></line>
                        <polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                    Back to Shop
                </a>
                <h1 class="checkout-title">Checkout</h1>
            </div>
        </header>

        <!-- Progress Bar -->
        <div class="progress-bar">
            <div class="progress-step active" data-step="1">
                <div class="step-circle">
                    <span class="step-number">1</span>
                    <svg class="step-check" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                </div>
                <span class="step-label">Cart</span>
            </div>
            <div class="progress-line"></div>
            <div class="progress-step" data-step="2">
                <div class="step-circle">
                    <span class="step-number">2</span>
                    <svg class="step-check" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                </div>
                <span class="step-label">Shipping</span>
            </div>
            <div class="progress-line"></div>
            <div class="progress-step" data-step="3">
                <div class="step-circle">
                    <span class="step-number">3</span>
                    <svg class="step-check" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                </div>
                <span class="step-label">Payment</span>
            </div>
            <div class="progress-line"></div>
            <div class="progress-step" data-step="4">
                <div class="step-circle">
                    <span class="step-number">4</span>
                    <svg class="step-check" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                </div>
                <span class="step-label">Confirmation</span>
            </div>
        </div>

        <!-- Checkout Content -->
        <div class="checkout-content">
            <!-- Step 1: Cart Review -->
            <div class="checkout-step" id="step1" style="display: block;">
                <h2 class="step-title">Review Your Cart</h2>
                <div class="cart-items-container" id="cartItemsContainer">
                    <!-- Cart items will be dynamically inserted here -->
                </div>
                <div class="cart-summary">
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span id="subtotal">$0.00</span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping:</span>
                        <span id="shipping">$10.00</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total:</span>
                        <span id="total">$0.00</span>
                    </div>
                </div>
                <div class="step-actions">
                    <button class="btn btn-primary" onclick="goToStep(2)">Continue to Shipping</button>
                </div>
            </div>

            <!-- Step 2: Shipping Information -->
            <div class="checkout-step" id="step2" style="display: none;">
                <h2 class="step-title">Shipping Information</h2>
                <form id="shippingForm" class="checkout-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="fullName">Full Name *</label>
                            <input type="text" id="fullName" name="fullName" required placeholder="John Doe">
                        </div>
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required placeholder="john@example.com">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" required placeholder="+1 (555) 123-4567">
                        </div>
                        <div class="form-group">
                            <label for="country">Country *</label>
                            <select id="country" name="country" required>
                                <option value="">Select Country</option>
                                <option value="US">United States</option>
                                <option value="CA">Canada</option>
                                <option value="GB">United Kingdom</option>
                                <option value="AU">Australia</option>
                                <option value="DE">Germany</option>
                                <option value="FR">France</option>
                                <option value="IT">Italy</option>
                                <option value="ES">Spain</option>
                                <option value="JP">Japan</option>
                                <option value="CN">China</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="address">Street Address *</label>
                        <input type="text" id="address" name="address" required placeholder="123 Main Street, Apt 4B">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="city">City *</label>
                            <input type="text" id="city" name="city" required placeholder="New York">
                        </div>
                        <div class="form-group">
                            <label for="zipCode">ZIP / Postal Code *</label>
                            <input type="text" id="zipCode" name="zipCode" required placeholder="10001">
                        </div>
                    </div>
                </form>
                <div class="step-actions">
                    <button class="btn btn-secondary" onclick="goToStep(1)">Back to Cart</button>
                    <button class="btn btn-primary" onclick="validateAndContinue(2, 3)">Continue to Payment</button>
                </div>
            </div>

            <!-- Step 3: Payment -->
            <div class="checkout-step" id="step3" style="display: none;">
                <h2 class="step-title">Payment Method</h2>
                
                <!-- Payment Method Selection -->
                <div class="payment-methods">
                    <div class="payment-method active" data-method="card" onclick="selectPaymentMethod('card')">
                        <div class="method-radio">
                            <div class="radio-dot"></div>
                        </div>
                        <div class="method-info">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                                <line x1="1" y1="10" x2="23" y2="10"></line>
                            </svg>
                            <span>Credit / Debit Card</span>
                        </div>
                    </div>
                    <div class="payment-method" data-method="cod" onclick="selectPaymentMethod('cod')">
                        <div class="method-radio">
                            <div class="radio-dot"></div>
                        </div>
                        <div class="method-info">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="12" y1="1" x2="12" y2="23"></line>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                            <span>Cash on Delivery</span>
                        </div>
                    </div>
                </div>

                <!-- Card Payment Form -->
                <form id="cardForm" class="checkout-form payment-form" style="display: block;">
                    <div class="form-group">
                        <label for="cardNumber">Card Number *</label>
                        <input type="text" id="cardNumber" name="cardNumber" placeholder="1234 5678 9012 3456" maxlength="19">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="cardExpiry">Expiry Date *</label>
                            <input type="text" id="cardExpiry" name="cardExpiry" placeholder="MM/YY" maxlength="5">
                        </div>
                        <div class="form-group">
                            <label for="cardCVV">CVV *</label>
                            <input type="text" id="cardCVV" name="cardCVV" placeholder="123" maxlength="4">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="cardName">Cardholder Name *</label>
                        <input type="text" id="cardName" name="cardName" placeholder="John Doe">
                    </div>
                </form>

                <!-- Cash on Delivery Info -->
                <div id="codInfo" class="cod-info" style="display: none;">
                    <div class="info-box">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="16" x2="12" y2="12"></line>
                            <line x1="12" y1="8" x2="12.01" y2="8"></line>
                        </svg>
                        <div>
                            <h4>Cash on Delivery</h4>
                            <p>Pay with cash when your order is delivered to your doorstep. Please have the exact amount ready.</p>
                        </div>
                    </div>
                </div>

                <div class="step-actions">
                    <button class="btn btn-secondary" onclick="goToStep(2)">Back to Shipping</button>
                    <button class="btn btn-primary" onclick="placeOrder()">Place Order</button>
                </div>
            </div>

            <!-- Step 4: Confirmation -->
            <div class="checkout-step" id="step4" style="display: none;">
                <div class="confirmation-content">
                    <div class="success-icon">
                        <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                    </div>
                    <h2 class="confirmation-title">Thank You for Your Order!</h2>
                    <p class="confirmation-message">Your order has been successfully placed. We'll send you a confirmation email shortly.</p>
                    
                    <div class="order-summary">
                        <h3>Order Summary</h3>
                        <div class="summary-details" id="orderSummaryDetails">
                            <!-- Order details will be inserted here -->
                        </div>
                    </div>

                    <div class="confirmation-actions">
                        <a href="index.php" class="btn btn-primary">Continue Shopping</a>
                        <button class="btn btn-secondary" onclick="window.print()">Print Receipt</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
 <script>
    // ========================================
// CHECKOUT PAGE JAVASCRIPT
// Handles step navigation, cart reading from localStorage,
// form validation, and order processing
// ========================================

// Global variables
let currentStep = 1;
let cart = [];
let shippingCost = 10.00;
let orderData = {};

// ========================================
// INITIALIZATION
// ========================================
document.addEventListener('DOMContentLoaded', () => {
    loadCartFromLocalStorage();
    renderCartItems();
    updateProgressBar();
    initializeCardFormatting();
});

// ========================================
// LOAD CART FROM LOCALSTORAGE
// ========================================
function loadCartFromLocalStorage() {
    const savedCart = localStorage.getItem('cart');
    if (savedCart) {
        try {
            cart = JSON.parse(savedCart);
            console.log('Cart loaded:', cart);
        } catch (error) {
            console.error('Error parsing cart from localStorage:', error);
            cart = [];
        }
    } else {
        cart = [];
    }
}

// ========================================
// RENDER CART ITEMS (STEP 1)
// ========================================
function renderCartItems() {
    const container = document.getElementById('cartItemsContainer');
    
    if (!cart || cart.length === 0) {
        container.innerHTML = `
            <div class="cart-empty">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                </svg>
                <p>Your cart is empty</p>
                <a href="index.php" class="btn btn-primary" style="margin-top: 20px;">Continue Shopping</a>
            </div>
        `;
        
        // Disable continue button if cart is empty
        const continueBtn = document.querySelector('#step1 .btn-primary');
        if (continueBtn && continueBtn.textContent.includes('Continue')) {
            continueBtn.disabled = true;
            continueBtn.style.opacity = '0.5';
            continueBtn.style.cursor = 'not-allowed';
        }
        
        return;
    }

    // Render each cart item
    container.innerHTML = cart.map(item => {
        const itemTotal = (item.price * item.quantity).toFixed(2);
        const colorDisplay = item.color || 'N/A';
        const sizeDisplay = item.size || 'N/A';
        
        return `
            <div class="cart-item-checkout">
                <img src="${item.image || 'https://via.placeholder.com/100x100?text=No+Image'}" 
                     alt="${item.name}" 
                     class="item-image"
                     loading="lazy">
                <div class="item-details">
                    <h3 class="item-name">${item.name}</h3>
                    <div class="item-variant">
                        <div class="variant-item">
                            <span>Color:</span>
                            <div class="color-swatch" style="background-color: ${colorDisplay}"></div>
                        </div>
                        <div class="variant-item">
                            <span>Size: ${sizeDisplay}</span>
                        </div>
                    </div>
                    <div class="item-price-qty">
                        <span class="item-qty">Qty: ${item.quantity}</span>
                        <span class="item-price">$${itemTotal}</span>
                    </div>
                </div>
            </div>
        `;
    }).join('');

    // Update cart summary
    updateCartSummary();
}

// ========================================
// UPDATE CART SUMMARY
// ========================================
function updateCartSummary() {
    const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const total = subtotal + shippingCost;

    document.getElementById('subtotal').textContent = `$${subtotal.toFixed(2)}`;
    document.getElementById('shipping').textContent = `$${shippingCost.toFixed(2)}`;
    document.getElementById('total').textContent = `$${total.toFixed(2)}`;
}

// ========================================
// STEP NAVIGATION
// ========================================
function goToStep(stepNumber) {
    // Hide all steps
    document.querySelectorAll('.checkout-step').forEach(step => {
        step.style.display = 'none';
    });

    // Show target step
    const targetStep = document.getElementById(`step${stepNumber}`);
    if (targetStep) {
        targetStep.style.display = 'block';
        currentStep = stepNumber;
        updateProgressBar();
        
        // Scroll to top
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}

// ========================================
// UPDATE PROGRESS BAR
// ========================================
function updateProgressBar() {
    const steps = document.querySelectorAll('.progress-step');
    const lines = document.querySelectorAll('.progress-line');

    steps.forEach((step, index) => {
        const stepNumber = index + 1;
        
        if (stepNumber < currentStep) {
            // Completed steps
            step.classList.add('completed');
            step.classList.remove('active');
        } else if (stepNumber === currentStep) {
            // Current step
            step.classList.add('active');
            step.classList.remove('completed');
        } else {
            // Future steps
            step.classList.remove('active', 'completed');
        }
    });

    // Update progress lines
    lines.forEach((line, index) => {
        if (index < currentStep - 1) {
            line.classList.add('completed');
        } else {
            line.classList.remove('completed');
        }
    });
}

// ========================================
// FORM VALIDATION AND NAVIGATION
// ========================================
function validateAndContinue(fromStep, toStep) {
    if (fromStep === 2) {
        // Validate shipping form
        const form = document.getElementById('shippingForm');
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        // Store shipping data
        orderData.shipping = {
            fullName: document.getElementById('fullName').value,
            email: document.getElementById('email').value,
            phone: document.getElementById('phone').value,
            address: document.getElementById('address').value,
            city: document.getElementById('city').value,
            country: document.getElementById('country').value,
            zipCode: document.getElementById('zipCode').value
        };

        showToast('Shipping information saved', 'success');
    }

    goToStep(toStep);
}

// ========================================
// PAYMENT METHOD SELECTION
// ========================================
function selectPaymentMethod(method) {
    // Update active state
    document.querySelectorAll('.payment-method').forEach(el => {
        el.classList.remove('active');
    });
    
    const selectedMethod = document.querySelector(`.payment-method[data-method="${method}"]`);
    if (selectedMethod) {
        selectedMethod.classList.add('active');
    }

    // Show/hide appropriate forms
    const cardForm = document.getElementById('cardForm');
    const codInfo = document.getElementById('codInfo');

    if (method === 'card') {
        cardForm.style.display = 'block';
        codInfo.style.display = 'none';
        
        // Make card fields required
        document.getElementById('cardNumber').required = true;
        document.getElementById('cardExpiry').required = true;
        document.getElementById('cardCVV').required = true;
        document.getElementById('cardName').required = true;
    } else {
        cardForm.style.display = 'none';
        codInfo.style.display = 'block';
        
        // Remove required from card fields
        document.getElementById('cardNumber').required = false;
        document.getElementById('cardExpiry').required = false;
        document.getElementById('cardCVV').required = false;
        document.getElementById('cardName').required = false;
    }

    orderData.paymentMethod = method;
}

// ========================================
// CARD NUMBER FORMATTING
// ========================================
function initializeCardFormatting() {
    const cardNumberInput = document.getElementById('cardNumber');
    const cardExpiryInput = document.getElementById('cardExpiry');
    const cardCVVInput = document.getElementById('cardCVV');

    // Format card number (XXXX XXXX XXXX XXXX)
    if (cardNumberInput) {
        cardNumberInput.addEventListener('input', (e) => {
            let value = e.target.value.replace(/\s/g, '');
            value = value.replace(/\D/g, '');
            value = value.substring(0, 16);
            
            const parts = value.match(/.{1,4}/g);
            e.target.value = parts ? parts.join(' ') : value;
        });
    }

    // Format expiry date (MM/YY)
    if (cardExpiryInput) {
        cardExpiryInput.addEventListener('input', (e) => {
            let value = e.target.value.replace(/\D/g, '');
            
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            
            e.target.value = value;
        });
    }

    // Format CVV (numbers only)
    if (cardCVVInput) {
        cardCVVInput.addEventListener('input', (e) => {
            e.target.value = e.target.value.replace(/\D/g, '').substring(0, 4);
        });
    }
}

// ========================================
// PLACE ORDER
// ========================================
function placeOrder() {
    // Validate payment method selection
    if (!orderData.paymentMethod) {
        showToast('Please select a payment method', 'error');
        return;
    }

    // If card payment, validate card form
    if (orderData.paymentMethod === 'card') {
        const cardForm = document.getElementById('cardForm');
        if (!cardForm.checkValidity()) {
            cardForm.reportValidity();
            return;
        }

        // Store card data (in real app, this would be sent to payment processor)
        orderData.payment = {
            cardNumber: document.getElementById('cardNumber').value,
            cardExpiry: document.getElementById('cardExpiry').value,
            cardCVV: document.getElementById('cardCVV').value,
            cardName: document.getElementById('cardName').value
        };
    }

    // Store cart and totals
    orderData.cart = cart;
    orderData.subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    orderData.shipping = shippingCost;
    orderData.total = orderData.subtotal + orderData.shipping;
    orderData.orderDate = new Date().toLocaleString();
    orderData.orderNumber = 'ORD-' + Date.now();

    // Display order summary
    displayOrderSummary();

    // Clear cart from localStorage
    localStorage.removeItem('cart');
    cart = [];

    // Show confirmation step
    goToStep(4);

    showToast('Order placed successfully!', 'success');
}

// ========================================
// DISPLAY ORDER SUMMARY (STEP 4)
// ========================================
function displayOrderSummary() {
    const summaryContainer = document.getElementById('orderSummaryDetails');
    
    const html = `
        <div class="summary-item">
            <strong>Order Number:</strong>
            <span>${orderData.orderNumber}</span>
        </div>
        <div class="summary-item">
            <strong>Order Date:</strong>
            <span>${orderData.orderDate}</span>
        </div>
        <div class="summary-item">
            <strong>Customer Name:</strong>
            <span>${orderData.shipping.fullName}</span>
        </div>
        <div class="summary-item">
            <strong>Email:</strong>
            <span>${orderData.shipping.email}</span>
        </div>
        <div class="summary-item">
            <strong>Shipping Address:</strong>
            <span>${orderData.shipping.address}, ${orderData.shipping.city}, ${orderData.shipping.country} ${orderData.shipping.zipCode}</span>
        </div>
        <div class="summary-item">
            <strong>Payment Method:</strong>
            <span>${orderData.paymentMethod === 'card' ? 'Credit/Debit Card' : 'Cash on Delivery'}</span>
        </div>
        <div class="summary-item">
            <strong>Items:</strong>
            <span>${orderData.cart.length} item(s)</span>
        </div>
        <div class="summary-item">
            <strong>Subtotal:</strong>
            <span>$${orderData.subtotal.toFixed(2)}</span>
        </div>
        <div class="summary-item">
            <strong>Shipping:</strong>
            <span>$${orderData.shipping.toFixed(2)}</span>
        </div>
        <div class="summary-item" style="border-top: 2px solid #333; padding-top: 16px; margin-top: 16px; font-size: 18px;">
            <strong>Total:</strong>
            <strong>$${orderData.total.toFixed(2)}</strong>
        </div>
    `;

    summaryContainer.innerHTML = html;
}

// ========================================
// TOAST NOTIFICATION
// ========================================
function showToast(message, type = 'success') {
    const toast = document.getElementById('toast');
    const toastMessage = document.getElementById('toastMessage');
    
    toastMessage.textContent = message;
    toast.className = 'toast show ' + type;
    
    setTimeout(() => {
        toast.classList.remove('show');
    }, 3000);
}

// ========================================
// UTILITY FUNCTIONS
// ========================================

// Prevent form submission on Enter key (except in textareas)
document.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA') {
        e.preventDefault();
    }
});

// Handle browser back button
window.addEventListener('popstate', (e) => {
    if (currentStep > 1) {
        goToStep(currentStep - 1);
    }
});
 </script>
    
</body>
</html>