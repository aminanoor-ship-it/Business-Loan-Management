<?php
/**
 * Services Page
 * Business Loan Management System
 */
$pageTitle = 'Services';
?>
<?php include 'includes/header.php'; ?>

<style>
    .services-page {
        --services-green: var(--primary-color);
        --services-orange: var(--secondary-color);
        --services-bg: #f8fbfb;
        --services-ink: #1e293b;
        --services-muted: #64748b;
        --services-border: rgba(15, 23, 42, 0.06);
    }

    .services-page section {
        padding: 5rem 0;
    }

    .services-hero {
        text-align: center;
        max-width: 800px;
        margin: 0 auto;
        padding-top: 8rem;
        padding-bottom: 3rem;
    }

    .services-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--services-orange);
        font-weight: 700;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        margin-bottom: 1.25rem;
    }

    .services-kicker::before,
    .services-kicker::after {
        content: "";
        width: 2rem;
        height: 2px;
        background: var(--services-orange);
        border-radius: 2px;
    }

    .services-hero h1 {
        color: var(--services-green);
        font-weight: 800;
        font-size: clamp(2.5rem, 5vw, 4.5rem);
        line-height: 1.1;
        margin-bottom: 1.5rem;
    }

    .services-hero p {
        color: var(--services-muted);
        font-size: 1.1rem;
        line-height: 1.7;
    }

    .services-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }

    .service-card {
        background: #ffffff;
        border: 1px solid var(--services-border);
        border-radius: 20px;
        padding: 2.5rem 2rem;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.03);
        transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        position: relative;
        overflow: hidden;
        animation: fadeUp 0.7s ease forwards;
        opacity: 0;
        transform: translateY(20px);
    }
    
    .service-card:nth-child(1) { animation-delay: 0.1s; }
    .service-card:nth-child(2) { animation-delay: 0.2s; }
    .service-card:nth-child(3) { animation-delay: 0.3s; }
    .service-card:nth-child(4) { animation-delay: 0.4s; }
    .service-card:nth-child(5) { animation-delay: 0.5s; }
    .service-card:nth-child(6) { animation-delay: 0.6s; }

    .service-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: var(--services-green);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.4s ease;
    }

    .service-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
    }

    .service-card:hover::before {
        transform: scaleX(1);
    }

    .service-icon-wrap {
        width: 76px;
        height: 76px;
        background: rgba(16, 185, 129, 0.1);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
        transition: background 0.3s ease;
    }

    .service-card:hover .service-icon-wrap {
        background: var(--services-green);
    }

    .service-icon-wrap i {
        font-size: 2rem;
        color: var(--services-green);
        transition: color 0.3s ease, transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .service-card:hover .service-icon-wrap i {
        color: #ffffff;
        transform: scale(1.15);
    }

    .service-card h3 {
        color: var(--services-ink);
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .service-card p {
        color: var(--services-muted);
        line-height: 1.7;
        margin: 0;
    }

    .additional-features {
        margin-top: 5rem;
        background: var(--services-bg);
        border-radius: 26px;
        padding: 4rem;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        align-items: center;
    }

    .features-content h2 {
        color: var(--services-green);
        font-weight: 800;
        font-size: 2.5rem;
        margin-bottom: 1.5rem;
    }

    .features-content p {
        color: var(--services-muted);
        font-size: 1.05rem;
        line-height: 1.7;
        margin-bottom: 2rem;
    }

    .features-list {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.25rem;
    }

    .feature-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        color: var(--services-ink);
        font-weight: 500;
    }

    .feature-item i {
        color: var(--services-orange);
        font-size: 1.1rem;
    }

    .features-visual {
        position: relative;
        background: #ffffff;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.05);
        border: 1px solid var(--services-border);
    }

    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 1024px) {
        .services-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .additional-features {
            grid-template-columns: 1fr;
            padding: 3rem 2rem;
            gap: 2.5rem;
        }
    }

    @media (max-width: 640px) {
        .services-grid {
            grid-template-columns: 1fr;
        }
        .services-hero {
            padding-top: 6rem;
        }
        .features-list {
            grid-template-columns: 1fr;
        }
        .additional-features {
            padding: 2rem 1.5rem;
        }
    }
</style>

<main class="services-page">
    <section>
        <div class="container">
            <div class="services-hero">
                <span class="services-kicker">Our Features</span>
                <h1>Comprehensive credit solutions for shops.</h1>
                <p>We provide a full suite of tools designed specifically to help store owners track debt, manage trust-based sales, and automatically calculate payments without hassle.</p>
            </div>

            <div class="services-grid">
                <!-- Service 1 -->
                <div class="service-card">
                    <div class="service-icon-wrap">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h3>Customer Registration</h3>
                    <p>Register and manage customer accounts with their personal details, contact information, and account history. Keep all your customer information organized and easily accessible.</p>
                </div>

                <!-- Service 2 -->
                <div class="service-card">
                    <div class="service-icon-wrap">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <h3>Credit Sales Recording</h3>
                    <p>Record every credit sale with products, quantities, unit prices, and automatic total calculation. Track each transaction with date and optional notes.</p>
                </div>

                <!-- Service 3 -->
                <div class="service-card">
                    <div class="service-icon-wrap">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <h3>Payment Tracking</h3>
                    <p>Record customer payments and automatically update their remaining balance. Track payment history with date, amount, and payment method.</p>
                </div>

                <!-- Service 4 -->
                <div class="service-card">
                    <div class="service-icon-wrap">
                        <i class="fas fa-calculator"></i>
                    </div>
                    <h3>Balance Calculation</h3>
                    <p>Automatic calculation of total debt, total paid, and remaining balance for each customer. Always know exactly where your accounts stand.</p>
                </div>

                <!-- Service 5 -->
                <div class="service-card">
                    <div class="service-icon-wrap">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h3>Financial Reporting</h3>
                    <p>Generate comprehensive reports including outstanding balances, fully paid accounts, daily and monthly summaries, and export capabilities.</p>
                </div>

                <!-- Service 6 -->
                <div class="service-card">
                    <div class="service-icon-wrap">
                        <i class="fas fa-history"></i>
                    </div>
                    <h3>History Management</h3>
                    <p>View complete credit history and payment history for each customer. Track every transaction and payment made over time.</p>
                </div>
            </div>

            <!-- Additional Features Section -->
            <div class="additional-features">
                <div class="features-content">
                    <h2>Everything you need, nothing you don't.</h2>
                    <p>Our platform goes beyond basic tracking. We've included essential system features to keep your shop's operations secure, filterable, and accessible anywhere.</p>
                    
                    <div class="features-list">
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            Product inventory management
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            Responsive mobile design
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            Credit due date tracking
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            Secure auth & role access
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            Search and filter tools
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            Data export to CSV
                        </div>
                    </div>
                </div>
                
                <div class="features-visual">
                    <div style="background: rgba(16, 185, 129, 0.05); padding: 2rem; border-radius: 12px; text-align: center;">
                        <i class="fas fa-laptop-code" style="font-size: 5rem; color: var(--services-green); margin-bottom: 2rem;"></i>
                        <h4 style="color: var(--services-ink); font-size: 1.25rem; font-weight: 700; margin-bottom: 0.5rem;">Modern Platform</h4>
                        <p style="color: var(--services-muted); margin: 0;">Built for performance, simplicity, and your daily convenience.</p>
                    </div>
                </div>
            </div>
            
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>