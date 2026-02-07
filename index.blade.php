@extends('layouts.app')

@push('styles')
<style>

/* ============================================
   VIP CAR CARDS - STYLES LOADED FROM car-card.css
   ============================================ */
/* See public/car-card.css for card styles */


/* Combined Stats Row - All in One Row */
.hero-stats-combined {
    display: flex;
    gap: 1rem;
    margin-top: 2.5rem;
    padding-top: 0;
    border-top: none;
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 1200px;
    flex-wrap: nowrap;
    justify-content: flex-start;
    align-items: stretch;
}

.hero-stat {
    display: flex;
    flex-direction: column;
    position: relative;
    padding: 1.35rem 1.6rem;
    border-radius: 12px;
    background: transparent !important;
    backdrop-filter: none;
    -webkit-backdrop-filter: none;
    border: none !important;
    box-shadow: none !important;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 
        0 4px 20px rgba(59, 130, 246, 0.2),
        0 0 0 1px rgba(59, 130, 246, 0.15) inset;
    flex: 0 0 auto;
    min-width: 160px;
    max-width: 200px;
    min-height: 150px;
    align-items: flex-start;
    text-align: left;
    row-gap: 0.4rem;
}

.hero-stat.user-counter-stat {
    flex-direction: column;
    align-items: flex-start;
    padding: 1.35rem 1.6rem;
    min-width: 160px;
    max-width: 200px;
    min-height: 150px;
}

.hero-stats-combined .hero-stat-number {
    font-size: 2rem;
    font-weight: 900;
    background: linear-gradient(135deg, #818cf8 0%, #6366f1 30%, #8b5cf6 60%, #a78bfa 100%);
    background-size: 200% 200%;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: gradientShift 4s ease infinite;
    filter: drop-shadow(0 0 20px rgba(139, 92, 246, 0.8)) drop-shadow(0 0 40px rgba(99, 102, 241, 0.5));
    letter-spacing: -0.02em;
    line-height: 1.1;
    margin-bottom: 0.5rem;
    text-align: left;
    font-variant-numeric: tabular-nums;
}

.hero-stat-label {
    color: #ffffff;
    font-size: 0.8125rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    text-shadow: 0 1px 3px rgba(0, 0, 0, 0.5);
    margin-top: 0;
    line-height: 1.4;
    text-align: left;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
}

/* Compact User Counter Styles */
.user-counter-icon-compact {
    width: 42px;
    height: 42px;
    background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 50%, #818cf8 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 
        0 6px 20px rgba(59, 130, 246, 0.5),
        0 0 0 2px rgba(255, 255, 255, 0.2) inset,
        0 0 30px rgba(59, 130, 246, 0.4);
    flex-shrink: 0;
}

.user-counter-icon-compact svg {
    width: 24px;
    height: 24px;
    color: white;
    filter: drop-shadow(0 0 6px rgba(255, 255, 255, 0.5));
}

.user-counter-content-compact {
    display: flex;
    flex-direction: column;
    gap: 0;
    flex: 1;
    align-items: flex-start;
    width: 100%;
}

.user-counter-number-wrapper-compact {
    display: flex;
    align-items: baseline;
    gap: 0.2rem;
    line-height: 1;
}

.user-counter-prefix-compact,
.user-counter-suffix-compact {
    font-size: 2rem;
    font-weight: 900;
    background: linear-gradient(135deg, #818cf8 0%, #6366f1 30%, #8b5cf6 60%, #a78bfa 100%);
    background-size: 200% 200%;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: gradientShift 4s ease infinite;
    filter: drop-shadow(0 0 20px rgba(139, 92, 246, 0.8)) drop-shadow(0 0 40px rgba(99, 102, 241, 0.5));
    letter-spacing: -0.02em;
}

.user-counter-number-compact {
    font-size: 2rem;
    font-weight: 900;
    background: linear-gradient(135deg, #818cf8 0%, #6366f1 30%, #8b5cf6 60%, #a78bfa 100%);
    background-size: 200% 200%;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: gradientShift 4s ease infinite;
    filter: drop-shadow(0 0 20px rgba(139, 92, 246, 0.8)) drop-shadow(0 0 40px rgba(99, 102, 241, 0.5));
    letter-spacing: -0.02em;
    position: relative;
    font-variant-numeric: tabular-nums;
    line-height: 1.1;
}

.user-counter-label-compact {
    font-size: 0.8125rem;
    font-weight: 600;
    color: #ffffff;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    text-shadow: 0 1px 3px rgba(0, 0, 0, 0.5);
    position: relative;
    line-height: 1.4;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    margin-top: 0.5rem;
}

.hero-stat::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: radial-gradient(circle at 50% 0%, rgba(59, 130, 246, 0.1) 0%, transparent 70%);
    border-radius: 18px;
    opacity: 0;
    transition: opacity 0.4s;
    pointer-events: none;
}

.hero-stat:hover::before {
    opacity: 1;
}

.hero-stat:hover {
    transform: translateY(-6px) scale(1.02);
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
}

/* Premium VIP User Counter - Heavy Aesthetic (Old - keeping for reference) */
.hero-user-counter {
    margin-top: 2.5rem;
    padding-top: 2rem;
    position: relative;
    z-index: 1;
    width: 100%;
}

.user-counter-container {
    display: flex;
    align-items: center;
    gap: 2.5rem;
    background: linear-gradient(135deg, rgba(15, 23, 42, 0.85) 0%, rgba(30, 41, 59, 0.85) 100%);
    backdrop-filter: blur(40px) saturate(200%);
    -webkit-backdrop-filter: blur(40px) saturate(200%);
    border: 3px solid rgba(59, 130, 246, 0.5);
    border-radius: 28px;
    padding: 2.5rem 3.5rem;
    box-shadow: 
        0 25px 80px rgba(59, 130, 246, 0.5),
        0 0 0 2px rgba(255, 255, 255, 0.08) inset,
        0 0 120px rgba(59, 130, 246, 0.4),
        inset 0 2px 4px rgba(255, 255, 255, 0.1),
        0 0 0 1px rgba(139, 92, 246, 0.3);
    position: relative;
    overflow: visible;
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    max-width: 600px;
}

.user-counter-container::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(45deg, transparent, rgba(59, 130, 246, 0.15), transparent);
    animation: counterShine 6s linear infinite;
}

.user-counter-container::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: radial-gradient(circle at 50% 50%, rgba(59, 130, 246, 0.1) 0%, transparent 70%);
    animation: counterPulse 4s ease-in-out infinite;
    pointer-events: none;
}

.user-counter-container:hover {
    transform: translateY(-8px) scale(1.02);
    border-color: rgba(59, 130, 246, 0.6);
    box-shadow: 
        0 30px 80px rgba(59, 130, 246, 0.6),
        0 0 0 1px rgba(255, 255, 255, 0.15) inset,
        0 0 120px rgba(59, 130, 246, 0.5),
        inset 0 1px 0 rgba(255, 255, 255, 0.3);
}

@keyframes counterShine {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

@keyframes counterPulse {
    0%, 100% { opacity: 0.5; transform: scale(1); }
    50% { opacity: 0.8; transform: scale(1.1); }
}

.user-counter-icon-wrapper {
    position: relative;
    width: 90px;
    height: 90px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.user-counter-icon {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 40%, #818cf8 80%, #a78bfa 100%);
    border-radius: 22px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 
        0 15px 40px rgba(59, 130, 246, 0.6),
        0 0 0 3px rgba(255, 255, 255, 0.25) inset,
        0 0 60px rgba(59, 130, 246, 0.5),
        0 0 0 1px rgba(139, 92, 246, 0.4);
    position: relative;
    z-index: 2;
    animation: iconFloat 3s ease-in-out infinite;
    border: 2px solid rgba(255, 255, 255, 0.2);
}

.user-counter-icon svg {
    width: 45px;
    height: 45px;
    color: white;
    filter: drop-shadow(0 0 10px rgba(255, 255, 255, 0.5));
    animation: iconPulse 2s ease-in-out infinite;
}

.user-counter-glow {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 120px;
    height: 120px;
    background: radial-gradient(circle, rgba(59, 130, 246, 0.6) 0%, transparent 70%);
    border-radius: 50%;
    filter: blur(20px);
    animation: glowPulse 3s ease-in-out infinite;
    z-index: 1;
}

@keyframes iconFloat {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    50% { transform: translateY(-10px) rotate(5deg); }
}

@keyframes iconPulse {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.1); opacity: 0.9; }
}

@keyframes glowPulse {
    0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 0.6; }
    50% { transform: translate(-50%, -50%) scale(1.2); opacity: 0.9; }
}

