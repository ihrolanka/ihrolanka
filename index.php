<?php
include_once 'config/db.php';

// Quick stats query
$memberCount = 44;
if ($conn) {
    $res = $conn->query("SELECT COUNT(*) as total FROM members");
    if ($res) {
        $row = $res->fetch_assoc();
        $memberCount = max((int)$row['total'], 44);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IHROL - International Human Rights Organization Lanka</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800;900&family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <!-- BoxIcons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        :root {
            --primary: #f97316;
            --primary-hover: #ea580c;
            --secondary: #0284c7;
            --secondary-hover: #0369a1;
            --dark-bg: #090e17;
            --card-bg: rgba(18, 26, 43, 0.75);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --border: rgba(255, 255, 255, 0.1);
            --gold: #f59e0b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--dark-bg);
            color: var(--text-main);
            overflow-x: hidden;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(249, 115, 22, 0.12), transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(2, 132, 199, 0.12), transparent 40%);
            background-attachment: fixed;
        }

        /* Top Bar */
        .top-bar {
            background: rgba(15, 23, 42, 0.95);
            border-bottom: 1px solid var(--border);
            padding: 8px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.82rem;
            color: var(--text-muted);
            flex-wrap: wrap;
            gap: 10px;
        }
        .top-bar-left, .top-bar-right {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
        }
        .top-bar a {
            color: var(--text-muted);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: color 0.2s;
        }
        .top-bar a:hover {
            color: var(--primary);
        }
        .reg-badge {
            background: rgba(249, 115, 22, 0.15);
            color: var(--primary);
            padding: 2px 8px;
            border-radius: 4px;
            font-weight: 700;
            border: 1px solid rgba(249, 115, 22, 0.3);
            font-size: 0.76rem;
        }

        /* Main Navigation */
        .navbar {
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(16px);
            position: sticky;
            top: 0;
            z-index: 999;
            border-bottom: 1px solid var(--border);
            padding: 14px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
        }
        .brand-logo {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            border: 2px solid var(--primary);
            box-shadow: 0 0 15px rgba(249, 115, 22, 0.35);
            object-fit: cover;
        }
        .brand-text h1 {
            font-family: 'Cinzel', serif;
            font-size: 1.25rem;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: 0.5px;
            line-height: 1.1;
        }
        .brand-text p {
            font-size: 0.75rem;
            color: var(--primary);
            font-weight: 600;
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 24px;
            list-style: none;
        }
        .nav-links a {
            color: #e2e8f0;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .nav-links a:hover {
            color: var(--primary);
        }
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .btn {
            padding: 9px 18px;
            border-radius: 10px;
            font-size: 0.88rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
            cursor: pointer;
            border: none;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-hover));
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(249, 115, 22, 0.3);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(249, 115, 22, 0.45);
        }
        .btn-outline {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border);
            color: #ffffff;
        }
        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.12);
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero-section {
            padding: 70px 5% 50px;
            text-align: center;
            position: relative;
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(249, 115, 22, 0.12);
            color: var(--primary);
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            border: 1px solid rgba(249, 115, 22, 0.3);
            margin-bottom: 22px;
        }
        .hero-title {
            font-family: 'Cinzel', serif;
            font-size: 3rem;
            font-weight: 900;
            color: #ffffff;
            line-height: 1.2;
            max-width: 950px;
            margin: 0 auto 16px;
        }
        .hero-title span {
            background: linear-gradient(90deg, #f97316, #38bdf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-trilingual {
            font-size: 1.05rem;
            color: #cbd5e1;
            margin-bottom: 12px;
            font-weight: 500;
        }
        .hero-motto {
            font-size: 1.25rem;
            color: var(--gold);
            font-style: italic;
            font-weight: 700;
            margin-bottom: 35px;
        }
        .hero-cta {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 50px;
        }
        .hero-cta .btn {
            padding: 14px 28px;
            font-size: 1rem;
            border-radius: 12px;
        }

        /* Live Verification Search Widget */
        .verify-widget-container {
            max-width: 780px;
            margin: 0 auto 60px;
            background: var(--card-bg);
            border: 1px solid rgba(249, 115, 22, 0.35);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5), 0 0 25px rgba(249, 115, 22, 0.15);
            backdrop-filter: blur(14px);
            text-align: left;
        }
        .widget-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
            flex-wrap: wrap;
            gap: 10px;
        }
        .widget-header h3 {
            font-size: 1.25rem;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .widget-header h3 i {
            color: var(--primary);
            font-size: 1.5rem;
        }
        .search-input-wrap {
            display: flex;
            gap: 10px;
            position: relative;
        }
        .search-input-wrap input {
            flex: 1;
            padding: 14px 20px 14px 44px;
            background: rgba(15, 23, 42, 0.85);
            border: 1px solid var(--border);
            border-radius: 12px;
            color: #fff;
            font-size: 0.95rem;
            outline: none;
            transition: all 0.2s;
        }
        .search-input-wrap input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.2);
        }
        .search-icon-inside {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 1.2rem;
        }
        .verify-result-box {
            margin-top: 20px;
            display: none;
        }

        /* Pillars / Missions */
        .section-header {
            text-align: center;
            margin-bottom: 45px;
        }
        .section-badge {
            color: var(--primary);
            font-size: 0.82rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 8px;
            display: inline-block;
        }
        .section-title {
            font-family: 'Cinzel', serif;
            font-size: 2.1rem;
            color: #ffffff;
            margin-bottom: 10px;
        }
        .section-subtitle {
            color: var(--text-muted);
            font-size: 0.95rem;
            max-width: 650px;
            margin: 0 auto;
            line-height: 1.5;
        }

        .pillars-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 25px;
            padding: 0 5%;
            margin-bottom: 80px;
        }
        .pillar-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 30px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .pillar-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--primary);
            opacity: 0;
            transition: opacity 0.3s;
        }
        .pillar-card:hover {
            transform: translateY(-5px);
            border-color: rgba(249, 115, 22, 0.4);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
        }
        .pillar-card:hover::before {
            opacity: 1;
        }
        .pillar-icon {
            width: 55px;
            height: 55px;
            background: rgba(249, 115, 22, 0.15);
            color: var(--primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 20px;
        }
        .pillar-card h4 {
            font-size: 1.2rem;
            color: #ffffff;
            margin-bottom: 10px;
        }
        .pillar-card p {
            color: var(--text-muted);
            font-size: 0.9rem;
            line-height: 1.55;
        }

        /* Stats Bar */
        .stats-bar {
            background: rgba(15, 23, 42, 0.7);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            padding: 45px 5%;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            text-align: center;
            margin-bottom: 80px;
        }
        .stat-item h3 {
            font-family: 'Outfit', sans-serif;
            font-size: 2.8rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 5px;
        }
        .stat-item p {
            font-size: 0.95rem;
            color: #cbd5e1;
            font-weight: 500;
        }

        /* ID Card System Showcase */
        .id-showcase-section {
            padding: 0 5% 80px;
        }
        .id-showcase-card {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8), rgba(15, 23, 42, 0.9));
            border: 1px solid rgba(249, 115, 22, 0.3);
            border-radius: 24px;
            padding: 50px 40px;
            display: flex;
            align-items: center;
            gap: 50px;
            flex-wrap: wrap;
        }
        .id-showcase-text {
            flex: 1;
            min-width: 300px;
        }
        .id-showcase-text h3 {
            font-family: 'Cinzel', serif;
            font-size: 2rem;
            color: #ffffff;
            margin-bottom: 15px;
        }
        .id-showcase-text p {
            color: var(--text-muted);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 25px;
        }
        .id-showcase-img-wrap {
            flex: 1;
            min-width: 300px;
            display: flex;
            justify-content: center;
        }
        .id-showcase-img {
            max-width: 100%;
            height: auto;
            border-radius: 16px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.6);
            border: 2px solid rgba(249, 115, 22, 0.4);
        }

        /* About & Leadership */
        .about-section {
            padding: 0 5% 80px;
        }
        .about-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
        }
        .about-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 35px;
        }
        .about-card h3 {
            font-family: 'Cinzel', serif;
            font-size: 1.4rem;
            color: #fff;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .about-card h3 i {
            color: var(--primary);
        }
        .about-card p {
            color: var(--text-muted);
            font-size: 0.92rem;
            line-height: 1.6;
            margin-bottom: 14px;
        }

        /* Contact & Office Section */
        .contact-section {
            padding: 0 5% 80px;
        }
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
        }
        .contact-info-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 35px;
        }
        .contact-item {
            display: flex;
            gap: 16px;
            margin-bottom: 22px;
            align-items: flex-start;
        }
        .contact-icon {
            width: 46px;
            height: 46px;
            background: rgba(2, 132, 199, 0.15);
            color: var(--secondary);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }
        .contact-text h5 {
            font-size: 0.95rem;
            color: #ffffff;
            margin-bottom: 4px;
        }
        .contact-text p, .contact-text a {
            color: var(--text-muted);
            font-size: 0.88rem;
            text-decoration: none;
            line-height: 1.4;
        }
        .contact-text a:hover {
            color: var(--primary);
        }

        /* Footer */
        footer {
            background: #06090e;
            border-top: 1px solid var(--border);
            padding: 40px 5% 25px;
            font-size: 0.88rem;
            color: var(--text-muted);
        }
        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            padding-bottom: 25px;
        }
        .footer-copy {
            text-align: center;
            font-size: 0.8rem;
        }

        /* Mobile Navigation Toggle Button */
        .mobile-toggle-btn {
            display: none;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid var(--border);
            border-radius: 12px;
            font-size: 1.6rem;
            color: #ffffff;
            cursor: pointer;
            transition: all 0.2s;
        }
        .mobile-toggle-btn:active {
            transform: scale(0.92);
            background: rgba(249, 115, 22, 0.2);
        }

        /* Mobile Bottom App Bar */
        .mobile-bottom-nav {
            display: none;
        }

        @media (max-width: 768px) {
            body {
                padding-bottom: 74px;
            }
            .mobile-bottom-nav {
                display: flex;
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                height: 64px;
                background: rgba(9, 14, 23, 0.95);
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                border-top: 1px solid rgba(255, 255, 255, 0.1);
                z-index: 1000;
                align-items: center;
                justify-content: space-around;
                box-shadow: 0 -8px 25px rgba(0, 0, 0, 0.6);
            }
            .mobile-bottom-nav a {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                color: #94a3b8;
                text-decoration: none;
                font-size: 0.68rem;
                font-weight: 600;
                gap: 4px;
                flex: 1;
                height: 100%;
                transition: color 0.15s, transform 0.15s;
            }
            .mobile-bottom-nav a i {
                font-size: 1.4rem;
            }
            .mobile-bottom-nav a:active, .mobile-bottom-nav a.active {
                color: var(--primary);
                transform: scale(1.08);
            }
            .top-bar {
                padding: 6px 4%;
                font-size: 0.74rem;
            }
            .top-bar-right {
                display: none;
            }
            .top-bar-left {
                gap: 10px;
                justify-content: space-between;
                width: 100%;
            }
            .top-bar-left span:nth-child(3) {
                display: none;
            }
            .navbar {
                padding: 12px 4%;
                justify-content: space-between;
                position: relative;
            }
            .brand-logo {
                width: 40px;
                height: 40px;
            }
            .brand-text h1 {
                font-size: 1.05rem;
            }
            .brand-text p {
                font-size: 0.65rem;
            }
            .mobile-toggle-btn {
                display: flex;
            }
            .nav-links {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: rgba(9, 14, 23, 0.98);
                backdrop-filter: blur(25px);
                -webkit-backdrop-filter: blur(25px);
                border-bottom: 1px solid var(--border);
                flex-direction: column;
                padding: 15px 4%;
                gap: 8px;
                box-shadow: 0 15px 30px rgba(0, 0, 0, 0.7);
            }
            .nav-links.show {
                display: flex;
            }
            .nav-links li a {
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 12px 14px;
                background: rgba(255, 255, 255, 0.04);
                border-radius: 10px;
                font-size: 0.95rem;
            }
            .hero-section {
                padding: 40px 4% 30px;
            }
            .hero-badge {
                font-size: 0.74rem;
                padding: 5px 12px;
            }
            .hero-title {
                font-size: 1.65rem;
                line-height: 1.25;
            }
            .hero-trilingual {
                font-size: 0.8rem;
                line-height: 1.4;
            }
            .hero-motto {
                font-size: 0.9rem;
                padding: 5px 12px;
                margin-bottom: 25px;
            }
            .verify-widget-container {
                padding: 20px 14px;
                border-radius: 18px;
            }
            .widget-header h3 {
                font-size: 1.1rem;
            }
            .search-input-wrap {
                flex-direction: column;
                background: transparent;
                border: none;
                padding: 0;
                gap: 10px;
            }
            .search-input-wrap input {
                background: rgba(15, 23, 42, 0.9);
                border: 1px solid var(--border);
                border-radius: 12px;
                padding: 14px 14px 14px 42px;
                width: 100%;
                font-size: 0.95rem;
            }
            .search-input-wrap .search-icon-inside {
                top: 15px;
                left: 14px;
            }
            .search-input-wrap .btn-primary {
                width: 100%;
                padding: 13px;
                border-radius: 12px;
                font-size: 0.95rem;
                justify-content: center;
            }
            .stats-bar {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
                padding: 16px 12px;
                margin: 25px 4%;
                border-radius: 18px;
            }
            .stat-item h3 {
                font-size: 1.75rem;
            }
            .stat-item p {
                font-size: 0.72rem;
            }
            .pillars-grid {
                grid-template-columns: 1fr;
                gap: 14px;
            }
            .pillar-card {
                padding: 24px 20px;
                border-radius: 18px;
            }
            .about-wrapper, .contact-wrapper {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            .contact-form-card, .contact-info-card {
                padding: 24px 16px;
                border-radius: 18px;
            }
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
            .footer-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
            }
            .events-grid, .patrons-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Religious Patrons & Interfaith Banner */
        .patrons-section {
            padding: 70px 5%;
            max-width: 1200px;
            margin: 0 auto;
        }
        .patrons-banner {
            background: linear-gradient(135deg, rgba(249, 115, 22, 0.12), rgba(2, 132, 199, 0.12));
            border: 1px solid rgba(249, 115, 22, 0.25);
            border-radius: 24px;
            padding: 40px 36px;
            text-align: center;
            margin-bottom: 35px;
            backdrop-filter: blur(12px);
        }
        .patrons-banner h3 {
            font-family: 'Cinzel', serif;
            font-size: 1.65rem;
            color: #fff;
            margin-bottom: 14px;
        }
        .patrons-banner p {
            color: var(--text-muted);
            max-width: 820px;
            margin: 0 auto;
            line-height: 1.75;
            font-size: 0.96rem;
        }
        .patrons-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .leader-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 24px 20px;
            text-align: center;
            transition: transform 0.25s, border-color 0.25s;
        }
        .leader-card:hover {
            transform: translateY(-4px);
            border-color: rgba(249, 115, 22, 0.45);
        }
        .leader-icon {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: rgba(249, 115, 22, 0.15);
            color: var(--primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 14px;
        }
        .leader-card h4 {
            color: #fff;
            font-size: 1.05rem;
            margin-bottom: 6px;
        }
        .leader-card span {
            display: block;
            color: var(--primary);
            font-size: 0.82rem;
            font-weight: 600;
        }

        /* Events & Initiatives */
        .events-section {
            padding: 70px 5%;
            max-width: 1200px;
            margin: 0 auto;
        }
        .events-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 22px;
        }
        .event-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 26px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.25s, border-color 0.25s, box-shadow 0.25s;
        }
        .event-card:hover {
            transform: translateY(-5px);
            border-color: rgba(2, 132, 199, 0.5);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
        }
        .event-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
            font-size: 0.78rem;
        }
        .event-tag {
            background: rgba(2, 132, 199, 0.18);
            color: #38bdf8;
            padding: 4px 10px;
            border-radius: 999px;
            font-weight: 600;
        }
        .event-date {
            color: var(--text-muted);
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .event-card h4 {
            color: #fff;
            font-size: 1.1rem;
            line-height: 1.4;
            margin-bottom: 10px;
        }
        .event-card p {
            color: var(--text-muted);
            font-size: 0.88rem;
            line-height: 1.65;
        }
    </style>
</head>
<body>

    <!-- 1. Top Bar -->
    <div class="top-bar">
        <div class="top-bar-left">
            <span><i class='bx bxs-check-shield' style="color: #10b981;"></i> Regd. No: <strong class="reg-badge">G A 00263759</strong></span>
            <span><i class='bx bx-phone'></i> Hotline: <a href="tel:+94702340424">+94 70 234 0424</a></span>
            <span><i class='bx bx-envelope'></i> <a href="mailto:hrolankaorganization@gmail.com">hrolankaorganization@gmail.com</a></span>
        </div>
        <div class="top-bar-right">
            <span>Official NGO Portal • Sri Lanka</span>
            <span style="color: var(--primary);">Since 2001</span>
        </div>
    </div>

    <!-- 2. Main Navigation -->
    <nav class="navbar">
        <a href="index.php" class="brand-wrap">
            <img src="assets/images/logo.jpg" class="brand-logo" alt="IHROL Logo">
            <div class="brand-text">
                <h1>IHROL LANKA</h1>
                <p>Human Rights Organization</p>
            </div>
        </a>

        <ul class="nav-links">
            <li><a href="#home"><i class='bx bx-home'></i> Home</a></li>
            <li><a href="#verifySection"><i class='bx bx-check-shield'></i> Verify Member</a></li>
            <li><a href="#pillars"><i class='bx bx-compass'></i> Mission</a></li>
            <li><a href="#events"><i class='bx bx-calendar-event'></i> Events</a></li>
            <li><a href="#about"><i class='bx bx-info-circle'></i> About</a></li>
            <li><a href="#contact"><i class='bx bx-envelope'></i> Contact</a></li>
        </ul>

        <button class="mobile-toggle-btn" id="mobileToggleBtn" aria-label="Toggle Menu">
            <i class='bx bx-menu'></i>
        </button>
    </nav>

    <!-- 3. Hero Section -->
    <section class="hero-section" id="home">
        <div class="hero-badge">
            <i class='bx bx-award'></i> Non-Governmental Human Rights Organization • Since 2001
        </div>
        <h1 class="hero-title">
            International Human Rights Organization Lanka (IHROL)
        </h1>
        <p class="hero-trilingual">
            මානව හිමිකම් සංවිධානය ලංකා &nbsp;•&nbsp; மனித உரிமைகள் அமைப்பு இலங்கை
        </p>
        <div class="hero-motto">
            "Respect Rights Womb To Tomb"
        </div>

        <!-- 4. Live Verification Widget -->
        <div class="verify-widget-container" id="verifySection">
            <div class="widget-header">
                <h3><i class='bx bxs-shield-check'></i> Instant Member & Director Verification</h3>
                <span style="font-size: 0.8rem; color: var(--text-muted);">Real-Time Official Check</span>
            </div>
            <p style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 14px;">
                Enter a Reference Number (e.g. <code>HROL/01/12/0043</code>), NIC Number, or Name to verify credentials:
            </p>
            <div class="search-input-wrap">
                <i class='bx bx-search search-icon-inside'></i>
                <input type="text" id="widgetSearchInput" placeholder="Type Reference No, NIC, or Official Name...">
                <button type="button" class="btn btn-primary" id="widgetSearchBtn">
                    Verify
                </button>
            </div>
            <div class="verify-result-box" id="widgetResultBox">
                <!-- Live Search Result populated by JS -->
            </div>
        </div>
    </section>

    <!-- 5. Key Statistics -->
    <div class="stats-bar">
        <div class="stat-item">
            <h3>25+</h3>
            <p>Years of Service (Since 2001)</p>
        </div>
        <div class="stat-item">
            <h3>25</h3>
            <p>Districts Covered Islandwide</p>
        </div>
        <div class="stat-item">
            <h3><?php echo $memberCount; ?>+</h3>
            <p>Verified Directors & Officials</p>
        </div>
        <div class="stat-item">
            <h3>100%</h3>
            <p>Commitment to Justice & Equality</p>
        </div>
    </div>

    <!-- 6. Strategic Pillars / Missions -->
    <section id="pillars">
        <div class="section-header">
            <span class="section-badge">OUR DEDICATION</span>
            <h2 class="section-title">Core Pillars of Action</h2>
            <p class="section-subtitle">
                Upholding the Universal Declaration of Human Rights and safeguarding the liberties of all citizens across Sri Lanka without distinction.
            </p>
        </div>

        <div class="pillars-grid">
            <div class="pillar-card">
                <div class="pillar-icon"><i class='bx bx-scale'></i></div>
                <h4>Legal Aid & Advocacy</h4>
                <p>Providing guidance, counseling, and legal support to victims of injustice, abuse of authority, and civil rights violations.</p>
            </div>
            <div class="pillar-card">
                <div class="pillar-icon"><i class='bx bx-shield-quarter'></i></div>
                <h4>Protection of Civil Liberties</h4>
                <p>Defending freedom of expression, peaceful assembly, individual dignity, and democratic rights guaranteed by law.</p>
            </div>
            <div class="pillar-card">
                <div class="pillar-icon"><i class='bx bx-heart'></i></div>
                <h4>Humanitarian Relief</h4>
                <p>Reaching underprivileged communities, disaster victims, and marginalized groups with compassionate welfare initiatives.</p>
            </div>
            <div class="pillar-card">
                <div class="pillar-icon"><i class='bx bx-group'></i></div>
                <h4>Anti-Discrimination & Equality</h4>
                <p>Combating prejudices based on ethnicity, religion, caste, gender, and social status to promote unity and mutual respect.</p>
            </div>
            <div class="pillar-card">
                <div class="pillar-icon"><i class='bx bx-female'></i></div>
                <h4>Women & Child Rights</h4>
                <p>Preventing domestic violence, protecting children's right to education and safety, and empowering women leaders.</p>
            </div>
            <div class="pillar-card">
                <div class="pillar-icon"><i class='bx bx-conversation'></i></div>
                <h4>Peace & Dispute Mediation</h4>
                <p>Acting as trusted regional mediators to resolve civil disputes, community tensions, and social conflicts peacefully.</p>
            </div>
        </div>
    </section>

    <!-- 7. ID Card System Showcase (Hidden) -->
    <!--
    <section class="id-showcase-section" id="idCards">
        <div class="id-showcase-card">
            <div class="id-showcase-text">
                <span class="section-badge">SECURITY & AUTHENTICATION</span>
                <h3>Secured QR-Verified ID Card System</h3>
                <p>
                    Every active director, coordinator, and member of IHROL is issued a standardized, tamper-evident identification card featuring a cryptographically linked QR code. Scanning the card opens their live digital verification credential on this official portal.
                </p>
                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                    <a href="id_card.php" class="btn btn-primary">
                        <i class='bx bx-id-card'></i> Explore ID Generator
                    </a>
                    <a href="dashboard.php" class="btn btn-outline">
                        <i class='bx bx-upload'></i> Upload Template
                    </a>
                </div>
            </div>
            <div class="id-showcase-img-wrap">
                <img src="assets/images/canva_front_template.jpg" class="id-showcase-img" alt="Official ID Card Template">
            </div>
        </div>
    </section>
    -->

    <!-- 7. Religious Patrons & Leadership -->
    <section class="patrons-section" id="patrons">
        <div class="patrons-banner">
            <span class="section-badge" style="margin-bottom: 12px; display: inline-block;">INTERFAITH HARMONY & GUIDANCE</span>
            <h3>Welcome, Esteemed Religious Patrons</h3>
            <p>
                At Human Rights Organization Lanka, we deeply value the moral guidance and compassion of religious leaders in fostering peace and justice. Your unwavering commitment to upholding human dignity inspires our mission to protect the rights and freedoms of every individual, regardless of faith or background. Together, we strive to build a harmonious society grounded in mutual respect, love, and understanding.
            </p>
        </div>

        <div class="patrons-grid">
            <div class="leader-card">
                <div class="leader-icon"><i class='bx bx-crown'></i></div>
                <h4>Dr. M.N.M Azeem</h4>
                <span>Chairman • HROL</span>
            </div>
            <div class="leader-card">
                <div class="leader-icon"><i class='bx bx-user-pin'></i></div>
                <h4>Most Rev. Mathurata Dhammalankara Thero</h4>
                <span>Chief Administration Director</span>
            </div>
            <div class="leader-card">
                <div class="leader-icon"><i class='bx bx-shield-alt-2'></i></div>
                <h4>Honorable Sardar Ali</h4>
                <span>Director • Interfaith & Reconciliation</span>
            </div>
            <div class="leader-card">
                <div class="leader-icon"><i class='bx bx-sun'></i></div>
                <h4>R. Rajkumar Gurukkal</h4>
                <span>Hindu Priest & Regional Administrator</span>
            </div>
        </div>
    </section>

    <!-- 8. Recent Events & Community Initiatives -->
    <section class="events-section" id="events">
        <div class="section-header">
            <span class="section-badge">NEWS & INITIATIVES</span>
            <h2 class="section-title">Events & Community Outreach</h2>
            <p class="section-subtitle">
                Highlights from our national conferences, humanitarian programs, and interfaith reconciliation initiatives across Sri Lanka.
            </p>
        </div>

        <div class="events-grid">
            <div class="event-card">
                <div>
                    <div class="event-meta">
                        <span class="event-tag">Conference</span>
                        <span class="event-date"><i class='bx bx-calendar'></i> 2025</span>
                    </div>
                    <h4>Human Rights Conference & Excellence Award Ceremony 2025</h4>
                    <p>Bringing together human rights defenders, religious leaders, and international delegates to honor excellence in civil advocacy and humanitarian service.</p>
                </div>
            </div>

            <div class="event-card">
                <div>
                    <div class="event-meta">
                        <span class="event-tag">Interfaith</span>
                        <span class="event-date"><i class='bx bx-calendar'></i> Sep 6, 2025</span>
                    </div>
                    <h4>Prophet Mohamed (SallAllahu Alaihi Wasallam) Birthday Celebration</h4>
                    <p>In collaboration with the Dr. Niyas Moulavi Foundation, HROL hosted a special gathering honoring the message of mercy, justice, and human dignity.</p>
                </div>
            </div>

            <div class="event-card">
                <div>
                    <div class="event-meta">
                        <span class="event-tag">Anniversary</span>
                        <span class="event-date"><i class='bx bx-calendar'></i> Annual</span>
                    </div>
                    <h4>International Human Rights Day & 17th Anniversary of HROL</h4>
                    <p>Commemorating our 17th anniversary with blessings from religious leaders and international delegates, reaffirming our motto: "Respect Rights Womb to Tomb."</p>
                </div>
            </div>

            <div class="event-card">
                <div>
                    <div class="event-meta">
                        <span class="event-tag">Global Initiative</span>
                        <span class="event-date"><i class='bx bx-calendar'></i> Jun 25, 2024</span>
                    </div>
                    <h4>International Departed Souls Day Grand Launching</h4>
                    <p>Dedicated to protecting human rights from the womb to the tomb and reserving a day of remembrance and dignity for all departed souls.</p>
                </div>
            </div>

            <div class="event-card">
                <div>
                    <div class="event-meta">
                        <span class="event-tag">Welfare</span>
                        <span class="event-date"><i class='bx bx-calendar'></i> 2024</span>
                    </div>
                    <h4>Back to School Program & Jaffna Christmas Outreach</h4>
                    <p>Supporting low-income children with school supplies alongside the Young Women's Muslim Association, and spreading joy during Christmas celebrations in Jaffna.</p>
                </div>
            </div>

            <div class="event-card">
                <div>
                    <div class="event-meta">
                        <span class="event-tag">Reconciliation</span>
                        <span class="event-date"><i class='bx bx-calendar'></i> 2024</span>
                    </div>
                    <h4>Religious Reconciliation & Sacred Worship Programs</h4>
                    <p>Facilitating religious reconciliation with Sri Lankaramaya Temple & Pancham Dham Organization, and hosting Indian delegates at Sri Dalada Palace, Sri Ponnambala Vaneswarar Temple, and Bhadra Kali Amman Temple.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. About & Leadership -->
    <section class="about-section" id="about">
        <div class="section-header">
            <span class="section-badge">WHO WE ARE</span>
            <h2 class="section-title">About IHROL Lanka</h2>
            <p class="section-subtitle">
                Human Rights Organization Lanka (HROL) is dedicated to promoting and protecting human rights in Sri Lanka—ensuring justice, dignity, and equality for all, advocating for vulnerable communities, providing legal support, and raising awareness.
            </p>
        </div>

        <div class="about-grid">
            <div class="about-card">
                <h3><i class='bx bx-history'></i> Founded in 2001</h3>
                <p>
                    International Human Rights Organization Lanka was established with a singular vision: to be the voice of the voiceless and ensure that every human being is treated with respect and justice from birth until departure.
                </p>
                <p>
                    Over 25 years of independent civil service, IHROL has built active district leadership networks spanning Colombo, Rathnapura, Kurunegala, Akkaraipattu, Pottuvil, Gampaha, Kandy, and beyond.
                </p>
            </div>
            <div class="about-card">
                <h3><i class='bx bx-user-pin'></i> Authorized Leadership</h3>
                <p>
                    <strong>Ven. Mathurata Dhamalankara</strong><br>
                    <span style="color: var(--primary); font-size: 0.85rem;">Chief Administration Director HROL</span>
                </p>
                <p style="margin-top: 10px;">
                    Our executive council and district directors work under strict accountability guidelines, ensuring all field representations adhere to the highest ethical and human rights standards.
                </p>
            </div>
            <div class="about-card">
                <h3><i class='bx bx-check-double'></i> Official Recognition</h3>
                <p>
                    <strong>Registration Number:</strong> G A 00263759<br>
                    <strong>Motto:</strong> "Respect Rights Womb To Tomb"<br>
                    <strong>Jurisdiction:</strong> Democratic Socialist Republic of Sri Lanka
                </p>
                <p style="margin-top: 10px;">
                    Citizens and government authorities may verify any cardholder at any time through our real-time verification system.
                </p>
            </div>
        </div>
    </section>

    <!-- 9. Contact & Head Office -->
    <section class="contact-section" id="contact">
        <div class="section-header">
            <span class="section-badge">COMMUNICATION</span>
            <h2 class="section-title">Contact & Head Office</h2>
            <p class="section-subtitle">Reach out for human rights assistance, membership inquiries, or official verifications.</p>
        </div>

        <div class="contact-grid">
            <div class="contact-info-card">
                <div class="contact-item">
                    <div class="contact-icon"><i class='bx bx-map-pin'></i></div>
                    <div class="contact-text">
                        <h5>Head Office Address</h5>
                        <p>No. 741/B, Lankaramaya, Sirimawo Bandaranayaka Mawatha, Grandpass, Colombo 14, Sri Lanka.</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon"><i class='bx bx-phone-call'></i></div>
                    <div class="contact-text">
                        <h5>Telephone Contacts</h5>
                        <p>+94 712 001527 / +94 11 2321425</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon" style="background: rgba(249, 115, 22, 0.15); color: var(--primary);"><i class='bx bx-support'></i></div>
                    <div class="contact-text">
                        <h5>24/7 Hotline</h5>
                        <p><a href="tel:+94702340424" style="color: var(--primary); font-weight: 700;">+94 70 234 0424</a></p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon"><i class='bx bx-envelope'></i></div>
                    <div class="contact-text">
                        <h5>Official Email</h5>
                        <p><a href="mailto:hrolankaorganization@gmail.com">hrolankaorganization@gmail.com</a></p>
                    </div>
                </div>
            </div>

            <!-- Inquiry Box -->
            <div class="contact-info-card">
                <h4 style="margin-bottom: 15px; font-size: 1.15rem; color: #fff;"><i class='bx bx-paper-plane' style="color: var(--primary);"></i> Send an Official Message</h4>
                <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 20px;">
                    For urgent human rights violations or official communications, submit your details below:
                </p>
                <form onsubmit="alert('Thank you for reaching out to IHROL Lanka. Our administrative desk will review your inquiry promptly.'); this.reset(); return false;">
                    <div style="margin-bottom: 12px;">
                        <input type="text" placeholder="Your Full Name" required style="width: 100%; padding: 12px; background: rgba(15,23,42,0.7); border: 1px solid var(--border); border-radius: 8px; color: #fff; font-size: 0.9rem;">
                    </div>
                    <div style="margin-bottom: 12px;">
                        <input type="tel" placeholder="Contact Mobile Number" required style="width: 100%; padding: 12px; background: rgba(15,23,42,0.7); border: 1px solid var(--border); border-radius: 8px; color: #fff; font-size: 0.9rem;">
                    </div>
                    <div style="margin-bottom: 16px;">
                        <textarea rows="3" placeholder="Brief Details of Inquiry / Complaint" required style="width: 100%; padding: 12px; background: rgba(15,23,42,0.7); border: 1px solid var(--border); border-radius: 8px; color: #fff; font-size: 0.9rem;"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                        <i class='bx bx-send'></i> Submit Inquiry
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- 10. Footer -->
    <footer>
        <div class="footer-content">
            <div style="display: flex; align-items: center; gap: 12px;">
                <img src="assets/images/logo.jpg" style="width: 44px; height: 44px; border-radius: 50%;" alt="IHROL">
                <div>
                    <h4 style="color: #fff; font-size: 1.05rem;">IHROL - Human Rights Organization Lanka</h4>
                    <p style="font-size: 0.8rem; color: var(--primary);">Regd. No. G A 00263759 • "Respect Rights Womb To Tomb"</p>
                </div>
            </div>

            <div style="display: flex; gap: 16px; flex-wrap: wrap;">
                <a href="#home" style="color: var(--text-muted); text-decoration: none;">Home</a>
                <a href="#verifySection" style="color: var(--text-muted); text-decoration: none;">Verify Member</a>
                <a href="#pillars" style="color: var(--text-muted); text-decoration: none;">Mission</a>
                <a href="#about" style="color: var(--text-muted); text-decoration: none;">About</a>
                <a href="#contact" style="color: var(--text-muted); text-decoration: none;">Contact Us</a>
                <a href="login.php" style="color: var(--text-muted); text-decoration: none; opacity: 0.5; display: inline-flex; align-items: center; gap: 4px;"><i class='bx bxs-lock-alt'></i> Staff Portal</a>
            </div>
        </div>
        <div class="footer-copy">
            © <?php echo date('Y'); ?> International Human Rights Organization Lanka (IHROL). All rights reserved.
        </div>
    </footer>

    <!-- Mobile App Bottom Navigation Bar -->
    <div class="mobile-bottom-nav">
        <a href="#home" class="active">
            <i class='bx bx-home'></i>
            <span>Home</span>
        </a>
        <a href="#verifySection">
            <i class='bx bx-check-shield'></i>
            <span>Verify</span>
        </a>
        <a href="#pillars">
            <i class='bx bx-compass'></i>
            <span>Mission</span>
        </a>
        <a href="#about">
            <i class='bx bx-info-circle'></i>
            <span>About</span>
        </a>
        <a href="#contact">
            <i class='bx bx-phone'></i>
            <span>Contact</span>
        </a>
    </div>

    <!-- Instant Search & Mobile Nav Script -->
    <script>
        // Mobile Navigation Toggle
        const mobileToggleBtn = document.getElementById('mobileToggleBtn');
        const navLinks = document.querySelector('.nav-links');
        if (mobileToggleBtn && navLinks) {
            mobileToggleBtn.addEventListener('click', () => {
                navLinks.classList.toggle('show');
                const isOpen = navLinks.classList.contains('show');
                mobileToggleBtn.innerHTML = isOpen ? "<i class='bx bx-x'></i>" : "<i class='bx bx-menu'></i>";
            });

            // Close menu on link click
            navLinks.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => {
                    navLinks.classList.remove('show');
                    mobileToggleBtn.innerHTML = "<i class='bx bx-menu'></i>";
                });
            });
        }
        const widgetSearchInput = document.getElementById('widgetSearchInput');
        const widgetSearchBtn = document.getElementById('widgetSearchBtn');
        const widgetResultBox = document.getElementById('widgetResultBox');

        async function doSearch() {
            const query = widgetSearchInput.value.trim();
            if (!query) {
                widgetResultBox.style.display = 'none';
                return;
            }

            widgetResultBox.style.display = 'block';
            widgetResultBox.innerHTML = `
                <div style="padding: 15px; text-align: center; color: var(--text-muted);">
                    <i class='bx bx-loader-alt bx-spin' style="font-size: 1.5rem; color: var(--primary);"></i>
                    <div>Searching official registry...</div>
                </div>`;

            try {
                const response = await fetch(`api/get_members.php?search=${encodeURIComponent(query)}&limit=3`);
                const res = await response.json();

                if (res.success && res.data.length > 0) {
                    let html = `<div style="background: rgba(15,23,42,0.9); border-radius: 12px; padding: 14px; border: 1px solid rgba(16,185,129,0.3);">`;
                    res.data.forEach(m => {
                        const avatar = m.photo ? m.photo : `https://ui-avatars.com/api/?name=${encodeURIComponent(m.full_name)}&size=80&background=0284c7&color=fff`;
                        html += `
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.08); flex-wrap: wrap;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <img src="${avatar}" style="width: 44px; height: 50px; border-radius: 6px; object-fit: cover; border: 1px solid var(--border);" alt="Photo">
                                    <div>
                                        <div style="font-weight: 700; color: #fff; font-size: 1rem;">${m.full_name}</div>
                                        <div style="color: var(--primary); font-size: 0.82rem; font-weight: 500;">${m.status || 'Member'}</div>
                                        <div style="font-size: 0.75rem; color: var(--text-muted); font-family: monospace;">Ref: ${m.ref_no || '-'} | NIC: ${m.nic_no || '-'}</div>
                                    </div>
                                </div>
                                <div>
                                    <a href="verify.php?id=${m.id}" target="_blank" class="btn btn-primary" style="padding: 7px 16px; font-size: 0.85rem;">
                                        <i class='bx bxs-check-shield'></i> View Profile
                                    </a>
                                </div>
                            </div>`;
                    });
                    html += `</div>`;
                    widgetResultBox.innerHTML = html;
                } else {
                    widgetResultBox.innerHTML = `
                        <div style="background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3); border-radius: 10px; padding: 14px; text-align: center; color: #fca5a5; font-size: 0.9rem;">
                            <i class='bx bx-error-circle'></i> No official member found matching "<strong>${query}</strong>". Please verify the Reference Number or NIC.
                        </div>`;
                }
            } catch (err) {
                console.error(err);
                widgetResultBox.innerHTML = `<div style="color: #ef4444; text-align: center; padding: 10px;">Error performing verification search.</div>`;
            }
        }

        widgetSearchBtn.addEventListener('click', doSearch);
        widgetSearchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') doSearch();
        });
    </script>
</body>
</html>
