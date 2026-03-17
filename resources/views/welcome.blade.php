<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EduCore — Smart Student System</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --bg: #f5f7fb;
            --card: #ffffff;
            --primary: #4f46e5;
            --secondary: #6366f1;
            --text: #1e293b;
            --muted: #64748b;
            --border: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        /* NAV */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.2rem 3rem;
            background: #fff;
            border-bottom: 1px solid var(--border);
        }

        .logo {
            font-weight: 700;
            font-size: 1.3rem;
            color: var(--primary);
        }

        .nav-links a {
            margin-left: 1rem;
            text-decoration: none;
            font-size: 0.9rem;
            color: var(--muted);
        }

        .btn {
            padding: 0.6rem 1.2rem;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-primary {
            background: var(--primary);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--secondary);
        }

        .btn-outline {
            border: 1px solid var(--border);
            color: var(--text);
        }

        /* HERO */
        .hero {
            text-align: center;
            padding: 5rem 2rem;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
        }

        .hero span {
            color: var(--primary);
        }

        .hero p {
            margin-top: 1rem;
            color: var(--muted);
        }

        .hero-buttons {
            margin-top: 2rem;
        }

        .hero-buttons a {
            margin: 0 0.5rem;
        }

        /* FEATURES */
        .section {
            padding: 4rem 2rem;
            max-width: 1100px;
            margin: auto;
        }

        .section h2 {
            text-align: center;
            margin-bottom: 2rem;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .card {
            background: var(--card);
            padding: 1.5rem;
            border-radius: 12px;
            border: 1px solid var(--border);
            transition: 0.2s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        .card h3 {
            margin-bottom: 0.5rem;
        }

        .card p {
            font-size: 0.9rem;
            color: var(--muted);
        }

        /* CTA */
        .cta {
            text-align: center;
            padding: 4rem 2rem;
        }

        .cta h2 {
            margin-bottom: 1rem;
        }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 2rem;
            border-top: 1px solid var(--border);
            font-size: 0.8rem;
            color: var(--muted);
        }
    </style>
</head>
<body>

<nav>
    <div class="logo">EduCore</div>

    <div class="nav-links">
        @auth
            <a href="{{ url('/dashboard') }}" class="btn btn-primary">Dashboard</a>
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}" class="btn btn-info">Sign Up</a>
        @endauth
    </div>
</nav>

<section class="hero">
    <h1>Manage Students <span>Effortlessly</span></h1>
    <p>A simple and powerful system to organize student data, courses, and performance.</p>

    <div class="hero-buttons">
        @auth
            <a href="{{ url('/dashboard') }}" class="btn btn-primary">Go to Dashboard</a>
        @else
            <a href="{{ route('register') }}" class="btn btn-primary">Get Started</a>
            <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
        @endauth
    </div>
</section>

<section class="section">
    <h2>Features</h2>

    <div class="grid">
        <div class="card">
            <h3>Student Records</h3>
            <p>Store and manage all student details in one place.</p>
        </div>

        <div class="card">
            <h3>Course Management</h3>
            <p>Easily create and assign courses to students.</p>
        </div>

        <div class="card">
            <h3>Analytics</h3>
            <p>Track performance and insights with simple dashboards.</p>
        </div>

        <div class="card">
            <h3>Notifications</h3>
            <p>Stay updated with alerts and important events.</p>
        </div>
    </div>
</section>

<section class="cta">
    <h2>Start managing smarter today</h2>

    @auth
        <a href="{{ url('/dashboard') }}" class="btn btn-primary">Open Dashboard</a>
    @else
        <a href="{{ route('register') }}" class="btn btn-primary">Create Account</a>
    @endauth
</section>

<footer>
    © {{ date('Y') }} EduCore. All rights reserved.
</footer>

</body>
</html>