.user-counter-content {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    position: relative;
    z-index: 2;
}

.user-counter-number-wrapper {
    display: flex;
    align-items: baseline;
    gap: 0.3rem;
    line-height: 1;
}

.user-counter-prefix,
.user-counter-suffix {
    font-size: 2.5rem;
    font-weight: 900;
    background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 30%, #818cf8 60%, #a78bfa 100%);
    background-size: 300% 300%;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: gradientShift 5s ease infinite;
    filter: drop-shadow(0 0 20px rgba(59, 130, 246, 0.6));
    letter-spacing: -0.05em;
}

.user-counter-number {
    font-size: 5.5rem;
    font-weight: 900;
    background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 25%, #818cf8 50%, #a78bfa 75%, #c084fc 100%);
    background-size: 400% 400%;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: gradientShift 6s ease infinite, numberGlow 3s ease-in-out infinite;
    filter: drop-shadow(0 0 40px rgba(59, 130, 246, 0.9)) drop-shadow(0 0 20px rgba(139, 92, 246, 0.6));
    letter-spacing: -0.05em;
    position: relative;
    font-variant-numeric: tabular-nums;
    line-height: 1;
}

.user-counter-number::after {
    content: attr(data-target);
    position: absolute;
    top: 0;
    left: 0;
    background: linear-gradient(135deg, #3b82f6, #818cf8, #a78bfa);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    filter: blur(25px);
    opacity: 0.6;
    z-index: -1;
    animation: glowPulse 4s ease-in-out infinite;
}

@keyframes numberGlow {
    0%, 100% { filter: drop-shadow(0 0 30px rgba(59, 130, 246, 0.8)); }
    50% { filter: drop-shadow(0 0 50px rgba(59, 130, 246, 1)); }
}

.user-counter-label {
    font-size: 1.2rem;
    font-weight: 800;
    color: #e2e8f0;
    text-transform: uppercase;
    letter-spacing: 0.2em;
    margin-top: 0.5rem;
    text-shadow: 
        0 2px 15px rgba(0, 0, 0, 0.5),
        0 0 20px rgba(59, 130, 246, 0.3);
    position: relative;
    font-family: 'Inter', sans-serif;
}

.user-counter-label::after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 0;
    width: 60px;
    height: 3px;
    background: linear-gradient(90deg, #3b82f6, #818cf8, transparent);
    border-radius: 2px;
    animation: labelLine 3s ease-in-out infinite;
}

@keyframes labelLine {
    0%, 100% { width: 60px; opacity: 1; }
    50% { width: 100px; opacity: 0.7; }
}

.user-counter-particles {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    pointer-events: none;
    z-index: 1;
}

.user-counter-particles .particle {
    position: absolute;
    width: 8px;
    height: 8px;
    background: linear-gradient(135deg, #3b82f6, #818cf8, #a78bfa);
    border-radius: 50%;
    box-shadow: 
        0 0 15px rgba(59, 130, 246, 1),
        0 0 30px rgba(139, 92, 246, 0.6);
    animation: particleFloat 8s ease-in-out infinite;
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.user-counter-particles .particle:nth-child(1) {
    top: 20%;
    left: 10%;
    animation-delay: 0s;
}

.user-counter-particles .particle:nth-child(2) {
    top: 60%;
    left: 15%;
    animation-delay: 1.5s;
}

.user-counter-particles .particle:nth-child(3) {
    top: 30%;
    right: 20%;
    animation-delay: 3s;
}

.user-counter-particles .particle:nth-child(4) {
    bottom: 25%;
    right: 15%;
    animation-delay: 4.5s;
}

.user-counter-particles .particle:nth-child(5) {
    top: 50%;
    left: 50%;
    animation-delay: 6s;
}

@keyframes particleFloat {
    0%, 100% {
        transform: translate(0, 0) scale(1);
        opacity: 0.6;
    }
    25% {
        transform: translate(20px, -30px) scale(1.2);
        opacity: 1;
    }
    50% {
        transform: translate(-15px, -50px) scale(0.8);
        opacity: 0.8;
    }
    75% {
        transform: translate(30px, -20px) scale(1.1);
        opacity: 1;
    }
}

/* Responsive Design */
@media (max-width: 768px) {
    .user-counter-container {
        flex-direction: column;
        gap: 1.5rem;
        padding: 2rem 2rem;
    }
    
    .user-counter-number {
        font-size: 3.5rem;
    }
    
    .user-counter-prefix,
    .user-counter-suffix {
        font-size: 2rem;
    }
    
    .user-counter-icon-wrapper {
        width: 70px;
        height: 70px;
    }
}

/* Search Area Container - FIXED IN POSITION, NO MOVEMENT */
.search-area-container {
    position: relative !important;
    width: 100% !important;
    margin: 6rem auto 0 auto !important;
    padding: 2rem 1.5rem 4rem 1.5rem !important;
    z-index: 1 !important;
    background: transparent !important;
    overflow: visible !important;
}

.search-area-wrapper {
    max-width: 1200px !important;
    margin: 0 auto !important;
    position: relative !important;
    width: 100% !important;
}

.search-section-header {
    text-align: center !important;
    margin-bottom: 2rem !important;
}

.search-title {
    font-size: 2.5rem !important;
    font-weight: 900 !important;
    color: #ffffff !important;
    margin-bottom: 0.5rem !important;
    letter-spacing: -0.02em !important;
    background: linear-gradient(135deg, #ffffff 0%, rgba(255, 255, 255, 0.8) 100%) !important;
    -webkit-background-clip: text !important;
    -webkit-text-fill-color: transparent !important;
    background-clip: text !important;
}

.search-subtitle {
    color: rgba(203, 213, 225, 0.8) !important;
    font-size: 1.1rem !important;
    font-weight: 500 !important;
}

/* Search area - NO STICKY, NO FIXED - Normal document flow */
#search {
    scroll-margin-top: 100px;
    position: relative !important;
}

/* Search Section - Inside New Container - FIXED POSITION */
.search-section {
    background: transparent !important;
    border-radius: 0 !important;
    padding: 0 !important;
    margin: 0 !important;
    position: relative !important;
    z-index: 1 !important;
    box-shadow: none !important;
    border: none !important;
    overflow: visible !important;
    max-width: 100% !important;
    margin-left: auto !important;
    margin-right: auto !important;
    pointer-events: auto !important;
}

.search-section::before,
.search-section::after {
    display: none;
}

.search-section-header {
    text-align: center;
    margin-bottom: 1.25rem;
    position: relative;
    padding-bottom: 0;
}

.search-title {
    display: block;
    color: #ffffff;
    font-size: 1.875rem;
    font-weight: 800;
    margin: 0 0 0.5rem 0;
    letter-spacing: -0.02em;
    text-shadow: 0 2px 20px rgba(59, 130, 246, 0.2);
}

.search-subtitle {
    color: #cbd5e1;
    font-size: 0.95rem;
    font-weight: 400;
    margin: 0;
    text-align: center;
    letter-spacing: 0.01em;
    line-height: 1.5;
    opacity: 0.85;
}

.search-section-header::after {
    content: '';
    position: absolute;
    bottom: -1rem;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 2px;
    background: linear-gradient(90deg, transparent, #3b82f6, #60a5fa, #3b82f6, transparent);
    border-radius: 2px;
}

/* Premium Search Container - Styles handled in main CSS */

.search-form {
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    padding: 0;
    margin: 0;
}

.search-grid {
    display: flex;
    flex-direction: row;
    flex-wrap: nowrap;
    gap: 0.75rem;
    margin-bottom: 0;
    position: relative;
    overflow: visible !important;
    max-width: 100%;
    align-items: stretch;
}

/* Premium Search Button Wrapper */
.search-button-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-top: 1.25rem;
    padding-top: 0;
    border-top: none;
}

.search-submit-btn {
    width: auto;
    min-width: 180px;
    padding: 0.875rem 2rem;
    background: linear-gradient(90deg, #3b82f6 0%, #6366f1 100%);
    color: #ffffff;
    border: none;
    border-radius: 12px;
    font-size: 1rem;
    font-weight: 700;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.625rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 
        0 4px 16px rgba(59, 130, 246, 0.2),
        0 0 20px rgba(59, 130, 246, 0.15),
        0 2px 8px rgba(59, 130, 246, 0.12),
        inset 0 1px 0 rgba(255, 255, 255, 0.2);
    letter-spacing: 0.08em;
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.15);
}

.search-submit-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
    transition: left 0.7s cubic-bezier(0.4, 0, 0.2, 1);
}

.search-submit-btn:hover::before {
    left: 100%;
}

.search-submit-btn::after {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 12px;
    padding: 2px;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.3), rgba(255, 255, 255, 0.1));
    -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.search-submit-btn:hover::after {
    opacity: 1;
}

.search-submit-btn:hover {
    background: linear-gradient(90deg, #2563eb 0%, #4f46e5 100%);
    box-shadow: 
        0 6px 24px rgba(59, 130, 246, 0.3),
        0 0 30px rgba(59, 130, 246, 0.2),
        0 3px 12px rgba(59, 130, 246, 0.18),
        inset 0 1px 0 rgba(255, 255, 255, 0.25);
    transform: translateY(-2px) scale(1.02);
}

.search-submit-btn:active {
    transform: translateY(-1px) scale(1);
    box-shadow: 
        0 6px 16px rgba(59, 130, 246, 0.4),
        inset 0 2px 4px rgba(0, 0, 0, 0.2);
}

.search-submit-btn svg {
    width: 20px;
    height: 20px;
    stroke-width: 2.5;
    filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.2));
    position: relative;
    z-index: 1;
}


