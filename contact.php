<?php
/**
 * Contact Page
 * Business Loan Management System
 */
$pageTitle = 'Contact Us';
?>
<?php include 'includes/header.php'; ?>

<style>
    .contact-page {
        --contact-green: var(--primary-color);
        --contact-orange: var(--secondary-color);
        --contact-bg: #f8fbfb;
        --contact-ink: #1e293b;
        --contact-muted: #64748b;
        --contact-border: rgba(15, 23, 42, 0.06);
    }

    .contact-page section {
        padding: 5rem 0;
    }

    .contact-hero {
        text-align: center;
        max-width: 800px;
        margin: 0 auto;
        padding-top: 8rem;
        padding-bottom: 3rem;
    }

    .contact-hero h1 {
        font-weight: 800;
        font-size: clamp(2.5rem, 5vw, 4.5rem);
        line-height: 1.1;
        margin-bottom: 1.5rem;
    }

    .contact-hero p {
        color: var(--contact-muted);
        font-size: 1.1rem;
        line-height: 1.7;
    }

    .contact-layout {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 3rem;
        margin-top: 2rem;
    }

    .contact-form-wrap {
        background: #ffffff;
        border: 1px solid var(--contact-border);
        border-radius: 24px;
        padding: 3rem;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        animation: fadeUp 0.7s ease forwards;
    }

    .contact-form-wrap h2 {
        font-weight: 700;
        font-size: 1.8rem;
        margin-bottom: 2rem;
    }

    .contact-form .form-group {
        margin-bottom: 1.5rem;
    }

    .contact-form .form-label {
        font-weight: 600;
        margin-bottom: 0.5rem;
        display: block;
    }

    .contact-form .form-control {
        width: 100%;
        padding: 1rem 1.25rem;
        border: 2px solid var(--contact-border);
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s;
        background: #f8fafc;
    }

    .contact-form .form-control:focus {
        border-color: var(--contact-green);
        background: #ffffff;
        outline: none;
    }

    .contact-btn {
        background: var(--contact-green);
        color: white;
        border: none;
        padding: 1rem 2rem;
        font-size: 1.1rem;
        font-weight: 600;
        border-radius: 12px;
        cursor: pointer;
        width: 100%;
        transition: transform 0.2s, background 0.3s;
    }

    .contact-btn:hover {
        background: #0d9488;
        transform: translateY(-2px);
    }

    .contact-info-wrap {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
        animation: fadeUp 0.7s ease backwards;
        animation-delay: 0.2s;
    }

    .info-card {
        background: white;
        border: 1px solid var(--contact-border);
        border-radius: 20px;
        padding: 2rem;
        display: flex;
        align-items: flex-start;
        gap: 1.25rem;
        box-shadow: 0 4px 15px rgba(15, 23, 42, 0.02);
        transition: transform 0.3s;
    }

    .info-card:hover {
        transform: translateY(-5px);
    }

    .info-icon-wrap {
        background: var(--contact-bg);
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--contact-green);
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .info-content h3 {
        font-size: 1.1rem;
        font-weight: 700;
        margin: 0 0 0.5rem 0;
    }

    .info-content p {
        color: var(--contact-muted);
        margin: 0;
        line-height: 1.5;
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 900px) {
        .contact-layout {
            grid-template-columns: 1fr;
        }
    }
</style>

<main class="contact-page">
    <section>
        <div class="container">
            <div class="contact-hero">
                <h1>We're here to help you out.</h1>
                <p>Have a question or need support with the Business Loan Management System? Send us a message or reach out using the contact details below.</p>
            </div>

            <div class="contact-layout">
                <div class="contact-form-wrap">
                    <h2>Send us a Message</h2>
                    <form id="contactForm" method="POST" action="process_contact.php" class="contact-form">
                        <div class="form-group">
                            <label class="form-label">Your Name</label>
                            <input type="text" class="form-control" name="name" placeholder="John Doe" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" name="email" placeholder="john@example.com" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Message</label>
                            <textarea class="form-control" name="message" rows="5" placeholder="How can we help?" required></textarea>
                        </div>
                        <button type="submit" class="contact-btn">Send Message <i class="fas fa-paper-plane"></i></button>
                    </form>
                </div>

                <div class="contact-info-wrap">
                    <div class="info-card">
                        <div class="info-icon-wrap"><i class="fas fa-envelope"></i></div>
                        <div class="info-content">
                            <h3>Email Us</h3>
                            <p>support@blmsystem.com</p>
                        </div>
                    </div>
                    <div class="info-card">
                        <div class="info-icon-wrap"><i class="fas fa-phone-alt"></i></div>
                        <div class="info-content">
                            <h3>Call Us</h3>
                            <p>+1 234 567 890</p>
                        </div>
                    </div>
                    <div class="info-card">
                        <div class="info-icon-wrap"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="info-content">
                            <h3>Visit Us</h3>
                            <p>123 Business Street<br>City, State 12345</p>
                        </div>
                    </div>
                    <div class="info-card">
                        <div class="info-icon-wrap"><i class="fas fa-clock"></i></div>
                        <div class="info-content">
                            <h3>Business Hours</h3>
                            <p>Mon - Fri: 9:00 AM - 6:00 PM</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
