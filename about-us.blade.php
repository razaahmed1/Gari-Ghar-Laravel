<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Gari Ghar</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .about-hero {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%);
            padding: 6rem 2rem 4rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .about-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(ellipse 80% 50% at 50% 0%, rgba(59, 130, 246, 0.15) 0%, transparent 70%),
                radial-gradient(ellipse 60% 50% at 50% 100%, rgba(139, 92, 246, 0.12) 0%, transparent 70%);
            pointer-events: none;
        }

        .about-hero-content {
            max-width: 900px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .about-hero h1 {
            font-size: 3.5rem;
            font-weight: 900;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 30%, #818cf8 60%, #a78bfa 100%);
            background-size: 300% 300%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradientShift 6s ease infinite;
        }

        .about-hero p {
            font-size: 1.25rem;
            color: #94a3b8;
            line-height: 1.8;
        }

        .about-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 4rem 2rem;
        }

        .about-section {
            margin-bottom: 4rem;
        }

        .about-section-title {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 2rem;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .about-section-title i {
            font-size: 2rem;
            background: linear-gradient(135deg, #3b82f6 0%, #818cf8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .about-section-content {
            font-size: 1.1rem;
            line-height: 1.9;
            color: #cbd5e1;
            margin-bottom: 2rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .feature-card {
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.8) 0%, rgba(30, 41, 59, 0.8) 100%);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 2px solid rgba(59, 130, 246, 0.3);
            border-radius: 20px;
            padding: 2.5rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #3b82f6, #60a5fa, #818cf8, #a78bfa);
            opacity: 0;
            transition: opacity 0.4s;
        }

        .feature-card:hover::before {
            opacity: 1;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            border-color: rgba(59, 130, 246, 0.6);
            box-shadow: 0 20px 50px rgba(59, 130, 246, 0.3);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #3b82f6 0%, #818cf8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .feature-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 1rem;
        }

        .feature-description {
            color: #94a3b8;
            line-height: 1.7;
        }

        .stats-section {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%);
            border-radius: 30px;
            padding: 4rem 2rem;
            margin: 4rem 0;
            border: 2px solid rgba(59, 130, 246, 0.2);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 3rem;
            text-align: center;
        }

        .stat-item {
            position: relative;
        }

        .stat-number {
            font-size: 3.5rem;
            font-weight: 900;
            background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 30%, #818cf8 60%, #a78bfa 100%);
            background-size: 300% 300%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradientShift 6s ease infinite;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1.1rem;
            color: #94a3b8;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        body.light-theme .about-hero h1,
        body.light-theme .about-section-title,
        body.light-theme .feature-title,
        body.light-theme .stat-number {
            background: linear-gradient(135deg, #2563eb 0%, #4f46e5 50%, #7c3aed 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        body.light-theme .about-hero p,
        body.light-theme .about-section-content,
        body.light-theme .feature-description {
            color: #475569;
        }

        body.light-theme .feature-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 250, 252, 0.95) 100%);
            border-color: rgba(59, 130, 246, 0.2);
        }

        body.light-theme .feature-card:hover {
            border-color: rgba(59, 130, 246, 0.4);
            box-shadow: 0 20px 50px rgba(59, 130, 246, 0.15);
        }

        body.light-theme .stats-section {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.05) 0%, rgba(139, 92, 246, 0.05) 100%);
            border-color: rgba(59, 130, 246, 0.15);
        }

        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        @media (max-width: 768px) {
            .about-hero h1 {
                font-size: 2.5rem;
            }
            .about-section-title {
                font-size: 2rem;
            }
            .features-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body class="page-fadein">
    @include('components.navbar')

    <!-- Hero Section -->
    <section class="about-hero">
        <div class="about-hero-content">
            <h1>About Gari Ghar</h1>
            <p>Pakistan's Premier Car Marketplace - Where Trust Meets Excellence</p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="about-content">
        <!-- Our Story -->
        <section class="about-section">
            <h2 class="about-section-title">
                <i class="fas fa-book-open"></i>
                Our Story
            </h2>
            <div class="about-section-content">
                <p>
                    Gari Ghar was founded with a vision to revolutionize the car buying and selling experience in Pakistan. 
                    We recognized the challenges that car buyers and sellers face in the traditional marketplace - lack of transparency, 
                    trust issues, and time-consuming processes. Our mission is to create a seamless, secure, and premium platform 
                    that connects car enthusiasts across Pakistan.
                </p>
                <p>
                    Since our inception, we have been committed to providing VIP treatment to every user. We believe that buying 
                    or selling a car should be an exciting and stress-free experience. With our advanced search capabilities, 
                    verified listings, and dedicated support team, we ensure that every transaction is smooth and trustworthy.
                </p>
            </div>
        </section>

        <!-- Our Mission -->
        <section class="about-section">
            <h2 class="about-section-title">
                <i class="fas fa-bullseye"></i>
                Our Mission
            </h2>
            <div class="about-section-content">
                <p>
                    To become Pakistan's most trusted and preferred car marketplace by offering exceptional service, 
                    verified listings, and a premium user experience. We strive to make car trading accessible, 
                    transparent, and enjoyable for everyone.
                </p>
            </div>
        </section>

        <!-- Our Values -->
        <section class="about-section">
            <h2 class="about-section-title">
                <i class="fas fa-heart"></i>
                Our Values
            </h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="feature-title">Trust & Security</h3>
                    <p class="feature-description">
                        Every listing is verified to ensure authenticity. We prioritize your safety and security 
                        in every transaction, providing a secure platform for all users.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3 class="feature-title">Excellence</h3>
                    <p class="feature-description">
                        We maintain the highest standards in everything we do. From user interface design to 
                        customer support, excellence is our commitment.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="feature-title">Customer First</h3>
                    <p class="feature-description">
                        Your satisfaction is our priority. We listen to feedback, continuously improve our platform, 
                        and provide dedicated support to ensure the best experience.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h3 class="feature-title">Innovation</h3>
                    <p class="feature-description">
                        We leverage cutting-edge technology to provide advanced search features, real-time updates, 
                        and a seamless user experience that sets us apart.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3 class="feature-title">Transparency</h3>
                    <p class="feature-description">
                        Honest communication and transparent processes are at the core of our operations. 
                        We believe in building long-term relationships based on trust.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <h3 class="feature-title">Growth</h3>
                    <p class="feature-description">
                        We are constantly evolving and expanding our services to better serve the Pakistani 
                        car market and create more opportunities for our community.
                    </p>
                </div>
            </div>
        </section>

        <!-- Why Choose Us -->
        <section class="about-section">
            <h2 class="about-section-title">
                <i class="fas fa-trophy"></i>
                Why Choose Gari Ghar?
            </h2>
            <div class="about-section-content">
                <p>
                    <strong>Verified Listings:</strong> Every car listing goes through our verification process to ensure 
                    authenticity and accuracy. You can browse with confidence knowing that what you see is what you get.
                </p>
                <p>
                    <strong>Advanced Search:</strong> Our powerful search engine allows you to find exactly what you're 
                    looking for. Filter by brand, model, year, price range, location, and more with ease.
                </p>
                <p>
                    <strong>User-Friendly Platform:</strong> Our intuitive interface makes it easy for anyone to buy or 
                    sell cars. Whether you're tech-savvy or not, you'll find our platform simple and enjoyable to use.
                </p>
                <p>
                    <strong>Dedicated Support:</strong> Our customer support team is always ready to assist you. 
                    From listing your car to completing a purchase, we're here to help every step of the way.
                </p>
                <p>
                    <strong>Secure Transactions:</strong> We prioritize your security and privacy. Your personal information 
                    is protected, and we facilitate safe communication between buyers and sellers.
                </p>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="stats-section">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number">1,500+</div>
                    <div class="stat-label">Active Listings</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">750+</div>
                    <div class="stat-label">Active Users</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">100%</div>
                    <div class="stat-label">Verified Sellers</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Support Available</div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section class="about-section">
            <h2 class="about-section-title">
                <i class="fas fa-envelope"></i>
                Get In Touch
            </h2>
            <div class="about-section-content">
                <p>
                    Have questions or feedback? We'd love to hear from you! Reach out to us through any of the following channels:
                </p>
                <p style="margin-top: 1.5rem;">
                    <strong>📍 Location:</strong> Edenabad Block D, Lahore<br>
                    <strong>📞 Phone:</strong> +92 303 4012525 | +92 304 0777025<br>
                    <strong>✉️ Email:</strong> <a href="mailto:garigharteam@gmail.com" style="color: #60a5fa; text-decoration: none;">garigharteam@gmail.com</a>
                </p>
            </div>
        </section>
    </div>

    @include('components.footer')
    <script src="{{ asset('app.js') }}"></script>
</body>
</html>