@media (max-width: 1024px) {
    .search-section-wrapper {
        max-width: 95%;
    }
    
    .search-grid {
        flex-wrap: wrap;
        gap: 0.75rem;
    }
    
    .search-group {
        flex: 1 1 calc(50% - 0.375rem) !important;
        min-width: 140px !important;
        max-width: none !important;
    }
}

@media (max-width: 768px) {
    .search-section-wrapper {
        max-width: 100%;
        padding: 0.75rem 1rem;
        top: auto;
        margin: 1rem auto 1.5rem;
        border-radius: 16px;
    }
    
    .search-section {
        padding: 0.5rem 0;
        margin-top: 0;
    }
    
    .search-section-header {
        margin-bottom: 1rem;
        padding-bottom: 0;
    }

    .search-title {
        font-size: 1.625rem;
    }

    .search-subtitle {
        font-size: 0.9rem;
    }

.search-container {
        padding: 0;
}

.search-grid {
        flex-direction: column;
        flex-wrap: wrap;
        gap: 0.75rem;
}

.search-group {
        flex: 1 1 100% !important;
        min-width: 100% !important;
        max-width: 100% !important;
    }
    
    .search-group {
        min-height: 48px;
    }
    
    .search-button-wrapper {
        margin-top: 1.25rem;
        padding-top: 0;
    }
    
    .search-submit-btn {
        padding: 0.875rem 2rem;
        font-size: 0.95rem;
        min-width: 160px;
    }
}

/* VIP Premium Search Group Styling */
.search-group {
    background: rgba(30, 41, 59, 0.75);
    padding: 0.5rem 0.75rem;
    border-radius: 10px;
    border: 1px solid rgba(59, 130, 246, 0.35);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    width: 100%;
    box-shadow: 
        0 2px 10px rgba(0, 0, 0, 0.25),
        0 1px 3px rgba(0, 0, 0, 0.15),
        inset 0 1px 0 rgba(255, 255, 255, 0.05);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: visible;
    min-height: 44px;
    max-height: 44px;
    cursor: pointer;
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    z-index: 1;
}

.search-group::before {
    content: '';
    position: absolute;
    inset: -2px;
    border-radius: 10px;
    padding: 2px;
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.6), rgba(96, 165, 250, 0.5), rgba(59, 130, 246, 0.6));
    -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
    opacity: 0;
    transition: opacity 0.3s ease;
    z-index: -1;
}

.search-group:hover:not(:focus-within):not(.active) {
    background: rgba(59, 70, 85, 0.85);
    border-color: rgba(96, 165, 250, 0.6);
    box-shadow: 
        0 4px 14px rgba(59, 130, 246, 0.2),
        0 0 18px rgba(59, 130, 246, 0.12),
        0 2px 8px rgba(0, 0, 0, 0.25),
        inset 0 1px 0 rgba(255, 255, 255, 0.08);
    transform: translateY(-1px);
}

.search-group:focus-within,
.search-group.active {
    background: rgba(30, 41, 59, 0.95);
    border-color: rgba(96, 165, 250, 0.9);
    box-shadow: 
        0 0 0 3px rgba(59, 130, 246, 0.35),
        0 0 25px rgba(59, 130, 246, 0.3),
        0 6px 20px rgba(59, 130, 246, 0.25),
        0 3px 10px rgba(0, 0, 0, 0.35),
        inset 0 1px 0 rgba(255, 255, 255, 0.1);
    transform: translateY(-2px);
    z-index: 10;
}

.search-group:focus-within::before,
.search-group.active::before {
    opacity: 1;
}

.search-group.text-input-group {
    background: rgba(30, 41, 59, 0.75) !important;
    border: 1px solid rgba(59, 130, 246, 0.35) !important;
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
}

.search-group.text-input-group:focus-within {
    background: rgba(30, 41, 59, 0.95) !important;
    border-color: rgba(96, 165, 250, 0.9) !important;
    box-shadow: 
        0 0 0 3px rgba(59, 130, 246, 0.35) !important,
        0 0 25px rgba(59, 130, 246, 0.3) !important,
        0 6px 20px rgba(59, 130, 246, 0.25) !important,
        0 3px 10px rgba(0, 0, 0, 0.35) !important,
        inset 0 1px 0 rgba(255, 255, 255, 0.1) !important;
    transform: translateY(-2px);
}


.search-group.text-input-group input[type="text"] {
    width: 100%;
    background: transparent !important;
    border: none !important;
    color: #ffffff !important;
    font-size: 0.8125rem;
    font-weight: 500;
    padding: 0;
    outline: none !important;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    transition: all 0.15s ease;
    pointer-events: auto !important;
    z-index: 1;
    position: relative;
    line-height: 1.4;
    text-align: center !important;
    letter-spacing: 0.01em;
}

.search-group.text-input-group:focus-within input[type="text"],
.search-group.text-input-group.active input[type="text"] {
    color: #ffffff !important;
    font-weight: 500;
}

.search-group.text-input-group input[type="text"]:not(:placeholder-shown) {
    color: #ffffff !important;
    font-weight: 500;
}

.search-group.text-input-group:focus-within input[type="text"]:not(:placeholder-shown),
.search-group.text-input-group.active input[type="text"]:not(:placeholder-shown) {
    color: #ffffff !important;
    font-weight: 500;
}

.search-group.text-input-group input[type="text"]::placeholder {
    color: #cbd5e1;
    font-weight: 400;
    opacity: 0.85;
    font-size: 0.8125rem;
    text-align: center;
}

.search-group.text-input-group:focus-within input[type="text"]::placeholder,
.search-group.text-input-group.active input[type="text"]::placeholder {
    color: #cbd5e1;
    opacity: 0.8;
}



/* Removing Ugly Red Borders from Browser Validation */
input:invalid, select:invalid {
    box-shadow: none;
    outline: none;
    border: none;
}

.search-label {
    display: none;
}

.search-icon {
    display: none;
}

.search-input, .search-select {
    width: 100%;
    border: none;
    background: transparent;
    font-size: 0.875rem;
    font-weight: 500;
    color: #ffffff;
    padding: 0;
    outline: none;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    pointer-events: auto !important;
    z-index: 10 !important;
    position: relative !important;
    opacity: 1 !important;
    background-color: transparent !important;
    cursor: text !important;
    transition: all 0.15s ease;
    line-height: 1.5;
    text-align: center;
}

.search-group.text-input-group .search-input {
    text-align: center !important;
}

#car-model-input,
#car-year-input {
    text-align: center !important;
}

.search-group:focus-within .search-input,
.search-group:focus-within .search-select,
.search-group.active .search-input,
.search-group.active .search-select {
    color: #ffffff;
    font-weight: 500;
}

.search-input:not(:placeholder-shown),
.search-select:not([value=""]) {
    color: #ffffff;
    font-weight: 500;
}

.search-group:focus-within .search-input:not(:placeholder-shown),
.search-group.active .search-input:not(:placeholder-shown),
.search-group.active .search-select:not([value=""]) {
    color: #ffffff;
    font-weight: 500;
}

/* Override any kill switch CSS from external stylesheets */
.search-group.text-input-group .search-input,
.search-group.text-input-group input[type="text"],
#car-model-input,
#car-year-input {
    pointer-events: auto !important;
    opacity: 1 !important;
    background-color: transparent !important;
    cursor: text !important;
    z-index: 10 !important;
    position: relative !important;
    text-align: center !important;
}

.search-group.text-input-group #car-model-input {
    text-align: center !important;
    padding-left: 36px !important;
    padding-right: 36px !important;
}

.search-group.text-input-group #car-model-input:not(:placeholder-shown) {
    text-align: center !important;
}

