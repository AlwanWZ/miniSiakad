<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All University - Excellence in Academic Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #FFFFFF;
            color: #0f172a;
            overflow-x: hidden;
        }

        /* Floating Header */
        .floating-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transform: translateY(-100%);
            transition: transform 0.3s ease;
        }

        .floating-header.visible {
            transform: translateY(0);
        }

        .floating-header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .floating-header-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
        }

        .floating-header-title {
            font-size: 18px;
            font-weight: 600;
            color: #0f172a;
        }

        .floating-login-button {
            background-color: #0f172a;
            color: white;
            padding: 10px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .floating-login-button:hover {
            background-color: #1e293b;
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
            padding: 80px 24px 60px;
            position: relative;
            overflow: hidden;
            opacity: 0;
            animation: fadeIn 0.8s ease forwards;
        }

        @keyframes fadeIn {
            to { opacity: 1; }
        }

        .hero-pattern {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            opacity: 0.05;
            background-image: 
                repeating-linear-gradient(45deg, transparent, transparent 35px, rgba(255,255,255,.1) 35px, rgba(255,255,255,.1) 70px);
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background-color: rgba(255, 255, 255, 0.1);
            padding: 8px 16px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 32px;
            font-size: 11px;
            color: white;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        .university-logo {
            margin-bottom: 32px;
        }

        .logo-circle {
            width: 80px;
            height: 80px;
            border-radius: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            font-size: 36px;
            color: white;
        }

        .university-name {
            font-size: 28px;
            font-weight: 700;
            color: white;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }

        .university-tagline {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.7);
            letter-spacing: 1px;
        }

        .hero-title {
            font-size: 36px;
            font-weight: 700;
            color: white;
            margin-bottom: 16px;
            line-height: 1.2;
        }

        .hero-title-gradient {
            color: #60a5fa;
        }

        .hero-subtitle {
            font-size: 16px;
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.5;
            margin-bottom: 32px;
        }

        .hero-buttons {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }

        .primary-button, .secondary-button {
            padding: 16px 32px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .primary-button {
            background-color: white;
            color: #0f172a;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .primary-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        .secondary-button {
            background-color: transparent;
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .secondary-button:hover {
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-2px);
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 24px;
            padding-top: 32px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 32px;
        }

        .stat-item {
            text-align: center;
            opacity: 0;
            animation: slideUp 0.8s ease forwards;
        }

        .stat-item:nth-child(1) { animation-delay: 0.1s; }
        .stat-item:nth-child(2) { animation-delay: 0.2s; }
        .stat-item:nth-child(3) { animation-delay: 0.3s; }
        .stat-item:nth-child(4) { animation-delay: 0.4s; }

        @keyframes slideUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
            from {
                transform: translateY(20px);
            }
        }

        .stat-item i {
            font-size: 32px;
            color: #60a5fa;
        }

        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: white;
            margin: 8px 0 4px;
        }

        .stat-label {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.7);
        }

        /* Quick Access */
        .quick-access-section {
            padding: 24px;
            background-color: #f8fafc;
        }

        .quick-links-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 12px;
        }

        .quick-link {
            background-color: white;
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            border: 1px solid #e2e8f0;
            text-decoration: none;
            color: #334155;
            transition: all 0.3s ease;
        }

        .quick-link:hover {
            transform: translateY(-4px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .quick-link i {
            font-size: 32px;
            color: #0f172a;
            margin-bottom: 12px;
        }

        .quick-link-label {
            font-size: 12px;
            font-weight: 600;
        }

        /* Features Section */
        .features-section {
            padding: 60px 24px;
            background-color: white;
        }

        .section-header {
            max-width: 600px;
            margin: 0 auto 48px;
            text-align: center;
        }

        .section-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background-color: #f1f5f9;
            padding: 6px 12px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: 11px;
            font-weight: 600;
            color: #334155;
            letter-spacing: 1px;
        }

        .section-title {
            font-size: 28px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .section-subtitle {
            font-size: 15px;
            color: #64748b;
        }

        .features-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            gap: 16px;
        }

        .feature-card {
            background-color: #f8fafc;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background-color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            flex-shrink: 0;
        }

        .feature-content {
            flex: 1;
        }

        .feature-title {
            font-size: 16px;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .feature-desc {
            font-size: 13px;
            color: #64748b;
            line-height: 1.4;
        }

        /* Testimonials */
        .testimonial-section {
            padding: 60px 24px;
            background-color: #f8fafc;
        }

        .testimonial-card {
            max-width: 800px;
            margin: 0 auto 24px;
            background-color: white;
            border-radius: 20px;
            padding: 32px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.08);
            position: relative;
        }

        .quote-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 48px;
            color: #e2e8f0;
        }

        .stars-container {
            display: flex;
            gap: 4px;
            margin-bottom: 20px;
        }

        .stars-container i {
            color: #fbbf24;
        }

        .testimonial-text {
            font-size: 16px;
            color: #334155;
            line-height: 1.6;
            margin-bottom: 24px;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .testimonial-avatar {
            width: 56px;
            height: 56px;
            border-radius: 28px;
            background-color: #0f172a;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 700;
        }

        .testimonial-name {
            font-size: 16px;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .testimonial-role {
            font-size: 13px;
            color: #64748b;
        }

        .testimonial-dots {
            display: flex;
            gap: 8px;
            justify-content: center;
        }

        .dot {
            width: 8px;
            height: 8px;
            border-radius: 4px;
            background-color: #cbd5e1;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .dot.active {
            width: 24px;
            background-color: #0f172a;
        }

        /* CTA Section */
        .cta-section {
            padding: 60px 24px;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
            position: relative;
            overflow: hidden;
        }

        .cta-pattern {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            opacity: 0.05;
            background-image: 
                repeating-linear-gradient(45deg, transparent, transparent 35px, rgba(255,255,255,.1) 35px, rgba(255,255,255,.1) 70px);
        }

        .cta-content {
            max-width: 600px;
            margin: 0 auto;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .cta-icon-container {
            width: 72px;
            height: 72px;
            border-radius: 36px;
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            font-size: 32px;
            color: white;
        }

        .cta-title {
            font-size: 32px;
            font-weight: 700;
            color: white;
            margin-bottom: 12px;
        }

        .cta-subtitle {
            font-size: 16px;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 32px;
            line-height: 1.5;
        }

        .cta-buttons {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 24px;
        }

        .cta-primary-button, .cta-secondary-button {
            padding: 18px 24px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .cta-primary-button {
            background-color: white;
            color: #0f172a;
        }

        .cta-primary-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        .cta-secondary-button {
            background-color: transparent;
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .cta-secondary-button:hover {
            border-color: rgba(255, 255, 255, 0.5);
        }

        .demo-info {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background-color: rgba(255, 255, 255, 0.1);
            padding: 10px 16px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 12px;
            color: rgba(255, 255, 255, 0.7);
        }

        /* Footer */
        .footer {
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 48px 24px;
        }

        .footer-brand-section {
            text-align: center;
            margin-bottom: 48px;
            padding-bottom: 32px;
            border-bottom: 1px solid #e2e8f0;
        }

        .footer-logo-wrapper {
            display: inline-flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 8px;
        }

        .footer-logo-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background-color: white;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #0f172a;
        }

        .footer-logo-text {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
        }

        .footer-tagline {
            font-size: 13px;
            color: #64748b;
        }

        .footer-columns-wrapper {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            margin-bottom: 48px;
        }

        .footer-column {
            min-width: 160px;
        }

        .footer-heading {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 16px;
            letter-spacing: 0.5px;
        }

        .footer-link {
            display: block;
            font-size: 13px;
            color: #64748b;
            text-decoration: none;
            margin-bottom: 10px;
            transition: color 0.3s ease;
        }

        .footer-link:hover {
            color: #0f172a;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
            font-size: 13px;
            color: #64748b;
        }

        .footer-bottom-section {
            text-align: center;
            padding-top: 24px;
            border-top: 1px solid #e2e8f0;
        }

        .copyright {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 4px;
            font-weight: 500;
        }

        .project-info {
            font-size: 12px;
            color: #94a3b8;
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 60px 20px 40px;
            }

            .hero-title {
                font-size: 28px;
            }

            .stats-container {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }

            .quick-links-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer-columns-wrapper {
                grid-template-columns: 1fr;
                gap: 32px;
            }

            .floating-header-title {
                font-size: 16px;
            }

            .cta-title {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <!-- Floating Header -->
    <header class="floating-header" id="floatingHeader">
        <div class="floating-header-content">
            <div class="floating-header-left">
                <div class="header-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <span class="floating-header-title">All University</span>
            </div>
            <a href="{{ route('login') }}" class="floating-login-button">Sign In</a>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-pattern"></div>
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-star"></i>
                <span>Nationally Accredited - Grade A</span>
            </div>

            <div class="university-logo">
                <div class="logo-circle">
                    <i class="fas fa-university"></i>
                </div>
                <div class="university-name">ALL UNIVERSITY</div>
                <div class="university-tagline">Excellence in Education</div>
            </div>

            <h1 class="hero-title">
                Excellence in<br>
                <span class="hero-title-gradient">Academic Management</span>
            </h1>
            <p class="hero-subtitle">
                Integrated academic information system with cutting-edge technology and real-time data analytics
            </p>

            <div class="hero-buttons">
                <a href="#student-portal" class="primary-button">
                    <i class="fas fa-user-graduate"></i>
                    Student Portal
                </a>
                <a href="#faculty-access" class="secondary-button">
                    <i class="fas fa-chalkboard-teacher"></i>
                    Faculty Access
                </a>
            </div>

            <div class="stats-container">
                <div class="stat-item">
                    <i class="fas fa-user-group"></i>
                    <div class="stat-value">25,000+</div>
                    <div class="stat-label">Active Students</div>
                </div>
                <div class="stat-item">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <div class="stat-value">1,200+</div>
                    <div class="stat-label">Faculty Members</div>
                </div>
                <div class="stat-item">
                    <i class="fas fa-book-open"></i>
                    <div class="stat-value">85+</div>
                    <div class="stat-label">Study Programs</div>
                </div>
                <div class="stat-item">
                    <i class="fas fa-trophy"></i>
                    <div class="stat-value">A</div>
                    <div class="stat-label">Accreditation</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Access -->
    <section class="quick-access-section">
        <div class="quick-links-grid">
            <a href="#schedule" class="quick-link">
                <i class="fas fa-calendar-days"></i>
                <div class="quick-link-label">Schedule</div>
            </a>
            <a href="#transcript" class="quick-link">
                <i class="fas fa-file-lines"></i>
                <div class="quick-link-label">Transcript</div>
            </a>
            <a href="#courses" class="quick-link">
                <i class="fas fa-book"></i>
                <div class="quick-link-label">Courses</div>
            </a>
            <a href="#community" class="quick-link">
                <i class="fas fa-users"></i>
                <div class="quick-link-label">Community</div>
            </a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="section-header">
            <div class="section-badge">
                <i class="fas fa-sparkles"></i>
                <span>FEATURES</span>
            </div>
            <h2 class="section-title">Comprehensive Features</h2>
            <p class="section-subtitle">Everything you need for academic success in one unified platform</p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="feature-content">
                    <div class="feature-title">Smart Scheduling</div>
                    <div class="feature-desc">AI-powered class scheduling with conflict detection and automatic optimization</div>
                </div>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-file-contract"></i>
                </div>
                <div class="feature-content">
                    <div class="feature-title">Digital Transcript</div>
                    <div class="feature-desc">Real-time academic records with comprehensive performance analytics</div>
                </div>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-bell"></i>
                </div>
                <div class="feature-content">
                    <div class="feature-title">Smart Notifications</div>
                    <div class="feature-desc">Personalized alerts for important academic updates and deadlines</div>
                </div>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="feature-content">
                    <div class="feature-title">Performance Analytics</div>
                    <div class="feature-desc">Comprehensive dashboard with detailed academic insights and trends</div>
                </div>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-comments"></i>
                </div>
                <div class="feature-content">
                    <div class="feature-title">Integrated Messaging</div>
                    <div class="feature-desc">Seamless communication platform for students and faculty</div>
                </div>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-sliders"></i>
                </div>
                <div class="feature-content">
                    <div class="feature-title">Customizable Interface</div>
                    <div class="feature-desc">Personalized experience tailored to individual preferences</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonial-section">
        <div class="section-header">
            <div class="section-badge">
                <i class="fas fa-quote-left"></i>
                <span>TESTIMONIALS</span>
            </div>
            <h2 class="section-title">Trusted by Our Community</h2>
            <p class="section-subtitle">Real experiences from our users</p>
        </div>

        <div class="testimonial-card">
            <i class="fas fa-quote-right quote-icon"></i>
            <div class="stars-container">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
            <p class="testimonial-text">
                This system has completely transformed our academic management processes. The efficiency improvements are remarkable, with a documented 300% increase in administrative productivity.
            </p>
            <div class="testimonial-author">
                <div class="testimonial-avatar">AW</div>
                <div>
                    <div class="testimonial-name">Prof. Dr. Ahmad Wijaya</div>
                    <div class="testimonial-role">University Rector</div>
                </div>
            </div>
        </div>

        <div class="testimonial-dots">
            <div class="dot active"></div>
            <div class="dot"></div>
            <div class="dot"></div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="cta-pattern"></div>
        <div class="cta-content">
            <div class="cta-icon-container">
                <i class="fas fa-rocket"></i>
            </div>
            <h2 class="cta-title">Ready to Get Started?</h2>
            <p class="cta-subtitle">Join thousands of students and faculty using our platform</p>
            
            <div class="cta-buttons">
                <a href="#student-portal" class="cta-primary-button">
                    <i class="fas fa-arrow-right"></i>
                    Access Student Portal
                </a>
                <a href="#faculty-login" class="cta-secondary-button">
                    <i class="fas fa-sign-in-alt"></i>
                    Faculty Login
                </a>
            </div>

            <div class="demo-info">
                <i class="fas fa-info-circle"></i>
                <span>Demo Access: ID "202411001" • Password "demo123"</span>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-brand-section">
                <div class="footer-logo-wrapper">
                    <div class="footer-logo-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <span class="footer-logo-text">All University</span>
                </div>
                <div class="footer-tagline">Excellence in Education Since 1978</div>
            </div>

            <div class="footer-columns-wrapper">
                <div class="footer-column">
                    <h4 class="footer-heading">Resources</h4>
                    <a href="#student-portal" class="footer-link">Student Portal</a>
                    <a href="#faculty-access" class="footer-link">Faculty Access</a>
                    <a href="#library" class="footer-link">Library</a>
                    <a href="#support" class="footer-link">Support Center</a>
                </div>

                <div class="footer-column">
                    <h4 class="footer-heading">Contact Information</h4>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <span>info@alluniversity.ac.id</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <span>+62 21 1234 5678</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-location-dot"></i>
                        <span>Jakarta, Indonesia</span>
                    </div>
                </div>
            </div>

            <div class="footer-bottom-section">
                <div class="copyright">© 2024 All University. All rights reserved.</div>
                <div class="project-info">Academic Information System • Laravel</div>
            </div>
        </div>
    </footer>

    <script>
        // Floating header on scroll
        window.addEventListener('scroll', function() {
            const header = document.getElementById('floatingHeader');
            if (window.scrollY > 100) {
                header.classList.add('visible');
            } else {
                header.classList.remove('visible');
            }
        });

        // Auto-rotate testimonials
        let currentTestimonial = 0;
        const dots = document.querySelectorAll('.dot');
        
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                dots.forEach(d => d.classList.remove('active'));
                dot.classList.add('active');
                currentTestimonial = index;
            });
        });
    </script>
</body>
</html>