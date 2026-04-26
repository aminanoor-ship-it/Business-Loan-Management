<?php
/**
 * About Us Page
 * Business Loan Management System
 */
$pageTitle = 'About Us';
$teamMembers = [
    [
        'name' => 'Amina Noor Abdi',
        'role' => 'Developer',
        'description' => 'Builds simple tools that make customer credit records easier to manage and review.',
        'avatar' => 'https://api.dicebear.com/7.x/adventurer/svg?seed=Amina%20Noor&backgroundColor=dbeafe'
    ],
    [
        'name' => 'Asiya Ibrahime Ismacil',
        'role' => 'Team Member',
        'description' => 'Creates clean features for tracking sales, balances, reports, and payment history.',
        'avatar' => 'https://api.dicebear.com/7.x/adventurer/svg?seed=Asiya%20Ibrahime&backgroundColor=fef3c7'
    ],
    [
        'name' => 'Zamzam Othamn',
        'role' => 'Developer',
        'description' => 'Focuses on smooth screens, clear validation, and friendly day-to-day workflows.',
        'avatar' => 'https://api.dicebear.com/7.x/adventurer/svg?seed=Zamzam&backgroundColor=ecfeff'
    ]
];
?>
<?php include 'includes/header.php'; ?>

<style>
    .about-page {
        --about-green: var(--primary-color);
        --about-green-dark: #142b47;
        --about-orange: var(--primary-light);
        --about-cream: #f1f5f9;
        --about-ink: #1e293b;
        --about-muted: #64748b;
        background: #ffffff;
        color: var(--about-ink);
    }

    .about-page * {
        letter-spacing: 0;
    }

    .about-hero {
        position: relative;
        overflow: hidden;
        padding: 7rem 0 4.5rem;
        background: var(--about-cream);
    }

    .about-hero-grid,
    .about-story-grid,
    .about-values-grid,
    .business-grid,
    .team-grid {
        display: grid;
        gap: 2rem;
    }

    .about-hero-grid {
        grid-template-columns: minmax(0, 1fr) minmax(320px, 0.9fr);
        align-items: center;
    }

    .about-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--about-green);
        font-weight: 800;
        margin-bottom: 1rem;
        text-transform: uppercase;
    }

    .about-kicker::before {
        content: "";
        width: 0.7rem;
        height: 0.7rem;
        border-radius: 50%;
        background: var(--about-orange);
    }

    .about-hero h1,
    .about-section-title h2,
    .story-copy h2,
    .business-copy h2,
    .team-intro h3 {
        color: var(--about-green);
        font-weight: 800;
        line-height: 1.06;
    }

    .about-hero h1 {
        max-width: 680px;
        font-size: clamp(3rem, 7vw, 5.5rem);
        margin-bottom: 1.1rem;
    }

    .about-hero p {
        max-width: 620px;
        color: #3f4f4b;
        font-size: 1.05rem;
        line-height: 1.75;
        margin-bottom: 1.75rem;
    }

    .about-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        align-items: center;
    }

    .about-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        border-radius: 8px;
        padding: 0.95rem 1.35rem;
        font-weight: 800;
        text-decoration: none;
        transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
    }

    .about-btn-primary {
        color: #ffffff;
        background: var(--about-orange);
        box-shadow: 0 16px 30px rgba(45, 90, 138, 0.22);
    }

    .about-btn-outline {
        color: var(--about-ink);
        border: 2px solid rgba(23, 51, 45, 0.7);
        background: transparent;
    }

    .about-btn:hover {
        transform: translateY(-3px);
    }

    .hero-visual,
    .story-visual {
        position: relative;
        min-height: 390px;
    }

    .blob-photo {
        position: absolute;
        inset: 2.2rem 0 auto auto;
        width: min(92%, 430px);
        aspect-ratio: 1.2;
        overflow: hidden;
        border-radius: 34% 66% 48% 52% / 42% 35% 65% 58%;
        background: linear-gradient(135deg, #cfeee4, #ffffff);
        box-shadow: 0 28px 70px rgba(30, 58, 95, 0.18);
    }

    .blob-photo svg {
        width: 100%;
        height: 100%;
        display: block;
    }

    .orange-burst {
        position: absolute;
        width: 128px;
        height: 128px;
        left: 8%;
        top: 52%;
        animation: slowSpin 18s linear infinite;
    }

    .orange-burst::before,
    .orange-burst::after {
        content: "";
        position: absolute;
        inset: 0;
        background: var(--about-orange);
        clip-path: polygon(50% 0, 61% 35%, 100% 50%, 61% 65%, 50% 100%, 39% 65%, 0 50%, 39% 35%);
    }

    .orange-burst::after {
        transform: rotate(45deg);
    }

    .floating-stat {
        position: absolute;
        right: 0;
        bottom: 1rem;
        z-index: 2;
        display: grid;
        gap: 0.15rem;
        min-width: 190px;
        padding: 1rem 1.1rem;
        border-radius: 14px;
        background: #ffffff;
        box-shadow: 0 20px 55px rgba(23, 51, 45, 0.14);
    }

    .floating-stat strong {
        color: var(--about-orange);
        font-size: 1.8rem;
    }

    .floating-stat span {
        color: var(--about-muted);
        font-size: 0.9rem;
    }

    .about-section {
        padding: 4.5rem 0;
    }

    .about-section-title {
        max-width: 720px;
        margin-bottom: 2rem;
    }

    .about-section-title h2,
    .story-copy h2,
    .business-copy h2,
    .team-intro h3 {
        font-size: clamp(2.2rem, 4vw, 3.4rem);
        margin-bottom: 0.8rem;
    }

    .about-section-title p,
    .story-copy p,
    .business-copy p {
        color: var(--about-muted);
        font-size: 1rem;
        line-height: 1.75;
    }

    .about-story-grid {
        grid-template-columns: minmax(280px, 0.85fr) minmax(0, 1fr);
        align-items: center;
    }

    .story-visual {
        min-height: 430px;
    }

    .story-visual .blob-photo {
        inset: 1rem auto auto 0;
        width: min(95%, 440px);
        border-radius: 55% 45% 44% 56% / 50% 38% 62% 50%;
    }

    .story-visual .orange-burst {
        left: 40%;
        top: 1rem;
        z-index: 2;
    }

    .story-panel {
        border-left: 5px solid var(--about-orange);
        padding: 1.4rem 0 1.4rem 1.5rem;
        margin-top: 1.3rem;
        color: var(--about-muted);
        line-height: 1.75;
    }

    .about-values-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .value-card {
        min-height: 250px;
        padding: 2rem;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
        border: 1px solid rgba(0, 107, 83, 0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .value-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 28px 65px rgba(15, 23, 42, 0.13);
    }

    .value-icon {
        width: 58px;
        height: 58px;
        display: grid;
        place-items: center;
        border-radius: 16px;
        color: #ffffff;
        background: var(--about-green);
        margin-bottom: 1.2rem;
        font-size: 1.45rem;
    }

    .value-card:nth-child(2) .value-icon {
        background: var(--about-orange);
    }

    .value-card h3 {
        color: var(--about-ink);
        margin-bottom: 0.75rem;
        font-size: 1.35rem;
    }

    .value-card p {
        color: var(--about-muted);
        line-height: 1.7;
        margin: 0;
    }

    .business-band {
        border-radius: 26px;
        padding: 3rem;
        background: var(--about-green);
        color: #ffffff;
        overflow: hidden;
        position: relative;
    }

    .business-band::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        right: -70px;
        top: -70px;
        border-radius: 50%;
        background: rgba(45, 90, 138, 0.28);
    }

    .business-grid {
        grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.1fr);
        position: relative;
        z-index: 1;
        align-items: start;
    }

    .business-copy h2,
    .business-copy p {
        color: #ffffff;
    }

    .business-copy p {
        opacity: 0.86;
    }

    .business-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.9rem;
    }

    .business-chip {
        display: flex;
        align-items: center;
        gap: 0.7rem;
        padding: 1rem;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.14);
        backdrop-filter: blur(4px);
    }

    .business-chip i {
        color: var(--about-orange);
    }

    .team-section {
        margin-top: 0;
        padding: 4rem 2rem;
        border-radius: 26px;
        background: #e9e9e9;
    }

    .team-intro {
        text-align: center;
        max-width: 760px;
        margin: 0 auto 3rem;
    }

    .team-intro h3 {
        color: var(--about-orange);
        font-weight: 400;
        margin-bottom: 0;
    }

    .team-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
        align-items: stretch;
        gap: 2rem;
        max-width: 1120px;
        margin: 0 auto;
    }

    .team-card {
        display: flex;
        flex-direction: column;
        min-height: 250px;
        background: transparent;
        transform: translateY(18px);
        opacity: 0;
        animation: teamFadeUp 0.7s ease forwards;
        transition: transform 0.35s ease;
    }

    .team-card:nth-child(2) {
        animation-delay: 0.12s;
    }

    .team-card:nth-child(3) {
        animation-delay: 0.24s;
    }

    .team-card:hover {
        transform: translateY(-10px) scale(1.02);
    }

    .team-avatar-wrap {
        width: 185px;
        height: 185px;
        margin: 2.8rem auto 2.2rem;
        padding: 0.35rem;
        border: 4px solid #9bb6d3;
        border-radius: 50%;
        background: #f1f1f1;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .team-avatar {
        width: 100%;
        height: 100%;
        display: block;
        border-radius: 50%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }

    .team-card:hover .team-avatar {
        transform: scale(1.05);
    }

    .team-card-body {
        display: flex;
        flex: 1;
        flex-direction: column;
        align-items: center;
        padding: 0 2rem 2rem;
        text-align: center;
    }

    .team-card h4 {
        color: #101010;
        font-size: 1.55rem;
        font-weight: 600;
        margin-bottom: 1.35rem;
    }

    .team-card p {
        color: #656565;
        font-size: 1rem;
        font-style: italic;
        line-height: 1.75;
        margin: 0 auto 1.45rem;
        max-width: 260px;
    }

    .team-role {
        display: block;
        color: #111111;
        font-size: 0.98rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        margin-top: auto;
        margin-bottom: 1.8rem;
    }

    .team-socials {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 1.25rem;
    }

    .team-socials a {
        color: #030303;
        font-size: 1.25rem;
        transition: color 0.25s ease, transform 0.25s ease;
    }

    .team-socials a:hover {
        color: var(--about-orange);
        transform: translateY(-3px);
    }

    @keyframes teamFadeUp {
        from {
            opacity: 0;
            transform: translateY(24px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slowSpin {
        to {
            transform: rotate(360deg);
        }
    }

    @media (max-width: 980px) {
        .about-hero-grid,
        .about-story-grid,
        .business-grid {
            grid-template-columns: 1fr;
        }

        .hero-visual,
        .story-visual {
            min-height: 330px;
        }

        .blob-photo,
        .story-visual .blob-photo {
            position: relative;
            inset: auto;
            margin: 0 auto;
        }

        .floating-stat {
            right: 1rem;
        }

        .about-values-grid,
        .team-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 680px) {
        .about-hero {
            padding-top: 5.5rem;
        }

        .about-actions,
        .about-btn {
            width: 100%;
            justify-content: center;
        }

        .about-values-grid,
        .business-list,
        .team-grid {
            grid-template-columns: 1fr;
        }

        .business-band,
        .team-section {
            padding: 2.25rem 1rem;
            border-radius: 18px;
        }

        .team-card {
            min-height: 460px;
        }

        .team-avatar-wrap {
            width: 165px;
            height: 165px;
        }
    }
</style>

<main class="about-page">
    <section class="about-hero">
        <div class="container">
            <div class="about-hero-grid">
                <div>
                    <span class="about-kicker">About Us</span>
                    <h1>Credit management made clear for small shops.</h1>
                    <p>Business Loan Management System helps shop owners register customers, record credit sales, track payments, and understand balances from one friendly workspace.</p>
                    <div class="about-actions">
                        <a href="contact.php" class="about-btn about-btn-primary">
                            <i class="fas fa-paper-plane"></i> Contact Us
                        </a>
                        <a href="services.php" class="about-btn about-btn-outline">
                            <i class="fas fa-layer-group"></i> View Services
                        </a>
                    </div>
                </div>
                <div class="hero-visual" aria-hidden="true">
                    <div class="orange-burst"></div>
                    <div class="blob-photo">
                        <svg viewBox="0 0 520 430" xmlns="http://www.w3.org/2000/svg" role="img">
                            <rect width="520" height="430" fill="#dff3ed"/>
                            <circle cx="410" cy="80" r="72" fill="#2d5a8a" opacity=".2"/>
                            <rect x="72" y="82" width="330" height="230" rx="24" fill="#ffffff"/>
                            <rect x="104" y="118" width="135" height="24" rx="12" fill="#1e3a5f"/>
                            <rect x="104" y="164" width="250" height="18" rx="9" fill="#dce8e4"/>
                            <rect x="104" y="202" width="214" height="18" rx="9" fill="#dce8e4"/>
                            <rect x="104" y="240" width="170" height="18" rx="9" fill="#dce8e4"/>
                            <circle cx="385" cy="242" r="78" fill="#f1f5f9"/>
                            <circle cx="385" cy="202" r="32" fill="#f0b68f"/>
                            <path d="M314 328c11-58 45-90 71-90s60 32 71 90H314z" fill="#1e3a5f"/>
                            <path d="M364 196c18 12 47 7 58-10-4-28-20-45-42-45-25 0-42 23-40 54 7 0 15 0 24 1z" fill="#17332d"/>
                            <rect x="272" y="300" width="134" height="26" rx="13" fill="#2d5a8a"/>
                        </svg>
                    </div>
                    <div class="floating-stat">
                        <strong>360°</strong>
                        <span>Customer credit visibility</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="about-section">
        <div class="container">
            <div class="about-story-grid">
                <div class="story-visual" aria-hidden="true">
                    <div class="orange-burst"></div>
                    <div class="blob-photo">
                        <svg viewBox="0 0 520 430" xmlns="http://www.w3.org/2000/svg" role="img">
                            <rect width="520" height="430" fill="#edf7f4"/>
                            <rect x="95" y="86" width="330" height="262" rx="28" fill="#ffffff"/>
                            <rect x="126" y="130" width="95" height="95" rx="20" fill="#1e3a5f"/>
                            <rect x="241" y="130" width="150" height="18" rx="9" fill="#2d5a8a"/>
                            <rect x="241" y="170" width="118" height="18" rx="9" fill="#d7e4df"/>
                            <rect x="126" y="252" width="265" height="18" rx="9" fill="#d7e4df"/>
                            <rect x="126" y="294" width="210" height="18" rx="9" fill="#d7e4df"/>
                            <circle cx="174" cy="177" r="34" fill="#f1f5f9"/>
                            <path d="M126 320c13-56 31-82 48-82s35 26 48 82H126z" fill="#2d5a8a"/>
                        </svg>
                    </div>
                </div>
                <div class="story-copy">
                    <span class="about-kicker">Our Story</span>
                    <h2>Built for everyday credit work.</h2>
                    <p>We created this system for small businesses that need a practical way to manage trust-based sales. The goal is simple: make every customer balance, sale, due date, and payment easy to find and easy to understand.</p>
                    <div class="story-panel">
                        From customer registration to financial reports, the platform keeps the important details organized so shop owners can focus on serving customers and growing their business.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="about-section" style="background: #f8fbfa;">
        <div class="container">
            <div class="about-section-title">
                <span class="about-kicker">What Drives Us</span>
                <h2>A cleaner way to manage debt, payments, and trust.</h2>
                <p>Every section of the system is designed to reduce confusion, prevent mistakes, and make daily credit work feel lighter.</p>
            </div>

            <div class="about-values-grid">
                <div class="value-card">
                    <div class="value-icon"><i class="fas fa-bullseye"></i></div>
                    <h3>Our Mission</h3>
                    <p>To provide small businesses with an affordable, easy-to-use credit management solution that helps them keep full control of their records.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon"><i class="fas fa-eye"></i></div>
                    <h3>Our Vision</h3>
                    <p>To become a trusted credit management tool for shops and supermarkets that want reliable records without complicated software.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon"><i class="fas fa-shield-alt"></i></div>
                    <h3>Why Choose Us?</h3>
                    <p>Simple workflows, clear balances, quick customer lookup, useful reports, and secure access for everyday business operations.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="about-section">
        <div class="container">
            <div class="business-band">
                <div class="business-grid">
                    <div class="business-copy">
                        <span class="about-kicker" style="color: #ffffff;">Perfect For</span>
                        <h2>Small businesses that sell on credit.</h2>
                        <p>Whether you manage a grocery store, pharmacy, hardware shop, or boutique, the system gives your team a clear view of who owes what and when payments are due.</p>
                    </div>
                    <div class="business-list">
                        <div class="business-chip"><i class="fas fa-store"></i> Small supermarkets</div>
                        <div class="business-chip"><i class="fas fa-shopping-basket"></i> Grocery stores</div>
                        <div class="business-chip"><i class="fas fa-pills"></i> Pharmacies</div>
                        <div class="business-chip"><i class="fas fa-tools"></i> Hardware stores</div>
                        <div class="business-chip"><i class="fas fa-tshirt"></i> Clothing shops</div>
                        <div class="business-chip"><i class="fas fa-handshake"></i> Credit-based retailers</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="about-section">
        <div class="container">
            <div class="team-section">
                <div class="team-intro">
                    <h3>Meet Our Team</h3>
                </div>

                <div class="team-grid">
                    <?php foreach ($teamMembers as $member): ?>
                    <div class="team-card">
                        <div class="team-avatar-wrap">
                            <img class="team-avatar" src="<?php echo htmlspecialchars($member['avatar']); ?>" alt="<?php echo htmlspecialchars($member['name']); ?> anime avatar">
                        </div>
                        <div class="team-card-body">
                            <h4><?php echo htmlspecialchars($member['name']); ?></h4>
                            <p><?php echo htmlspecialchars($member['description']); ?></p>
                            <span class="team-role"><?php echo htmlspecialchars($member['role']); ?></span>
                            <div class="team-socials" aria-label="<?php echo htmlspecialchars($member['name']); ?> social links">
                                <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