.search-input::placeholder {
    color: #cbd5e1;
    font-weight: 400;
    opacity: 0.85;
    font-size: 0.875rem;
}

.search-group:focus-within .search-input::placeholder {
    color: #94a3b8;
}

.search-select {
    color: #ffffff;
    cursor: pointer;
}

.search-group:focus-within .search-select {
    color: #ffffff;
}

.search-select option {
    background: rgba(30, 41, 59, 0.98);
    color: #ffffff;
    padding: 0.5rem;
}

/* VIP Dropdown Styling */
.vip-dropdown-wrapper {
    position: relative;
    padding: 0;
    z-index: 1000;
    width: 100%;
    overflow: visible !important;
}

.vip-dropdown {
    position: relative;
    width: 100%;
    z-index: 1000;
    display: block;
}

.vip-dropdown-trigger {
    background: transparent;
    border: none;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    padding: 0;
    color: #e2e8f0;
    font-size: 0.8125rem;
    font-weight: 500;
    transition: all 0.3s ease;
    position: relative;
    z-index: 1;
    pointer-events: auto !important;
    gap: 0.5rem;
}

.search-group:focus-within .vip-dropdown-trigger,
.search-group.active .vip-dropdown-trigger {
    color: #f1f5f9;
}

.vip-dropdown-text {
    flex: 1;
    text-align: center;
    color: #ffffff;
    font-size: 0.8125rem;
    font-weight: 500;
    transition: all 0.15s ease;
    line-height: 1.4;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    letter-spacing: 0.01em;
}

.search-group:focus-within .vip-dropdown-text,
.search-group.active .vip-dropdown-text {
    color: #ffffff;
    font-weight: 500;
}

.vip-dropdown-text:empty::before {
    color: #cbd5e1;
    opacity: 0.85;
}

.vip-dropdown-text:empty::before {
    content: attr(data-placeholder);
    color: #cbd5e1;
    opacity: 0.85;
    font-size: 0.875rem;
}

.vip-dropdown-arrow {
    color: #ffffff;
    font-size: 0.6rem;
    transition: all 0.15s ease;
    flex-shrink: 0;
    opacity: 0.8;
}

.search-group:focus-within .vip-dropdown-arrow,
.search-group.active .vip-dropdown-arrow {
    color: #ffffff;
}

.vip-dropdown.active .vip-dropdown-arrow {
    transform: rotate(180deg);
    color: #ffffff;
}

.select-arrow {
    color: #ffffff;
    font-size: 0.7rem;
    transition: all 0.15s ease;
}

.search-group:focus-within .select-arrow,
.search-group.active .select-arrow {
    color: #ffffff;
}

.vip-dropdown-options {
    position: absolute;
    top: calc(100% + 5px);
    left: 50%;
    transform: translateX(-50%);
    width: max-content;
    min-width: 200px;
    max-width: 280px;
    background: rgba(30, 41, 59, 0.98);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1.5px solid rgba(59, 130, 246, 0.4);
    border-radius: 12px;
    box-shadow: 
        0 10px 40px rgba(0, 0, 0, 0.5),
        0 0 0 1px rgba(59, 130, 246, 0.2),
        0 0 30px rgba(59, 130, 246, 0.3);
    z-index: 999999;
    overflow: visible;
    display: none;
    visibility: hidden;
    opacity: 0;
    pointer-events: none;
}

.vip-dropdown.active .vip-dropdown-options {
    display: block;
    visibility: visible;
    opacity: 1;
    pointer-events: auto;
}

@media (max-width: 768px) {
    .vip-dropdown-options {
        position: fixed;
        left: 50%;
        transform: translate(-50%, -50%);
        width: calc(100vw - 3rem);
        max-width: 400px;
        top: 50%;
        max-height: 70vh;
    }
}


@keyframes vipDropdownFadeIn {
    from {
        opacity: 0;
        transform: translateY(-5px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.vip-dropdown-search {
    padding: 10px;
    background: rgba(15, 23, 42, 0.8);
    border-bottom: 1px solid rgba(59, 130, 246, 0.2);
}

.vip-search-input {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid rgba(59, 130, 246, 0.3);
    border-radius: 8px;
    font-size: 0.9rem;
    color: #e2e8f0;
    background: rgba(30, 41, 59, 0.8);
    outline: none;
    transition: all 0.2s ease;
}

.vip-search-input:focus {
    border-color: rgba(59, 130, 246, 0.6);
    background: rgba(30, 41, 59, 0.95);
    box-shadow: 
        0 0 0 2px rgba(59, 130, 246, 0.2),
        0 0 15px rgba(59, 130, 246, 0.2);
}

.vip-search-input::placeholder {
    color: #94a3b8;
}

.vip-dropdown-list {
    max-height: 280px;
    overflow-y: auto;
    overflow-x: hidden;
    padding: 6px 0;
    width: 100%;
    display: block !important;
    visibility: visible !important;
}

.vip-option {
    padding: 12px 16px;
    cursor: pointer;
    font-size: 0.9rem;
    font-weight: 500;
    color: #cbd5e1;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    width: 100%;
    min-height: 40px;
    box-sizing: border-box;
}

.vip-option:hover {
    background: rgba(59, 130, 246, 0.2);
    color: #f1f5f9;
}

.vip-option.selected {
    background: rgba(59, 130, 246, 0.3);
    color: #ffffff;
    font-weight: 600;
}

/* Custom Scrollbar */
.vip-dropdown-list::-webkit-scrollbar {
    width: 6px;
}

.vip-dropdown-list::-webkit-scrollbar-track {
    background: #f1f5f9;
}

.vip-dropdown-list::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}

.vip-dropdown-list::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

/* Price Range Inputs */
.price-inputs {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.price-field {
    flex: 1;
    text-align: left;
    background: transparent;
    border: none;
    border-radius: 0;
    padding: 0;
    font-size: 0.95rem;
    color: #e2e8f0;
}

.price-field::placeholder {
    color: #64748b;
}

.price-field:focus {
    background: transparent;
}

.price-separator {
    color: #64748b;
    font-weight: 400;
    font-size: 0.9rem;
}

/* VIP Custom Price Inputs */
.vip-custom-price {
    padding: 12px 16px;
    border-top: 1px solid rgba(59, 130, 246, 0.2);
    background: rgba(30, 41, 59, 0.5);
}

.price-input-row {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 0.75rem;
}

.vip-price-input {
    flex: 1;
    padding: 0.625rem 0.875rem;
    background: rgba(30, 41, 59, 0.8);
    border: 1px solid rgba(59, 130, 246, 0.3);
    border-radius: 6px;
    color: #ffffff;
    font-size: 0.875rem;
    font-weight: 500;
    outline: none;
    transition: all 0.2s ease;
}

.vip-price-input::placeholder {
    color: #94a3b8;
    opacity: 0.7;
}

.vip-price-input:focus {
    border-color: rgba(59, 130, 246, 0.6);
    background: rgba(30, 41, 59, 0.95);
    box-shadow: 
        0 0 0 2px rgba(59, 130, 246, 0.2),
        0 0 10px rgba(59, 130, 246, 0.2);
}

.vip-apply-price {
    width: 100%;
    padding: 0.625rem 1rem;
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: #ffffff;
    border: none;
    border-radius: 6px;
    font-size: 0.875rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.vip-apply-price:hover {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
    transform: translateY(-1px);
}

.vip-apply-price:active {
    transform: translateY(0);
}

.vip-option-custom {
    border-top: 1px solid rgba(59, 130, 246, 0.2);
    margin-top: 4px;
    padding-top: 12px;
}

/* Dark Theme Search Button */
.search-btn {
    display: none;
}
</style>
<style>
/* Dark Mode Overrides */
@media (prefers-color-scheme: dark) {
    :root {
        --dark-bg: #0f172a;
        --dark-card: #1e293b;
        --dark-input: #334155;
        --dark-text: #f8fafc;
        --dark-border: #475569;
        --primary-glow: rgba(59, 130, 246, 0.5);
    }
    
    body {
        background-color: var(--dark-bg);
        color: var(--dark-text);
    }

    .hero-stat {
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.9) 0%, rgba(15, 23, 42, 0.95) 100%);
        border-color: rgba(59, 130, 246, 0.3);
    }

    /* Search Section Dark Mode - Already dark by default */
    .search-section {
        background: rgba(15, 23, 42, 0.95);
        border-color: rgba(59, 130, 246, 0.3);
    }
    
    .search-subtitle {
        color: #ffffff;
    }

    .search-group {
        background: rgba(30, 41, 59, 0.8);
        border: 1px solid rgba(71, 85, 105, 0.5);
    }
    
    .search-group:focus-within {
        background: rgba(30, 41, 59, 1);
        border-color: rgba(59, 130, 246, 0.8);
    }

    .search-input, .search-select {
        color: #e2e8f0;
    }
    
    .search-input::placeholder {
        color: #64748b;
    }

    .search-select option {
        background-color: #1e293b;
        color: #e2e8f0;
    }
}

/* Also support independent .dark class if driven by JS */
.dark .hero-stat {
    background: linear-gradient(135deg, rgba(30, 41, 59, 0.9) 0%, rgba(15, 23, 42, 0.95) 100%);
    border-color: rgba(59, 130, 246, 0.3);
}

.dark .search-section {
    background: rgba(15, 23, 42, 0.95);
    border-color: rgba(59, 130, 246, 0.3);
}

.dark .search-subtitle { color: #ffffff; }

.dark .search-group {
    background: rgba(30, 41, 59, 0.8);
    border: 1px solid rgba(71, 85, 105, 0.5);
}

.dark .search-group:focus-within {
    background: rgba(30, 41, 59, 1);
    border-color: rgba(59, 130, 246, 0.8);
}

.dark .search-input, .dark .search-select { color: #e2e8f0; }
.dark .search-input::placeholder { color: #64748b; }

.dark .search-select option {
    background-color: #1e293b;
    color: #e2e8f0;
}

/* ============================================
   VIP PREMIUM PAGE ENHANCEMENTS
   ============================================ */

/* Hero Section VIP Enhancements */
.hero {
    position: relative;
    min-height: auto;
    max-height: none;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.5rem 2rem 10rem;
    padding-top: 1.5rem;
    overflow: visible;
    background: transparent;
    background-size: 200% 200%;
    margin-top: 0;
    z-index: 1;
    max-width: 1600px;
    margin-left: auto;
    margin-right: auto;
    gap: 3rem;
}

.hero::before {
    display: none !important;
}


@keyframes heroGlow {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
}

.hero-background-pattern {
    display: none !important;
    visibility: hidden !important;
}

@keyframes patternMove {
    0% { transform: translate(0, 0); }
    100% { transform: translate(50px, 50px); }
}

.hero-content {
    position: relative;
    z-index: 2;
    max-width: 650px;
    width: 100%;
    flex: 1;
    padding-top: 0;
    margin-top: 0;
}

/* Hero Badge - VIP Premium Style */
.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.7rem;
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.15) 0%, rgba(139, 92, 246, 0.15) 100%);
    border: 2px solid rgba(59, 130, 246, 0.4);
    border-radius: 50px;
    padding: 0.7rem 1.5rem;
    font-size: 0.95rem;
    font-weight: 700;
    color: #60a5fa;
    margin-bottom: 1.5rem;
    margin-top: 0;
    backdrop-filter: blur(20px) saturate(180%);
    -webkit-backdrop-filter: blur(20px) saturate(180%);
    box-shadow: 0 8px 32px rgba(59, 130, 246, 0.2), 0 0 0 1px rgba(59, 130, 246, 0.1) inset;
    position: relative;
    overflow: hidden;
    animation: badgeFloat 3s ease-in-out infinite;
}

.hero-badge::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
    animation: badgeShine 3s linear infinite;
}

@keyframes badgeFloat {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-5px);
    }
}

