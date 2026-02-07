<style>
/* ============================================
   VIP PREMIUM FOOTER STYLING
   ============================================ */

.site-footer {
    background: linear-gradient(180deg, #0f172a 0%, #1e293b 50%, #0a0f1a 100%);
    color: #94a3b8;
    padding: 5rem 0 2rem;
    margin-top: 6rem;
    border-top: 1px solid rgba(59, 130, 246, 0.2);
    position: relative;
    overflow: hidden;
}

.site-footer::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, transparent, #3b82f6, #60a5fa, #818cf8, #a78bfa, transparent);
    opacity: 0.6;
}

.site-footer::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: 
        radial-gradient(circle at 20% 30%, rgba(59, 130, 246, 0.08) 0%, transparent 50%),
        radial-gradient(circle at 80% 70%, rgba(139, 92, 246, 0.06) 0%, transparent 50%);
    pointer-events: none;
    z-index: 0;
}

.footer-grid {
    position: relative;
    z-index: 1;
}

.footer-col {
    position: relative;
}

.footer-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 1.5rem;
    position: relative;
}

/* .footer-brand span {
    font-size: 1.75rem;
    font-weight: 900;
    background: linear-gradient(135deg, #ffffff 0%, #60a5fa 50%, #818cf8 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    letter-spacing: -0.5px;
    text-shadow: 0 2px 20px rgba(59, 130, 246, 0.3);
    transition: all 0.3s ease;
} */

.footer-col p {
    line-height: 1.8;
    margin-bottom: 1.5rem;
    color: #cbd5e1;
    font-size: 0.95rem;
}

.footer-col h4 {
    color: #ffffff;
    font-size: 1.15rem;
    font-weight: 700;
    margin-bottom: 1.5rem;
    letter-spacing: -0.02em;
    position: relative;
    padding-bottom: 0.75rem;
}

.footer-col h4::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 40px;
    height: 2px;
    background: linear-gradient(90deg, #3b82f6, #60a5fa, transparent);
    border-radius: 2px;
}

.social-links {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.social-link {
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: rgba(30, 41, 59, 0.8);
    border: 1px solid rgba(59, 130, 246, 0.2);
    color: #94a3b8;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}

.social-link::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.2), rgba(96, 165, 250, 0.15));
    opacity: 0;
    transition: opacity 0.3s ease;
}

.social-link:hover {
    transform: translateY(-3px) scale(1.05);
    border-color: rgba(59, 130, 246, 0.5);
    box-shadow: 
        0 8px 20px rgba(59, 130, 246, 0.3),
        0 0 20px rgba(59, 130, 246, 0.2);
    color: #ffffff;
}

.social-link:hover::before {
    opacity: 1;
}

