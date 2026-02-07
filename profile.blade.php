<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Gari Ghar</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="{{ asset('car-card.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #3b82f6 0%, #6366f1 50%, #8b5cf6 100%);
            --card-glass: rgba(15, 23, 42, 0.6);
            --card-border: rgba(56, 189, 248, 0.2);
            --text-glow: 0 0 20px rgba(56, 189, 248, 0.5);
        }

        /* Animated Background */
        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .profile-hero {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(99, 102, 241, 0.1) 50%, rgba(139, 92, 246, 0.1) 100%);
            background-size: 200% 200%;
            animation: gradientShift 8s ease infinite;
            padding: 6rem 2rem 5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .profile-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 30% 20%, rgba(56, 189, 248, 0.15) 0%, transparent 50%),
                        radial-gradient(circle at 70% 80%, rgba(139, 92, 246, 0.15) 0%, transparent 50%);
            pointer-events: none;
        }

        .profile-hero-content {
            position: relative;
            z-index: 1;
        }

        .profile-hero h1 {
            font-size: 4rem;
            font-weight: 900;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, #60a5fa 0%, #818cf8 50%, #c084fc 100%);
            background-size: 200% 200%;
            animation: gradientShift 5s ease infinite;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            filter: drop-shadow(0 0 40px rgba(96, 165, 250, 0.4));
            letter-spacing: -0.02em;
            text-transform: uppercase;
            position: relative;
        }

        .profile-hero h1::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, transparent, #60a5fa, transparent);
            border-radius: 2px;
        }

        .profile-hero p {
            color: #94a3b8;
            font-size: 1.2rem;
            font-weight: 500;
            margin-top: 1rem;
        }

        .profile-info-card {
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.8) 0%, rgba(30, 41, 59, 0.6) 100%);
            backdrop-filter: blur(30px) saturate(180%);
            -webkit-backdrop-filter: blur(30px) saturate(180%);
            border: 2px solid rgba(56, 189, 248, 0.3);
            border-radius: 32px;
            padding: 3.5rem;
            margin-bottom: 4rem;
            box-shadow: 
                0 25px 60px rgba(0, 0, 0, 0.6),
                0 0 0 1px rgba(56, 189, 248, 0.2) inset,
                0 0 100px rgba(59, 130, 246, 0.15);
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .profile-info-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; height: 4px;
            background: linear-gradient(90deg, transparent, #60a5fa, #818cf8, #c084fc, transparent);
            background-size: 200% 100%;
            animation: shimmer 3s linear infinite;
        }

        .profile-info-card::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
            pointer-events: none;
        }

        .profile-info-card:hover {
            transform: translateY(-5px);
            box-shadow: 
                0 35px 80px rgba(0, 0, 0, 0.7),
                0 0 0 2px rgba(56, 189, 248, 0.4) inset,
                0 0 120px rgba(59, 130, 246, 0.25);
            border-color: rgba(56, 189, 248, 0.5);
        }

        .profile-info-header {
            display: flex;
            align-items: center;
            gap: 2rem;
            padding-bottom: 2.5rem;
            margin-bottom: 2.5rem;
            border-bottom: 1px solid rgba(148, 163, 184, 0.1);
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 28px;
            background: linear-gradient(135deg, #3b82f6 0%, #6366f1 50%, #8b5cf6 100%);
            background-size: 200% 200%;
            animation: gradientShift 4s ease infinite;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
            color: white;
            font-weight: 900;
            box-shadow: 
                0 15px 40px rgba(99, 102, 241, 0.5),
                0 0 0 4px rgba(59, 130, 246, 0.2) inset,
                0 0 60px rgba(99, 102, 241, 0.3);
            position: relative;
            z-index: 1;
            transition: all 0.3s ease;
        }

        .profile-avatar:hover {
            transform: scale(1.05) rotate(5deg);
            box-shadow: 
                0 20px 50px rgba(99, 102, 241, 0.6),
                0 0 0 4px rgba(59, 130, 246, 0.3) inset,
                0 0 80px rgba(99, 102, 241, 0.4);
        }

        .profile-info-title {
            font-size: 2.5rem;
            color: #f8fafc;
            margin-bottom: 0.2rem;
            font-weight: 700;
        }

        .profile-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .profile-detail-item {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.5) 0%, rgba(51, 65, 85, 0.4) 100%);
            border: 1.5px solid rgba(148, 163, 184, 0.15);
            padding: 1.5rem;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 1.2rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .profile-detail-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(56, 189, 248, 0.1), transparent);
            transition: left 0.5s;
        }

        .profile-detail-item:hover::before {
            left: 100%;
        }

        .profile-detail-item:hover {
            transform: translateY(-5px) scale(1.02);
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.7) 0%, rgba(51, 65, 85, 0.6) 100%);
            border-color: rgba(56, 189, 248, 0.4);
            box-shadow: 
                0 10px 30px rgba(0, 0, 0, 0.3),
                0 0 20px rgba(56, 189, 248, 0.2);
        }

        .profile-detail-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: rgba(56, 189, 248, 0.1);
            color: #38bdf8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 700;
            color: #2563eb;
            margin-bottom: 2.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .section-title-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #a78bfa 0%, #60a5fa 100%);
            border-radius: 10px;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .section-title-text {
            font-size: 2rem;
            font-weight: 700;
            color: #2563eb;
            letter-spacing: -0.02em;
        }

        .ad-count-badge {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(59, 130, 246, 0.1);
            border: 2px solid rgba(59, 130, 246, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            font-weight: 700;
            color: #2563eb;
            margin-left: auto;
            box-shadow: 0 0 20px rgba(59, 130, 246, 0.15);
            backdrop-filter: blur(10px);
        }


        /* Improved Grid for Cards */
        .ads-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); /* Standardized to match car-card.css */
            gap: 1.5rem; /* Standardized gap */
            padding: 1rem 0;
            max-width: 1200px; /* Limit width to match other grids */
            margin: 0 auto;
        }

        .profile-ad-card-wrapper {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .profile-ad-card-wrapper:hover {
            transform: translateY(-5px);
        }

        /* Delete Button Styling for Profile Cards - Above Overlay */
        .profile-container .mini-car-image-wrap form {
            z-index: 101 !important;
            position: absolute;
            top: 10px;
            right: 10px;
        }

        .profile-container .mini-car-image-wrap form button {
            background: rgba(239, 68, 68, 0.9) !important;
            color: white !important;
            border: none !important;
            width: 32px !important;
            height: 32px !important;
            border-radius: 50% !important;
            cursor: pointer !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2) !important;
            transition: all 0.3s ease !important;
            font-size: 0.9rem !important;
        }

        .profile-container .mini-car-image-wrap form button:hover {
            transform: scale(1.1) !important;
            background: rgba(239, 68, 68, 1) !important;
            box-shadow: 0 6px 10px rgba(239, 68, 68, 0.4) !important;
        }


        /* Light Theme Adjustments */
        body.light-theme .profile-hero {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.05) 0%, rgba(99, 102, 241, 0.05) 50%, rgba(139, 92, 246, 0.05) 100%);
        }

        body.light-theme .profile-hero h1 {
            background: linear-gradient(135deg, #2563eb 0%, #6366f1 50%, #7c3aed 100%);
            background-size: 200% 200%;
            animation: gradientShift 5s ease infinite;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        body.light-theme .profile-hero p {
            color: #64748b;
        }

        body.light-theme .profile-info-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 250, 252, 0.9) 100%);
            border-color: rgba(59, 130, 246, 0.3);
            box-shadow: 
                0 25px 60px rgba(0, 0, 0, 0.08),
                0 0 0 1px rgba(59, 130, 246, 0.15) inset,
                0 0 100px rgba(59, 130, 246, 0.1);
        }

        body.light-theme .profile-info-card:hover {
            box-shadow: 
                0 35px 80px rgba(0, 0, 0, 0.12),
                0 0 0 2px rgba(59, 130, 246, 0.3) inset,
                0 0 120px rgba(59, 130, 246, 0.15);
        }
        
        body.light-theme .profile-info-title { 
            color: #0f172a; 
            text-shadow: 0 2px 10px rgba(15, 23, 42, 0.1);
        }

        body.light-theme .profile-info-subtitle {
            color: #64748b;
        }

        body.light-theme .section-title-text {
            color: #2563eb;
        }

        body.light-theme .ad-count-badge {
            background: rgba(59, 130, 246, 0.1);
            border-color: rgba(59, 130, 246, 0.3);
            color: #2563eb;
        }

        body.light-theme .profile-detail-item {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(248, 250, 252, 0.8) 100%);
            border-color: rgba(226, 232, 240, 0.8);
            box-shadow: 
                0 4px 20px rgba(0, 0, 0, 0.04),
                0 0 0 1px rgba(226, 232, 240, 0.5) inset;
        }

        body.light-theme .profile-detail-item:hover {
            background: linear-gradient(135deg, rgba(255, 255, 255, 1) 0%, rgba(248, 250, 252, 0.95) 100%);
            border-color: rgba(59, 130, 246, 0.4);
            box-shadow: 
                0 10px 30px rgba(0, 0, 0, 0.08),
                0 0 20px rgba(59, 130, 246, 0.15);
        }

        body.light-theme .profile-detail-icon {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(99, 102, 241, 0.1) 100%);
            color: #3b82f6;
        }

        body.light-theme .profile-detail-label {
            color: #64748b;
        }

        body.light-theme .ad-count-badge {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.15) 0%, rgba(99, 102, 241, 0.15) 100%);
            color: #2563eb;
            border-color: rgba(59, 130, 246, 0.3);
        }

        /* Light mode adjustments for car cards are handled by car-card.css */

        .profile-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .profile-info-subtitle {
            color: #94a3b8;
            font-size: 1rem;
            margin: 0;
        }

        .profile-detail-content {
            flex: 1;
        }

        .profile-detail-label {
            font-size: 0.85rem;
            color: #94a3b8;
            margin-bottom: 0.3rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 500;
        }

        .profile-detail-value {
            font-size: 1.1rem;
            color: #f1f5f9;
            font-weight: 600;
        }

        body.light-theme .profile-detail-value {
            color: #1e293b;
        }

        .my-ads-section {
            margin-top: 3rem;
        }

        .no-ads-message {
            text-align: center;
            padding: 4rem 2rem;
            background: rgba(15, 23, 42, 0.4);
            border: 1px solid rgba(148, 163, 184, 0.1);
            border-radius: 24px;
            backdrop-filter: blur(20px);
        }

        .no-ads-icon-wrapper {
            width: 120px;
            height: 120px;
            margin: 0 auto 2rem;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(56, 189, 248, 0.2), rgba(99, 102, 241, 0.2));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: #60a5fa;
        }

        .no-ads-message h3 {
            font-size: 1.8rem;
            color: #f1f5f9;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .no-ads-message p {
            color: #94a3b8;
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }

        .btn-post-ad {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 1rem 2rem;
            background: linear-gradient(135deg, #3b82f6 0%, #6366f1 50%, #8b5cf6 100%);
            color: white;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            transition: transform 0.3s, box-shadow 0.3s;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
        }

        .btn-post-ad:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(99, 102, 241, 0.6);
        }

        body.light-theme .no-ads-message {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 250, 252, 0.9) 100%);
            border-color: rgba(226, 232, 240, 0.8);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.05);
        }

        body.light-theme .no-ads-message h3 {
            color: #1e293b;
        }

        body.light-theme .no-ads-message p {
            color: #64748b;
        }

        body.light-theme .no-ads-icon-wrapper {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.15) 0%, rgba(99, 102, 241, 0.15) 100%);
            color: #3b82f6;
        }

        /* Delete Button Styling */
        .profile-container .mini-car-card form button[type="submit"] {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.95) 0%, rgba(220, 38, 38, 0.95) 100%) !important;
            color: white !important;
            border: none !important;
            width: 40px !important;
            height: 40px !important;
            border-radius: 50% !important;
            cursor: pointer !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            box-shadow: 
                0 6px 20px rgba(239, 68, 68, 0.4),
                0 0 0 2px rgba(255, 255, 255, 0.2) inset !important;
            transition: all 0.3s ease !important;
            font-size: 1rem !important;
        }

        .profile-container .mini-car-card form button[type="submit"]:hover {
            transform: scale(1.1) !important;
            box-shadow: 
                0 8px 25px rgba(239, 68, 68, 0.6),
                0 0 0 2px rgba(255, 255, 255, 0.3) inset !important;
            background: linear-gradient(135deg, rgba(239, 68, 68, 1) 0%, rgba(220, 38, 38, 1) 100%) !important;
        }

        @media (max-width: 768px) {
            .profile-info-header { flex-direction: column; text-align: center; }
            .profile-hero h1 { font-size: 2.5rem; }
            .profile-container { padding: 1rem; }
            .ads-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            .profile-info-card {
                padding: 2rem;
            }
        }
    </style>