@keyframes badgeShine {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}

.badge-icon {
    font-size: 1.3rem;
    filter: drop-shadow(0 0 10px rgba(59, 130, 246, 0.5));
    animation: iconPulse 2s ease-in-out infinite;
}

@keyframes iconPulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.1);
    }
}

.hero-title {
    font-size: clamp(2.5rem, 6vw, 4.5rem);
    font-weight: 900;
    line-height: 1.1;
    margin-bottom: 1.5rem;
    letter-spacing: -0.03em;
}

.hero-title-prefix {
    display: block;
    color: #e2e8f0;
    margin-bottom: 0.5rem;
}

.gradient-text {
    background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 30%, #818cf8 60%, #a78bfa 100%);
    background-size: 200% 200%;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: gradientShift 5s ease infinite;
    filter: drop-shadow(0 0 30px rgba(59, 130, 246, 0.5));
}

.hero-subtitle {
    font-size: clamp(1rem, 2vw, 1.25rem);
    color: #cbd5e1;
    line-height: 1.7;
    max-width: 600px;
    margin-bottom: 2.5rem;
    opacity: 0.9;
}

.hero-cta {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    margin-bottom: 3rem;
}

.cta-primary,
.cta-secondary {
    padding: 1rem 2rem;
    border-radius: 12px;
    font-weight: 600;
    font-size: 1rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.cta-primary {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: #ffffff;
    box-shadow: 0 10px 30px rgba(59, 130, 246, 0.4);
}

.cta-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 40px rgba(59, 130, 246, 0.6);
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
}

.cta-secondary {
    background: rgba(30, 41, 59, 0.8);
    color: #e2e8f0;
    border: 2px solid rgba(59, 130, 246, 0.3);
    backdrop-filter: blur(10px);
}

.cta-secondary:hover {
    background: rgba(30, 41, 59, 0.95);
    border-color: rgba(59, 130, 246, 0.5);
    transform: translateY(-2px);
}

/* Hero Stats Responsive */
.hero-stats-combined {
    display: flex;
    gap: 1rem;
    margin-top: 2.5rem;
    padding-top: 0;
    border-top: none;
    flex-wrap: wrap;
    justify-content: flex-start;
    align-items: stretch;
}

.hero-stat {
    flex: 1 1 auto;
    min-width: 140px;
    max-width: 220px;
}

/* Featured Section VIP Styling */
.featured-section {
    padding: 6rem 2rem;
    max-width: 1400px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 3rem;
    padding-bottom: 1.5rem;
    border-bottom: 2px solid rgba(59, 130, 246, 0.2);
    position: relative;
}

.section-header::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 100px;
    height: 2px;
    background: linear-gradient(90deg, #3b82f6, #60a5fa, transparent);
    border-radius: 2px;
}

.section-header h2 {
    font-size: clamp(2rem, 4vw, 2.75rem);
    font-weight: 900;
    color: #ffffff;
    letter-spacing: -0.02em;
    background: linear-gradient(135deg, #ffffff 0%, #cbd5e1 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    text-shadow: 0 2px 20px rgba(59, 130, 246, 0.2);
}

.view-all-link {
    color: #60a5fa;
    text-decoration: none;
    font-weight: 600;
    font-size: 1rem;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    background: rgba(59, 130, 246, 0.1);
    border: 1px solid rgba(59, 130, 246, 0.2);
}

.view-all-link:hover {
    color: #3b82f6;
    background: rgba(59, 130, 246, 0.2);
    border-color: rgba(59, 130, 246, 0.4);
    transform: translateX(5px);
}

/* Cards Grid VIP Styling */
.cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 2rem;
    position: relative;
}

/* Empty State VIP */
.empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 4rem 2rem;
    background: linear-gradient(135deg, rgba(30, 41, 59, 0.6) 0%, rgba(15, 23, 42, 0.6) 100%);
    border-radius: 20px;
    border: 2px solid rgba(59, 130, 246, 0.2);
    backdrop-filter: blur(20px);
}

.empty-state h3 {
    font-size: 1.75rem;
    font-weight: 700;
    color: #ffffff;
    margin-bottom: 1rem;
}

.empty-state p {
    color: #cbd5e1;
    font-size: 1.1rem;
    margin-bottom: 2rem;
}

.feature-btn {
    display: inline-block;
    padding: 1rem 2rem;
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: #ffffff;
    text-decoration: none;
    border-radius: 12px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 10px 30px rgba(59, 130, 246, 0.4);
}

.feature-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 40px rgba(59, 130, 246, 0.6);
}

/* Hero Image Visual */
.hero-image-visual {
    position: relative;
    flex: 0 0 auto;
    width: 420px;
    max-width: 420px;
    height: 460px;
    align-self: center;
    z-index: 0;
    opacity: 1;
    pointer-events: auto;
    overflow: hidden;
    border-radius: 18px;
    padding: 0;
    background: none;
    border: none;
    box-shadow: none;
}

@media (max-width: 1200px) {
    .hero-image-visual {
        width: 420px;
        max-width: 420px;
        height: 420px;
        opacity: 1;
    }
}

.hero-image-wrapper {
    position: relative;
    width: 100%;
    height: 100%;
    border-radius: 18px;
    overflow: hidden;
    background: none;
    transition: transform 0.45s ease;
}

.hero-main-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    filter: none;
    border-radius: 18px;
    transform: translateZ(0);
    animation: heroFloat 10s ease-in-out infinite;
}