.social-link.facebook:hover {
    background: linear-gradient(135deg, #1877f2, #0d6efd);
    border-color: #1877f2;
}

.social-link.linkedin:hover {
    background: linear-gradient(135deg, #0077b5, #005885);
    border-color: #0077b5;
}

.social-link.github:hover {
    background: linear-gradient(135deg, #333, #24292e);
    border-color: #333;
}

.social-link.whatsapp:hover {
    background: linear-gradient(135deg, #25d366, #128c7e);
    border-color: #25d366;
}

.social-link svg {
    position: relative;
    z-index: 1;
    transition: transform 0.3s ease;
}

.social-link:hover svg {
    transform: scale(1.1);
}

.footer-col ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-col ul li {
    margin-bottom: 1rem;
    transition: transform 0.2s ease;
}

.footer-col ul li:hover {
    transform: translateX(5px);
}

.footer-link {
    color: #94a3b8;
    text-decoration: none;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    display: inline-block;
    position: relative;
    padding-left: 0;
}

.footer-link::before {
    content: '→';
    position: absolute;
    left: -20px;
    opacity: 0;
    transition: all 0.3s ease;
    color: #3b82f6;
}

.footer-link:hover {
    color: #60a5fa;
    padding-left: 20px;
}

.footer-link:hover::before {
    opacity: 1;
    left: 0;
}

.footer-col ul li:not(:has(.footer-link)) {
    display: flex;
    gap: 12px;
    align-items: center;
    color: #cbd5e1;
    font-size: 0.95rem;
}

.footer-col ul li:not(:has(.footer-link)) span:first-child {
    font-size: 1.2rem;
    opacity: 0.8;
}

.footer-col ul li:not(:has(.footer-link)) a {
    color: #94a3b8;
    text-decoration: none;
    transition: all 0.3s ease;
}

.footer-col ul li:not(:has(.footer-link)) a:hover {
    color: #60a5fa;
    text-shadow: 0 0 10px rgba(96, 165, 250, 0.5);
}

.footer-bottom {
    border-top: 1px solid rgba(59, 130, 246, 0.15);
    padding-top: 2rem;
    text-align: center;
    font-size: 0.9rem;
    color: #64748b;
    position: relative;
    z-index: 1;
    margin-top: 2rem;
}

.footer-bottom p {
    margin: 0;
    color: #94a3b8;
    font-weight: 500;
}

.footer-bottom::before {
    content: '';
    position: absolute;
    top: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100px;
    height: 1px;
    background: linear-gradient(90deg, transparent, #3b82f6, transparent);
}

/* Responsive Design */
@media (max-width: 968px) {
    .site-footer {
        padding: 4rem 0 2rem;
    }
    
    .footer-grid {
        gap: 2.5rem;
    }
    
    .footer-brand span {
        font-size: 1.5rem;
    }
}

@media (max-width: 768px) {
    .site-footer {
        padding: 3rem 0 1.5rem;
        margin-top: 4rem;
    }
    
    .footer-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .footer-col h4 {
        font-size: 1.05rem;
    }
    
    .social-links {
        justify-content: center;
    }
}

/* Animation for footer elements */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.footer-col {
    animation: fadeInUp 0.6s ease-out forwards;
}

.footer-col:nth-child(1) { animation-delay: 0.1s; opacity: 0; }
.footer-col:nth-child(2) { animation-delay: 0.2s; opacity: 0; }
.footer-col:nth-child(3) { animation-delay: 0.3s; opacity: 0; }
</style>

<footer class="site-footer">
    <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 1.5rem;">
        <div class="footer-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 3rem; margin-bottom: 3rem;">
            
            <!-- Brand Column -->
            <div class="footer-col">
                <div class="footer-brand">
                    <span class="logo-container">
                        <img src="{{ asset('logo.png') }}" alt="Gari Ghar Logo" class="logo-img" style="height: 45px; width: auto; object-fit: contain;">
                    </span>
                    <span class="brand-text" style="font-size: 2.2rem; font-weight: 800; letter-spacing: 0.12em; color: #38bdf8;">Gari Ghar</span>
                </div>
                <p>
                    Pakistan's most trusted platform for buying and selling premium cars. Experience the VIP treatment you deserve with verified listings and secure transactions.
                </p>
                <div class="social-links">
                    <!-- Facebook -->
                    <a href="https://www.facebook.com/share/1BZdWo7Yip/" target="_blank" class="social-link facebook" data-tooltip="Facebook" aria-label="Facebook">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
                    </a>
                    <!-- LinkedIn -->
                    <a href="https://www.linkedin.com/in/ahmed-raza-020b3b2b0" target="_blank" class="social-link linkedin" data-tooltip="LinkedIn" aria-label="LinkedIn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.32 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.79M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
                    </a>
                    <!-- GitHub -->
                    <a href="https://github.com/razaahmed1" target="_blank" class="social-link github" data-tooltip="GitHub" aria-label="GitHub">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                    </a>
                    <!-- WhatsApp -->
                    <a href="https://wa.me/923337343939" target="_blank" class="social-link whatsapp" data-tooltip="WhatsApp" aria-label="WhatsApp">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="{{ route('home') }}" class="footer-link">Home</a></li>
                    <li><a href="{{ route('ads.index') }}" class="footer-link">Browse Cars</a></li>
                    <li><a href="{{ route('ads.create') }}" class="footer-link">Sell Your Car</a></li>
                    <li><a href="{{ route('about-us') }}" class="footer-link">About Us</a></li>
                    <li><a href="{{ route('feedback') }}" class="footer-link">Feedback</a></li>
                    @guest
                        <li><a href="{{ route('login') }}" class="footer-link">Login / Signup</a></li>
                    @endguest
                </ul>
            </div>

            <!-- Contact -->
            <div class="footer-col">
                <h4>Contact Us</h4>
                <ul>
                    <li>
                        <span>📍</span> 
                        <span>Edenabad Block D, Lahore</span>
                    </li>
                    <li>
                        <span>📞</span> 
                        <a href="tel:+923034012525">+92 303 4012525</a>
                    </li>
                    <li>
                        <span>📞</span> 
                        <a href="tel:+923040777025">+92 304 0777025</a>
                    </li>
                    <li>
                        <span>✉️</span> 
                        <a href="mailto:garigharteam@gmail.com">garigharteam@gmail.com</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} Gari Ghar. All rights reserved. </p>
        </div>
    </div>
</footer>