</head>
<body class="page-fadein">
    @include('components.navbar')

    <!-- Profile Hero -->
    <section class="profile-hero">
        <div class="profile-hero-content">
            <h1>My Profile</h1>
            <p>Manage your account and listings</p>
        </div>
    </section>

    <!-- Profile Content -->
    <div class="profile-container">
        @if(session('success'))
            <div style="background: rgba(16, 185, 129, 0.2); border: 1px solid rgba(16, 185, 129, 0.3); color: #34d399; padding: 1rem; border-radius: 12px; margin-bottom: 2rem; text-align: center;">
                {{ session('success') }}
            </div>
        @endif

        <!-- Profile Information Card -->
        <div class="profile-info-card" style="position: relative;">
            <div class="profile-info-header">
                <div class="profile-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h2 class="profile-info-title">{{ $user->name }}</h2>
                    <p class="profile-info-subtitle">Member since {{ $user->created_at->format('F Y') }}</p>
                </div>
            </div>

            <div class="profile-details">
                <div class="profile-detail-item">
                    <div class="profile-detail-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="profile-detail-content">
                        <div class="profile-detail-label">Full Name</div>
                        <div class="profile-detail-value">{{ $user->name }}</div>
                    </div>
                </div>

                <div class="profile-detail-item">
                    <div class="profile-detail-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="profile-detail-content">
                        <div class="profile-detail-label">Email Address</div>
                        <div class="profile-detail-value">{{ $user->email }}</div>
                    </div>
                </div>

                <div class="profile-detail-item">
                    <div class="profile-detail-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="profile-detail-content">
                        <div class="profile-detail-label">Phone Number</div>
                        <div class="profile-detail-value">{{ $phone }}</div>
                    </div>
                </div>

                @if($user->is_vip)
                <div class="profile-detail-item">
                    <div class="profile-detail-icon" style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);">
                        <i class="fas fa-crown"></i>
                    </div>
                    <div class="profile-detail-content">
                        <div class="profile-detail-label">Account Type</div>
                        <div class="profile-detail-value">VIP Member</div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- My Ads Section -->
        <div class="my-ads-section">
            <h2 class="section-title">
                <div class="section-title-icon">
                    <i class="fas fa-car"></i>
                </div>
                <span class="section-title-text">My Published Ads</span>
                <span class="ad-count-badge">{{ $ads->count() }}</span>
            </h2>

            @if($ads->count() > 0)
                <div class="ads-grid">
                    @foreach($ads as $ad)
                        <!-- Card Wrapper -->
                        <div class="profile-ad-card-wrapper">
                            @include('components.mini_car_card', ['ad' => $ad])
                        </div>
                    @endforeach
                </div>
            @else
                <div class="no-ads-message">
                    <div class="no-ads-icon-wrapper">
                        <i class="fas fa-car-side"></i>
                    </div>
                    <h3>No Ads Published Yet</h3>
                    <p>Start selling your car by posting your first ad!</p>
                    <a href="{{ route('ads.create') }}" class="btn-post-ad">
                        <i class="fas fa-plus"></i> Post Your First Ad
                    </a>
                </div>
            @endif
        </div>
    </div>

    @include('components.footer')
    @include('components.vip_modal')
    <script src="{{ asset('app.js') }}"></script>
</body>
</html>