.hero-image-wrapper:hover {
    transform: translateY(-6px) scale(1.02);
}

@keyframes heroFloat {
    0%, 100% { transform: translateY(0) scale(1); }
    50% { transform: translateY(-8px) scale(1.005); }
}

@keyframes animate-float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

.animate-float {
    animation: animate-float 6s ease-in-out infinite;
}

/* Responsive Design - Heavy Mobile Optimization */
@media (max-width: 1200px) {
    .hero-image-visual {
        max-width: 420px;
        height: 300px;
        right: auto;
    }
    
    .cards-grid {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.5rem;
    }
}

@media (max-width: 968px) {
    .hero {
        min-height: auto;
        padding: 1rem 1.5rem 8rem;
        padding-top: 1rem;
        flex-direction: column;
        text-align: center;
    }
    
    .hero-content {
        max-width: 100%;
        padding-top: 0;
        margin-top: 0;
    }
    
    .hero-image-visual {
        position: relative;
        right: auto;
        top: auto;
        transform: none;
        width: 100%;
        max-width: 420px;
        height: 360px;
        margin: 1.5rem auto 0;
        opacity: 1;
        z-index: 0;
        padding: 0;
    }
    
    .hero-stats-combined {
        justify-content: flex-start;
        gap: 0.875rem;
    }
    
    .hero-stat {
        min-width: 140px;
        max-width: 180px;
        padding: 1rem 1.25rem;
        min-height: 140px;
    }
    
    .featured-section {
        padding: 4rem 1.5rem;
    }
    
    .section-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .cards-grid {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 1.25rem;
    }
}

@media (max-width: 768px) {
    .hero {
        padding: 1rem 1rem 6rem;
        padding-top: 1rem;
    }
    
    .hero-content {
        padding-top: 0;
        margin-top: 0;
    }
    
    .hero-title {
        font-size: 2.5rem;
    }
    
    .hero-subtitle {
        font-size: 1rem;
    }
    
    .hero-cta {
        flex-direction: column;
    }
    
    .cta-primary,
    .cta-secondary {
        width: 100%;
        justify-content: center;
    }
    
    .hero-stats-combined {
        gap: 0.75rem;
        padding-top: 0;
        justify-content: flex-start;
    }
    
    .hero-stat {
        min-width: 120px;
        max-width: 150px;
        padding: 1rem 1.125rem;
        min-height: 130px;
    }
    
    .hero-stat-number {
        font-size: 1.5rem !important;
    }
    
    .hero-stat-label {
        font-size: 0.6875rem !important;
    }
    
    .user-counter-number-compact {
        font-size: 1.5rem !important;
    }
    
    .user-counter-prefix-compact {
        font-size: 1.5rem !important;
    }
    
    .user-counter-label-compact {
        font-size: 0.6875rem !important;
    }
    
    .featured-section {
        padding: 3rem 1rem;
    }
    
    .section-header h2 {
        font-size: 1.75rem;
    }
    
    .view-all-link {
        font-size: 0.9rem;
        padding: 0.4rem 0.8rem;
    }
    
    .cards-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    
    .empty-state {
        padding: 3rem 1.5rem;
    }
    
    .empty-state h3 {
        font-size: 1.5rem;
    }
    
    .empty-state p {
        font-size: 1rem;
    }
}

@media (max-width: 480px) {
    .hero {
        padding: 0.75rem 1rem 3rem;
        padding-top: 0.75rem;
    }
    
    .hero-content {
        padding-top: 0;
        margin-top: 0;
    }
    
    .hero-title {
        font-size: 2rem;
    }
    
    .hero-badge {
        font-size: 0.85rem;
        padding: 0.6rem 1.2rem;
    }
    
    .hero-stats-combined {
        flex-direction: column;
        align-items: stretch;
    }
    
    .hero-stat {
        max-width: 100%;
        width: 100%;
    }
    
    .featured-section {
        padding: 2.5rem 1rem;
    }
    
    .section-header {
        margin-bottom: 2rem;
    }
    
    .section-header h2 {
        font-size: 1.5rem;
    }
    
    .cards-grid {
        gap: 1.25rem;
    }
}

/* Smooth Scroll Behavior */
html {
    scroll-behavior: smooth;
}

/* Page Fade In Animation */
@keyframes pageFadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.page-fadein {
    animation: pageFadeIn 0.6s ease-out;
}

/* Fade Up Animations */
@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-up {
    animation: fadeUp 0.8s ease-out forwards;
}

.delay-100 { animation-delay: 0.1s; opacity: 0; }
.delay-200 { animation-delay: 0.2s; opacity: 0; }
.delay-250 { animation-delay: 0.25s; opacity: 0; }
.delay-300 { animation-delay: 0.3s; opacity: 0; }
.delay-400 { animation-delay: 0.4s; opacity: 0; }

/* Gradient Shift Animation */
@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Loading States */
.cards-grid {
    opacity: 0;
    animation: fadeUp 0.8s ease-out 0.3s forwards;
}

/* Enhanced Focus States for Accessibility */
*:focus-visible {
    outline: 2px solid #3b82f6;
    outline-offset: 2px;
    border-radius: 4px;
}

/* Smooth Transitions for All Interactive Elements */
a, button, .vip-dropdown-trigger, .search-group {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Performance Optimizations */
.hero-background-pattern,
.hero::before {
    will-change: transform, opacity;
}

.vip-card {
    will-change: transform;
}

/* Additional Mobile Touch Optimizations */
@media (max-width: 768px) {
    .hero-badge {
        font-size: 0.85rem;
        padding: 0.6rem 1.2rem;
    }
    
    .badge-icon {
        font-size: 1rem;
    }
    
    .search-section-wrapper {
        margin: 1rem auto 1.5rem;
        padding: 0.75rem 1rem;
        top: auto;
        border-radius: 16px;
    }
    
    .vip-card {
        transform: none !important;
    }
    
    .vip-card:hover {
        transform: translateY(-5px) scale(1.01) !important;
    }
}

/* Tablet Optimizations */
@media (min-width: 769px) and (max-width: 1024px) {
    .hero {
        padding: 5rem 2rem 7rem;
}

    .cards-grid {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    }
    
    .featured-section {
        padding: 5rem 2rem;
    }
}

/* Large Screen Enhancements */
@media (min-width: 1400px) {
    .hero-content {
        max-width: 1400px;
    }
    
    .featured-section {
        max-width: 1600px;
    }
    
    .cards-grid {
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 2.5rem;
    }
}

/* Print Styles */
@media print {
    .hero-background-pattern,
    .hero::before,
    .hero-image-visual {
        display: none;
    }
    
    .hero {
        background: #ffffff;
        color: #000000;
    }
}

/* Reduced Motion Support */
@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }
}

/* High Contrast Mode Support */
@media (prefers-contrast: high) {
    .hero-title,
    .section-header h2 {
        -webkit-text-fill-color: #ffffff;
        color: #ffffff;
}

    .cta-primary,
    .feature-btn {
        background: #0066cc;
        border: 2px solid #ffffff;
    }
}

/* Dark Mode Enhancements (if needed) */
@media (prefers-color-scheme: dark) {
    .hero {
        background: linear-gradient(135deg, #0a0f1a 0%, #1a1f2e 50%, #0a0f1a 100%);
    }
}

/* Loading State for Cards */
.cards-grid.loading {
    opacity: 0.5;
    pointer-events: none;
}

.cards-grid.loading::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 50px;
    height: 50px;
    border: 4px solid rgba(59, 130, 246, 0.2);
    border-top-color: #3b82f6;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    to { transform: translate(-50%, -50%) rotate(360deg); }
}

/* Smooth Intersection Observer Animations */
.fade-in-on-scroll {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.6s ease-out, transform 0.6s ease-out;
}

.fade-in-on-scroll.visible {
    opacity: 1;
    transform: translateY(0);
}

/* Enhanced Button Hover Effects */

</style>
@endpush

