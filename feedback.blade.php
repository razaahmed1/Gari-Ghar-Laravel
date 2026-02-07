<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback - Gari Ghar</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <style>
        .page-header {
            background: linear-gradient(rgba(15, 23, 42, 0.9), rgba(15, 23, 42, 0.9)), url('https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            padding: 6rem 0 3rem;
            text-align: center;
            color: white;
            margin-bottom: 3rem;
        }
        .feedback-container {
            max-width: 600px;
            margin: 0 auto;
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }
        .form-group { margin-bottom: 1.5rem; }
        .form-label { display: block; margin-bottom: 0.5rem; color: #cbd5e1; font-weight: 500; }
        .form-control {
            width: 100%;
            padding: 12px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            color: white;
            outline: none;
            transition: all 0.3s;
        }
        .form-control:focus { border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2); }
        .submit-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #0ea5e9, #6366f1);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .submit-btn:hover { transform: translateY(-2px); }
        
        /* Star Rating */
        .rating-group {
            display: flex;
            justify-content: center;
            flex-direction: row-reverse;
            gap: 10px;
            margin-bottom: 10px;
        }
        .rating-input { display: none; }
        .rating-label {
            cursor: pointer;
            width: 30px;
            height: 30px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolygon points='12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2'%3E%3C/polygon%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
            transition: transform 0.2s;
        }
        .rating-input:checked ~ .rating-label,
        .rating-label:hover,
        .rating-label:hover ~ .rating-label {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23eab308' stroke='%23eab308' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolygon points='12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2'%3E%3C/polygon%3E%3C/svg%3E");
            transform: scale(1.1);
        }
    </style>
</head>
<body class="page-fadein">
    @include('components.navbar')

    <div class="page-header">
        <div class="container">
            <img src="{{ asset('images/feedback-brand.png') }}" alt="Gari Ghar" style="height: 120px; border-radius: 12px; margin-bottom: 1.5rem; box-shadow: 0 10px 25px rgba(0,0,0,0.3);">
            <h1 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 1rem;">We Value Your Feedback</h1>
            <p style="color: #cbd5e1; font-size: 1.1rem;">Help us improve your experience at Gari Ghar.</p>
        </div>
    </div>

    <div class="container">
        <div class="feedback-container">
            @if(session('success'))
                <div style="background: rgba(34, 197, 94, 0.2); border: 1px solid rgba(34, 197, 94, 0.3); color: #4ade80; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; text-align: center;">
                    {{ session('success') }}
                </div>
            @endif
            
            @if(session('error'))
                <div style="background: rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.3); color: #f87171; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; text-align: center;">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('feedback.submit') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ Auth::user()->name ?? old('name') }}" required placeholder="Your Name">
                </div>

                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ Auth::user()->email ?? old('email') }}" required placeholder="your@email.com">
                </div>

                <div class="form-group" style="text-align: center;">
                    <label class="form-label">Rate your experience</label>
                    <div class="rating-group">
                        <input type="radio" id="star5" name="rating" value="5" class="rating-input" required /><label for="star5" class="rating-label" title="5 stars"></label>
                        <input type="radio" id="star4" name="rating" value="4" class="rating-input" /><label for="star4" class="rating-label" title="4 stars"></label>
                        <input type="radio" id="star3" name="rating" value="3" class="rating-input" /><label for="star3" class="rating-label" title="3 stars"></label>
                        <input type="radio" id="star2" name="rating" value="2" class="rating-input" /><label for="star2" class="rating-label" title="2 stars"></label>
                        <input type="radio" id="star1" name="rating" value="1" class="rating-input" /><label for="star1" class="rating-label" title="1 star"></label>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Message</label>
                    <textarea name="message" class="form-control" rows="5" required placeholder="Tell us what you think...">{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="submit-btn">Send Feedback</button>
            </form>
        </div>
    </div>

    @include('components.footer')
    <script src="{{ asset('app.js') }}"></script>
</body>
</html>