@section('content')
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-badge">
                <span class="badge-icon">🚗</span>
                <span>Pakistan's #1 Car Marketplace</span>
            </div>
            <h1 class="hero-title animate-fade-up delay-100">
                <span class="hero-title-prefix">Find Your Perfect</span>
                <span class="gradient-text">Car Today</span>
            </h1>
            <p class="hero-subtitle animate-fade-up delay-200">
                Discover thousands of verified car listings across Pakistan. Buy and sell with confidence through our trusted platform—fast, secure, and hassle-free.
            </p>
            <div class="hero-cta animate-fade-up delay-250">
                <a href="#search" class="cta-primary">
                    <span>Start Searching</span>
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7.5 15L12.5 10L7.5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
                <a href="{{ route('ads.create') }}" class="cta-secondary">
                    <span>List Your Car</span>
                </a>
            </div>
             <div class="hero-stats-combined animate-fade-up delay-300">
                 <div class="hero-stat">
                     <span class="hero-stat-number" data-target="1500">0</span>
                     <span class="hero-stat-label">Active Listings</span>
                 </div>
                 <div class="hero-stat">
                     <span class="hero-stat-number" data-target="15">0</span>
                     <span class="hero-stat-label">New Ad Every</span>
                 </div>
                 <div class="hero-stat">
                     <span class="hero-stat-number" data-target="100">0</span>
                     <span class="hero-stat-label">Verified Sellers</span>
                 </div>
                 <!-- Premium VIP User Counter - Compact -->
                 <div class="hero-stat user-counter-stat">
                     <div class="user-counter-content-compact">
                         <div class="user-counter-number-wrapper-compact">
                             <span class="user-counter-prefix-compact">+</span>
                             <span class="user-counter-number-compact" data-target="750">0</span>
                         </div>
                         <div class="user-counter-label-compact">Active Users</div>
                     </div>
                 </div>
             </div>
        </div>
        <div class="hero-image-visual animate-fade-up delay-400">
            <div class="hero-image-wrapper">
                <img src="{{ asset('pic.png') }}" alt="Car Visual" class="hero-main-img animate-float" />
                <div class="hero-img-glass"></div>
                <div class="hero-image-glow"></div>
            </div>
        </div>
    </section>



    <!-- Layout Spacer to Prevent Overlap -->
    <div class="layout-spacer" style="height: 120px; width: 100%; clear: both; display: block;"></div>

    <!-- Dedicated Search Container - Between Hero and Listings -->
    <div class="search-area-container" id="search">
        <div class="search-area-wrapper">
            <div class="search-section-header">
                <h2 class="search-title">Find Your Car</h2>
                <p class="search-subtitle">Use our advanced filters to discover the perfect vehicle</p>
            </div>
            <div class="search-section">
                <div class="search-container">
            <!-- Search Form -->
            <form action="{{ route('home') }}" method="GET" class="search-form" id="searchForm">
                    <div class="search-grid">
                        <!-- Brand Dropdown -->
                        <div class="search-group vip-dropdown-wrapper" style="flex: 0 0 auto; min-width: 130px; max-width: 160px;">
                            <div class="vip-dropdown" id="brand-dropdown">
                                <input type="hidden" name="brand" id="brand-input" value="{{ request('brand') }}">
                                <div class="vip-dropdown-trigger" id="brand-trigger">
                                    <span class="vip-dropdown-text" id="brand-display">{{ request('brand') ? request('brand') : 'Select Brand' }}</span>
                                    <span class="vip-dropdown-arrow">▼</span>
                                </div>
                                <div class="vip-dropdown-options" id="brand-options">
                                    <div class="vip-dropdown-search">
                                        <input type="text" placeholder="Search brand..." class="vip-search-input" id="brand-search">
                                    </div>
                                    <div class="vip-dropdown-list">
                                        <div class="vip-option" data-value="">Select Brand</div>
                                        <div class="vip-option {{ request('brand') == 'Toyota' ? 'selected' : '' }}" data-value="Toyota">Toyota</div>
                                        <div class="vip-option {{ request('brand') == 'Honda' ? 'selected' : '' }}" data-value="Honda">Honda</div>
                                        <div class="vip-option {{ request('brand') == 'Suzuki' ? 'selected' : '' }}" data-value="Suzuki">Suzuki</div>
                                        <div class="vip-option {{ request('brand') == 'Kia' ? 'selected' : '' }}" data-value="Kia">Kia</div>
                                        <div class="vip-option {{ request('brand') == 'Hyundai' ? 'selected' : '' }}" data-value="Hyundai">Hyundai</div>
                                        <div class="vip-option {{ request('brand') == 'MG' ? 'selected' : '' }}" data-value="MG">MG</div>
                                        <div class="vip-option {{ request('brand') == 'Changan' ? 'selected' : '' }}" data-value="Changan">Changan</div>
                                        <div class="vip-option {{ request('brand') == 'Audi' ? 'selected' : '' }}" data-value="Audi">Audi</div>
                                        <div class="vip-option {{ request('brand') == 'BMW' ? 'selected' : '' }}" data-value="BMW">BMW</div>
                                        <div class="vip-option {{ request('brand') == 'Mercedes' ? 'selected' : '' }}" data-value="Mercedes">Mercedes</div>
                                        <div class="vip-option {{ request('brand') == 'Other' ? 'selected' : '' }}" data-value="Other">Other</div>
                                    </div>
                                </div>
                            </div>
                            <!-- Custom Brand Input (Initially Hidden) -->
                            <div class="custom-input-container" id="brand-custom-container" style="display: none; margin-top: 8px;">
                                <input type="text" 
                                       id="brand-custom-input" 
                                       class="vip-input" 
                                       placeholder="Specify Brand"
                                       style="width: 100%; padding: 8px 12px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.05); color: #fff; font-size: 14px; outline: none;">
                            </div>
                        </div>

                         <!-- City Dropdown -->
                        <div class="search-group vip-dropdown-wrapper" style="flex: 0 0 auto; min-width: 130px; max-width: 160px;">
                            <div class="vip-dropdown" id="city-dropdown">
                                <input type="hidden" name="location" id="city-input" value="{{ request('location') }}">
                                <div class="vip-dropdown-trigger" id="city-trigger">
                                    <span class="vip-dropdown-text" id="city-display">{{ request('location') ? request('location') : 'Select City' }}</span>
                                    <span class="vip-dropdown-arrow">▼</span>
                                </div>
                                <div class="vip-dropdown-options" id="city-options">
                                    <div class="vip-dropdown-search">
                                        <input type="text" placeholder="Search city..." class="vip-search-input" id="city-search">
                                    </div>
                                    <div class="vip-dropdown-list">
                                        <div class="vip-option" data-value="">Select City</div>
                                        <div class="vip-option {{ request('location') == 'Lahore' ? 'selected' : '' }}" data-value="Lahore">Lahore</div>
                                        <div class="vip-option {{ request('location') == 'Karachi' ? 'selected' : '' }}" data-value="Karachi">Karachi</div>
                                        <div class="vip-option {{ request('location') == 'Islamabad' ? 'selected' : '' }}" data-value="Islamabad">Islamabad</div>
                                        <div class="vip-option {{ request('location') == 'Rawalpindi' ? 'selected' : '' }}" data-value="Rawalpindi">Rawalpindi</div>
                                        <div class="vip-option {{ request('location') == 'Faisalabad' ? 'selected' : '' }}" data-value="Faisalabad">Faisalabad</div>
                                        <div class="vip-option {{ request('location') == 'Peshawar' ? 'selected' : '' }}" data-value="Peshawar">Peshawar</div>
                                        <div class="vip-option {{ request('location') == 'Multan' ? 'selected' : '' }}" data-value="Multan">Multan</div>
                                        <div class="vip-option {{ request('location') == 'Other' ? 'selected' : '' }}" data-value="Other">Other</div>
                                    </div>
                                </div>
                            </div>
                            <!-- Custom City Input (Initially Hidden) -->
                            <div class="custom-input-container" id="city-custom-container" style="display: none; margin-top: 8px;">
                                <input type="text" 
                                       id="city-custom-input" 
                                       class="vip-input" 
                                       placeholder="Specify City"
                                       style="width: 100%; padding: 8px 12px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.05); color: #fff; font-size: 14px; outline: none;">
                            </div>
                        </div>
                        
                         <!-- Body Type Dropdown -->
                        <div class="search-group vip-dropdown-wrapper" style="flex: 0 0 auto; min-width: 150px; max-width: 180px;">
                            <div class="vip-dropdown" id="body-dropdown">
                                <input type="hidden" name="body_type" id="body-input" value="">
                                <div class="vip-dropdown-trigger" id="body-trigger">
                                    <span class="vip-dropdown-text" id="body-display">Select Body Type</span>
                                    <span class="vip-dropdown-arrow">▼</span>
                            </div>
                                <div class="vip-dropdown-options" id="body-options">
                                    <div class="vip-dropdown-search">
                                        <input type="text" placeholder="Search body type..." class="vip-search-input" id="body-search">
                                    </div>
                                    <div class="vip-dropdown-list">
                                        <div class="vip-option" data-value="">Select Body Type</div>
                                        <div class="vip-option {{ request('body_type') == 'Sedan' ? 'selected' : '' }}" data-value="Sedan">Sedan</div>
                                        <div class="vip-option {{ request('body_type') == 'Hatchback' ? 'selected' : '' }}" data-value="Hatchback">Hatchback</div>
                                        <div class="vip-option {{ request('body_type') == 'SUV' ? 'selected' : '' }}" data-value="SUV">SUV</div>
                                        <div class="vip-option {{ request('body_type') == 'Crossover' ? 'selected' : '' }}" data-value="Crossover">Crossover</div>
                                        <div class="vip-option {{ request('body_type') == 'Minivan' ? 'selected' : '' }}" data-value="Minivan">Minivan</div>
                                        <div class="vip-option {{ request('body_type') == 'Double Cabin' ? 'selected' : '' }}" data-value="Double Cabin">Double Cabin</div>
                                        <div class="vip-option {{ request('body_type') == 'Van' ? 'selected' : '' }}" data-value="Van">Van</div>
                                    </div>
                                </div>
                        </div>
                    </div>
                    
                         <!-- Car Model Input (Enhanced VIP) -->
                        <div class="search-group text-input-group vip-text-input" style="flex: 1 1 auto; min-width: 160px; position: relative;">
                            <div class="input-icon-wrapper" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); opacity: 0.5; pointer-events: none; transition: all 0.3s ease;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M19 19L15.65 15.65M17 11C17 14.3137 14.3137 17 11 17C7.68629 17 5 14.3137 5 11C5 7.68629 7.68629 5 11 5C14.3137 5 17 7.68629 17 11Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <input 
                                type="text" 
                                name="model" 
                                id="car-model-input"
                                class="search-input vip-input" 
                                placeholder="Car Model (e.g:Civic)" 
                                value=""
                                autocomplete="off"
                                maxlength="50"
                                spellcheck="false"
                                style="text-align: left !important; padding-left: 42px; padding-right: 16px; box-shadow: none !important; outline: none !important; border-color: transparent !important;"
                            >
                        </div>

                        <!-- Year VIP Dropdown -->
                        <div class="search-group vip-dropdown-wrapper" style="flex: 0 0 auto; min-width: 150px; max-width: 180px;">
                            <div class="vip-dropdown" id="vip-year-dropdown">
                                <input type="hidden" name="year" id="vip-year-input" value="">
                                <div class="vip-dropdown-trigger" id="vip-year-trigger">
                                    <span class="vip-dropdown-text" id="vip-year-display">Year</span>
                                    <span class="vip-dropdown-arrow">▼</span>
                                </div>
                                <div class="vip-dropdown-options" id="vip-year-options">
                                    <div class="vip-dropdown-search">
                                        <input type="text" placeholder="Search year..." class="vip-search-input" id="vip-year-search">
                                    </div>
                                    <div class="vip-dropdown-list">
                                        <div class="vip-option" data-value="">Any Year</div>
                                        @for($i = date('Y') + 1; $i >= 1990; $i--)
                                            <div class="vip-option" data-value="{{ $i }}">{{ $i }}</div>
                                        @endfor
                                        <div class="vip-option" data-value="Older">Older</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Premium Centered Search Button -->
                    <div class="search-button-wrapper">
                        <button type="submit" class="search-submit-btn">
                            <svg width="22" height="22" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 17A8 8 0 1 0 9 1a8 8 0 0 0 0 16z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="m19 19-4.35-4.35" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>SEARCH</span>
                    </button>
                    </div>
                </form>
                </div>
            </div>
        </div>
    </div>
        
    <!-- Latest Listings Section -->
        <div class="featured-section">
            <div class="section-header">
                <h2>Latest Listings</h2>
                <a href="{{ route('ads.index') }}" class="view-all-link">View All Ads &rarr;</a>
            </div>
            
            <div class="cards-grid">
                @forelse($ads as $ad)
                    @include('components.mini_car_card', ['ad' => $ad])
                @empty
                    <div class="empty-state">
                        @php
                            $hasFilters = request()->filled('brand') || request()->filled('location') || 
                                         request()->filled('model') || request()->filled('year') || 
                                         request()->filled('min_price') || request()->filled('max_price');
                        @endphp
                        @if($hasFilters)
                            <h3>No cars found matching your search</h3>
                            <p>Try adjusting your filters or <a href="{{ route('home') }}" style="color: #3b82f6; text-decoration: underline;">clear all filters</a> to see more results.</p>
                        @else
                        <h3>No cars available yet</h3>
                        <p>Be the first to post an ad!</p>
                        <a href="{{ route('ads.create') }}" class="feature-btn">Post Ad Now</a>
                        @endif
                    </div>
                @endforelse
        </div>
    </div>
    
    @include('components.vip_modal')
    <script>
    // VIP Premium Page Enhancements - Smooth Animations & Interactions
    document.addEventListener('DOMContentLoaded', function() {
        // Smooth scroll for anchor links (with navbar offset, so sections don't overlap)
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (href !== '#' && href.length > 1) {
                    const target = document.querySelector(href);
                    if (!target) return;
                    e.preventDefault();

                    const nav = document.querySelector('.navbar');
                    const offset = (nav ? nav.offsetHeight : 0) + 16;
                    const y = target.getBoundingClientRect().top + window.pageYOffset - offset;

                    window.scrollTo({ top: Math.max(0, y), behavior: 'smooth' });
                }
            });
        });

        // Removed sticky search behavior - search area is now fixed in position
        
        // Intersection Observer for fade-in animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        // Observe cards for fade-in effect
        document.querySelectorAll('.vip-card').forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = `opacity 0.6s ease-out ${index * 0.1}s, transform 0.6s ease-out ${index * 0.1}s`;
            observer.observe(card);
        });
        
        // Trigger fade-in for cards
        setTimeout(() => {
            document.querySelectorAll('.vip-card').forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 50);
            });
        }, 100);
        
        // Parallax effect for hero section (subtle)
        let lastScroll = 0;
        const hero = document.querySelector('.hero');
        if (hero) {
            window.addEventListener('scroll', () => {
                const scrollTop = window.pageYOffset;
                if (scrollTop < window.innerHeight) {
                    hero.style.transform = `translateY(${scrollTop * 0.3}px)`;
                }
            }, { passive: true });
        }
        
        // Add loading state management
        const cardsGrid = document.querySelector('.cards-grid');
        if (cardsGrid) {
            // Remove loading state after cards are loaded
            setTimeout(() => {
                cardsGrid.classList.remove('loading');
            }, 500);
        }
        
        // Enhanced hover effects for cards on mobile (touch devices)
        if ('ontouchstart' in window) {
            document.querySelectorAll('.vip-card').forEach(card => {
                card.addEventListener('touchstart', function() {
                    this.style.transform = 'scale(0.98)';
                });
                card.addEventListener('touchend', function() {
                    this.style.transform = '';
                });
            });
        }
        
        // Performance: Lazy load images
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        if (img.dataset.src) {
                            img.src = img.dataset.src;
                            img.removeAttribute('data-src');
                        }
                        imageObserver.unobserve(img);
                    }
                });
            });
            
            document.querySelectorAll('img[data-src]').forEach(img => {
                imageObserver.observe(img);
            });
        }
    });
    
    // Animate all counters
    document.addEventListener('DOMContentLoaded', function() {
        function animateCounter(el, target, duration, suffix = '', prefix = '') {
            let start = 0;
            let step = Math.ceil(target / (duration / 16));
            function animate() {
                start += step;
                if (start >= target) {
                    el.textContent = prefix + target + suffix;
                } else {
                    el.textContent = prefix + start + suffix;
                    requestAnimationFrame(animate);
                }
            }
            animate();
        }
        // Main stats
        document.querySelectorAll('.hero-stat-number').forEach(function(el, idx) {
            let target = parseInt(el.getAttribute('data-target')) || 0;
            let duration = 1200;
            let suffix = '';
            let prefix = '';
            if (target === 1500) { prefix = '+'; } // Active Listings
            if (target === 100) { suffix = '%'; } // Verified Sellers
            if (target === 15) { suffix = 's'; } // New Ad Every
            animateCounter(el, target, duration, suffix, prefix);
        });
        // User counter (prefix handled in markup)
        var userCounter = document.querySelector('.user-counter-number-compact');
        if (userCounter) {
            let target = parseInt(userCounter.getAttribute('data-target')) || 0;
            animateCounter(userCounter, target, 1200);
        }
    });
    </script>
    <script>
    // Ensure modal always opens and details show
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.mini-car-card').forEach(function(card) {
            card.onclick = function(e) {
                e.preventDefault();
                e.stopPropagation();
                if (typeof handleCarClick === 'function') {
                    handleCarClick(this);
                }
            };
        });
    });
    </script>
