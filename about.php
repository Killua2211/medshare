<?php
session_start();
$page_title = 'About Us - MedShare';
$css_version = @filemtime('css/style.css') ?: time();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=<?php echo $css_version; ?>">
    <style>
        /* Base Typography */
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            line-height: 1.7;
            color: var(--ms-text);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            background-color: var(--ms-bg);
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        [data-theme="dark"] body,
        [data-bs-theme="dark"] body {
            background-color: var(--ms-bg);
        }

        h1, h2, h3, h4, h5, h6 {
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 1.5rem;
            color: var(--ms-text);
        }

        h1 { font-size: 2.75rem; }
        h2 { font-size: 2.25rem; }
        h3 { font-size: 1.75rem; }
        h4 { font-size: 1.5rem; }
        h5 { font-size: 1.25rem; }
        h6 { font-size: 1.1rem; }

        .lead {
            font-size: 1.25rem;
            font-weight: 400;
            color: var(--ms-muted);
            margin-bottom: 2rem;
        }

        p {
            margin-bottom: 1.5rem;
            color: var(--ms-text);
            font-size: 1.05rem;
        }

        /* Theme Variables */
        :root {
            --ms-about-bg: #f8fafc;
            --ms-about-card-bg: #ffffff;
            --ms-about-text: #1e293b;
            --ms-about-muted: #64748b;
            --ms-about-light: #e2e8f0;
            --ms-about-border: rgba(99, 108, 203, 0.15);
            --ms-about-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            --ms-about-hover-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --ms-about-stat-bg: #f1f5f9;
            --ms-about-code-bg: #f1f5f9;
            --ms-about-code-text: #334155;
        }

        [data-theme="dark"],
        [data-bs-theme="dark"] {
            --ms-about-text: #e8eaf6;
            --ms-about-muted: #9aa5d1;
            --ms-about-bg: #0f172a;
            --ms-about-card-bg: #1e2139;
            --ms-about-light: #334155;
            --ms-about-border: rgba(99, 108, 203, 0.25);
            --ms-about-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3), 0 2px 4px -1px rgba(0, 0, 0, 0.2);
            --ms-about-hover-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.4), 0 4px 6px -2px rgba(0, 0, 0, 0.3);
            --ms-about-stat-bg: #1a1f3a;
            --ms-about-code-bg: #1e2139;
            --ms-about-code-text: #e2e8f0;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #3c467b 0%, #50589c 25%, #636ccb 50%, #6e8cfb 100%);
            background-size: 200% 200%;
            color: white;
            padding: 10rem 0 8rem;
            position: relative;
            overflow: hidden;
            margin-bottom: 5rem;
            clip-path: polygon(0 0, 100% 0, 100% 92%, 0 100%);
            animation: gradient-shift 15s ease infinite;
        }
        
        .hero-section::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: 
                radial-gradient(circle at 20% 30%, rgba(255,255,255,0.15) 0%, transparent 40%),
                radial-gradient(circle at 80% 80%, rgba(255,255,255,0.12) 0%, transparent 40%),
                radial-gradient(circle at 50% 50%, rgba(255,255,255,0.08) 0%, transparent 50%);
            pointer-events: none;
            animation: float 20s ease-in-out infinite;
        }
        
        .hero-section h1 {
            font-size: 4rem;
            font-weight: 900;
            margin-bottom: 1.5rem;
            line-height: 1.1;
            letter-spacing: -0.02em;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            animation: slide-in 0.8s ease-out;
            position: relative;
            z-index: 1;
        }
        
        .hero-section p {
            font-size: 1.35rem;
            max-width: 750px;
            margin: 0 auto 2.5rem;
            opacity: 0.95;
            color: rgba(255, 255, 255, 0.95);
            font-weight: 400;
            line-height: 1.7;
            animation: slide-in 1s ease-out;
            position: relative;
            z-index: 1;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 30%, rgba(255,255,255,0.1) 0%, transparent 30%),
                radial-gradient(circle at 80% 80%, rgba(255,255,255,0.1) 0%, transparent 30%);
            pointer-events: none;
            z-index: 0;
        }
        
        @keyframes gradient-shift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        
        @keyframes slide-in {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(120deg); }
            66% { transform: translate(-20px, 20px) rotate(240deg); }
        }
        
        .section-title {
            font-weight: 900;
            font-size: 2.75rem;
            margin-bottom: 2.5rem;
            position: relative;
            padding-bottom: 1.25rem;
            display: inline-block;
            color: var(--ms-text);
            letter-spacing: -0.02em;
            line-height: 1.2;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 100px;
            height: 5px;
            background: linear-gradient(90deg, #3c467b, #50589c, #636ccb, #6e8cfb);
            background-size: 200% 100%;
            border-radius: 3px;
            animation: gradient-shift 3s ease infinite;
        }
        
        .section-title::before {
            content: '';
            position: absolute;
            left: 0;
            bottom: -2px;
            width: 100px;
            height: 1px;
            background: rgba(99, 108, 203, 0.3);
            border-radius: 3px;
        }
        
        .feature-card {
            background: var(--ms-about-card-bg);
            border: 1px solid var(--ms-about-border);
            border-radius: 20px;
            padding: 3rem 2.5rem;
            margin-bottom: 2rem;
            box-shadow: var(--ms-about-shadow);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
            position: relative;
            overflow: hidden;
            color: var(--ms-text);
            backdrop-filter: blur(10px);
        }
        
        .feature-card h3 {
            font-size: 1.65rem;
            margin-bottom: 1.25rem;
            color: var(--ms-text);
            font-weight: 700;
            line-height: 1.3;
        }
        
        .feature-card p {
            color: var(--ms-muted);
            margin-bottom: 1.5rem;
            font-size: 1.05rem;
            line-height: 1.7;
        }
        
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #3c467b, #50589c, #636ccb, #6e8cfb);
            background-size: 200% 100%;
            transition: all 0.4s ease;
            z-index: 1;
            animation: gradient-shift 3s ease infinite;
        }
        
        .feature-card::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(99, 108, 203, 0.1), transparent);
            opacity: 0;
            transition: opacity 0.4s ease;
            pointer-events: none;
        }
        
        .feature-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 20px 40px rgba(99, 108, 203, 0.25), 0 8px 16px rgba(0, 0, 0, 0.1);
            border-color: rgba(99, 108, 203, 0.4);
        }
        
        .feature-card:hover::before {
            height: 100%;
            opacity: 0.05;
            border-radius: 20px;
        }
        
        .feature-card:hover::after {
            opacity: 1;
        }
        
        .feature-icon-wrapper {
            width: 70px;
            height: 70px;
            border-radius: 18px;
            background: linear-gradient(135deg, rgba(99, 108, 203, 0.15), rgba(110, 140, 251, 0.12));
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid rgba(99, 108, 203, 0.2);
            position: relative;
            overflow: hidden;
        }
        
        .feature-icon-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, #3c467b, #50589c, #636ccb, #6e8cfb);
            background-size: 200% 200%;
            opacity: 0;
            transition: opacity 0.4s ease;
            animation: gradient-shift 4s ease infinite;
        }
        
        .feature-icon-wrapper i {
            font-size: 2rem;
            color: var(--ms-primary);
            position: relative;
            z-index: 1;
            transition: all 0.4s ease;
        }
        
        .feature-card:hover .feature-icon-wrapper {
            transform: scale(1.15) rotate(5deg);
            border-color: var(--ms-primary);
            box-shadow: 0 8px 20px rgba(99, 108, 203, 0.3);
        }
        
        .feature-card:hover .feature-icon-wrapper::before {
            opacity: 1;
        }
        
        .feature-card:hover .feature-icon-wrapper i {
            color: white;
            transform: scale(1.1);
        }
        
        .team-member {
            text-align: center;
            margin-bottom: 2.5rem;
            transition: transform 0.3s ease;
        }
        
        .team-member h4 {
            font-size: 1.25rem;
            margin: 1rem 0 0.5rem;
            color: var(--ms-text);
        }
        
        .team-member p.role {
            color: var(--ms-muted);
            font-size: 0.95rem;
            margin-bottom: 1rem;
        }
        
        .team-member:hover {
            transform: translateY(-5px);
        }
        
        .team-img-container {
            width: 180px;
            height: 180px;
            margin: 0 auto 1.5rem;
            padding: 6px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3c467b, #6e8cfb);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .team-img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--ms-about-card-bg);
            box-shadow: var(--ms-about-shadow);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .team-member:hover .team-img {
            transform: scale(1.05);
        }
        
        .stats-section {
            background: var(--ms-about-stat-bg);
            padding: 6rem 0;
            margin: 6rem 0;
            position: relative;
            overflow: hidden;
            border-top: 1px solid var(--ms-about-border);
            border-bottom: 1px solid var(--ms-about-border);
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(99, 108, 203, 0.1) 0%, transparent 20%),
                radial-gradient(circle at 90% 80%, rgba(110, 140, 251, 0.1) 0%, transparent 20%);
            background-attachment: fixed;
        }
        
        .stats-section .display-4 {
            font-weight: 700;
            color: var(--ms-primary);
            margin-bottom: 0.5rem;
        }
        
        .stats-section p {
            color: var(--ms-muted);
            font-size: 1.1rem;
        }
        
        [data-theme="dark"] .stats-section,
        [data-bs-theme="dark"] .stats-section {
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(99, 108, 203, 0.15) 0%, transparent 20%),
                radial-gradient(circle at 90% 80%, rgba(110, 140, 251, 0.15) 0%, transparent 20%);
        }
        
        .stats-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 8px;
            background: linear-gradient(90deg, #3c467b, #6e8cfb);
        }
        
        .stat-item {
            text-align: center;
            padding: 2.25rem 1.5rem;
            background: var(--ms-about-card-bg);
            border-radius: 12px;
            box-shadow: var(--ms-about-shadow);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            z-index: 1;
            border: 1px solid var(--ms-about-border);
            color: var(--ms-about-text);
            backdrop-filter: blur(8px);
        }
        
        .stat-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #3c467b, #6e8cfb);
            transition: height 0.3s ease;
        }
        
        .stat-item:hover {
            transform: translateY(-5px);
            box-shadow: var(--ms-about-hover-shadow);
            border-color: rgba(99, 108, 203, 0.3);
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(135deg, #3c467b, #6e8cfb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.75rem;
            font-family: 'Inter', sans-serif;
            line-height: 1.2;
        }
        
        .stat-item p {
            color: var(--ms-about-muted);
            font-weight: 500;
            margin-bottom: 0;
        }
        
        .contact-info {
            list-style: none;
            padding: 0;
        }
        
        .contact-info li {
            margin-bottom: 1.25rem;
            padding-left: 2.75rem;
            position: relative;
            color: var(--ms-about-text);
            opacity: 0.95;
            transition: opacity 0.2s ease;
        }
        
        .contact-info li:hover {
            opacity: 1;
        }
        
        .contact-info i {
            position: absolute;
            left: 0;
            top: 0.25rem;
            color: #636ccb;
            font-size: 1.25rem;
            width: 2rem;
            height: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(99, 108, 203, 0.1);
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        
        .contact-info a {
            color: var(--ms-about-text);
            text-decoration: none;
            transition: color 0.2s ease;
        }
        
        .contact-info a:hover {
            color: #636ccb;
        }
        
        /* Responsive Adjustments */
        @media (max-width: 992px) {
            .hero-section {
                padding: 6rem 0 5rem;
                clip-path: polygon(0 0, 100% 0, 100% 95%, 0 100%);
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .stat-item {
                margin-bottom: 1.5rem;
            }
            
            .team-img-container {
                width: 160px;
                height: 160px;
            }
        }
        
        /* Code Blocks */
        pre {
            background: var(--ms-about-code-bg);
            border-radius: 8px;
            padding: 1.5rem;
            margin: 1.5rem 0;
            overflow-x: auto;
            color: var(--ms-about-code-text);
            font-family: 'Fira Code', 'Courier New', monospace;
            font-size: 0.9rem;
            line-height: 1.6;
            border: 1px solid var(--ms-about-border);
        }

        code {
            font-family: 'Fira Code', 'Courier New', monospace;
            background: var(--ms-about-code-bg);
            color: var(--ms-about-code-text);
            padding: 0.2em 0.4em;
            border-radius: 4px;
            font-size: 0.9em;
        }

        @media (max-width: 768px) {
            h1 { font-size: 2.5rem; }
            h2 { font-size: 2rem; }
            h3 { font-size: 1.5rem; }
            
            .hero-section h1 {
                font-size: 2.5rem;
            }
            
            .hero-section p {
                font-size: 1.1rem;
            }
        }

        @media (max-width: 576px) {
            .hero-section {
                padding: 5rem 0 4rem;
                clip-path: polygon(0 0, 100% 0, 100% 97%, 0 100%);
            }
            
            .section-title {
                font-size: 1.75rem;
                margin-bottom: 1.5rem;
            }
            
            .stat-number {
                font-size: 2.5rem;
            }
        }

        /* Mission Section Styles */
        .mission-item {
            background: linear-gradient(135deg, rgba(99, 108, 203, 0.1), rgba(110, 140, 251, 0.08));
            border-left: 4px solid #636ccb;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .mission-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(180deg, #3c467b, #50589c, #636ccb, #6e8cfb);
            background-size: 100% 200%;
            transition: width 0.4s ease;
            animation: gradient-shift 3s ease infinite;
        }

        .mission-item:hover {
            transform: translateX(8px) translateY(-2px);
            box-shadow: 0 8px 20px rgba(99, 108, 203, 0.2);
            background: linear-gradient(135deg, rgba(99, 108, 203, 0.18), rgba(110, 140, 251, 0.15));
            border-left-color: #6e8cfb;
        }
        
        .mission-item:hover::before {
            width: 100%;
            opacity: 0.08;
            border-radius: 0.75rem;
        }

        .mission-icon {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 12px rgba(99, 108, 203, 0.2);
        }

        .mission-item:hover .mission-icon {
            transform: scale(1.15) rotate(8deg);
            box-shadow: 0 8px 20px rgba(99, 108, 203, 0.4);
        }

        /* Mission Section Dark Mode */
        [data-theme="dark"] .mission-item,
        [data-bs-theme="dark"] .mission-item {
            background: linear-gradient(135deg, rgba(99, 108, 203, 0.15), rgba(110, 140, 251, 0.12));
            border-left-color: #636ccb;
        }

        [data-theme="dark"] .mission-item:hover,
        [data-bs-theme="dark"] .mission-item:hover {
            background: linear-gradient(135deg, rgba(99, 108, 203, 0.2), rgba(110, 140, 251, 0.18));
        }

        [data-theme="dark"] .mission-item h6,
        [data-bs-theme="dark"] .mission-item h6 {
            color: var(--ms-text) !important;
        }

        [data-theme="dark"] .mission-item p,
        [data-bs-theme="dark"] .mission-item p {
            color: var(--ms-muted) !important;
        }

        /* Hero Badge Dark Mode */
        [data-theme="dark"] .hero-section .badge,
        [data-bs-theme="dark"] .hero-section .badge {
            background: rgba(255, 255, 255, 0.15) !important;
            color: rgba(255, 255, 255, 0.95) !important;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Image Border Dark Mode */
        [data-theme="dark"] .img-fluid.rounded-3,
        [data-bs-theme="dark"] .img-fluid.rounded-3 {
            border-color: var(--ms-border) !important;
        }

        /* CTA Section Dark Mode */
        [data-theme="dark"] .bg-white.rounded-3.shadow,
        [data-bs-theme="dark"] .bg-white.rounded-3.shadow {
            background-color: var(--ms-card) !important;
            color: var(--ms-text) !important;
        }

        [data-theme="dark"] .bg-white.rounded-3.shadow h2,
        [data-bs-theme="dark"] .bg-white.rounded-3.shadow h2 {
            color: var(--ms-text) !important;
        }

        [data-theme="dark"] .bg-white.rounded-3.shadow .text-muted,
        [data-bs-theme="dark"] .bg-white.rounded-3.shadow .text-muted {
            color: var(--ms-muted) !important;
        }

        /* Team Section Dark Mode */
        [data-theme="dark"] .team-card,
        [data-bs-theme="dark"] .team-card {
            background: rgba(30, 33, 57, 0.3) !important;
            border-radius: 12px;
        }

        [data-theme="dark"] .team-card:hover,
        [data-bs-theme="dark"] .team-card:hover {
            background: rgba(30, 33, 57, 0.5) !important;
        }

        [data-theme="dark"] .team-card h3,
        [data-bs-theme="dark"] .team-card h3 {
            color: var(--ms-text) !important;
        }

        [data-theme="dark"] .initials-circle,
        [data-bs-theme="dark"] .initials-circle {
            background: rgba(99, 108, 203, 0.2) !important;
            color: var(--ms-primary) !important;
            border-color: var(--ms-primary) !important;
        }

        /* Feature Cards Dark Mode */
        [data-theme="dark"] .feature-card,
        [data-bs-theme="dark"] .feature-card {
            background: var(--ms-card) !important;
            border-color: var(--ms-border) !important;
        }

        [data-theme="dark"] .feature-card h3,
        [data-theme="dark"] .feature-card h5,
        [data-bs-theme="dark"] .feature-card h3,
        [data-bs-theme="dark"] .feature-card h5 {
            color: var(--ms-text) !important;
        }

        [data-theme="dark"] .feature-card p,
        [data-bs-theme="dark"] .feature-card p {
            color: var(--ms-muted) !important;
        }

        /* Icon Circles Dark Mode */
        [data-theme="dark"] .bg-primary.bg-opacity-10,
        [data-bs-theme="dark"] .bg-primary.bg-opacity-10 {
            background: rgba(99, 108, 203, 0.2) !important;
        }

        [data-theme="dark"] .bg-primary.bg-opacity-10.text-primary,
        [data-bs-theme="dark"] .bg-primary.bg-opacity-10.text-primary {
            color: var(--ms-primary) !important;
        }

        /* Section Title Dark Mode */
        [data-theme="dark"] .section-title,
        [data-bs-theme="dark"] .section-title {
            color: var(--ms-text) !important;
        }

        /* Lead Text Dark Mode */
        [data-theme="dark"] .lead,
        [data-bs-theme="dark"] .lead {
            color: var(--ms-muted) !important;
        }

        /* Paragraphs Dark Mode */
        [data-theme="dark"] p,
        [data-bs-theme="dark"] p {
            color: var(--ms-text) !important;
        }

        /* About Image Dark Mode */
        .about-image-wrapper {
            position: relative;
            border-radius: 1.5rem;
            overflow: hidden;
        }
        
        .about-image-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(99, 108, 203, 0.1), rgba(110, 140, 251, 0.08));
            border-radius: 1.5rem;
            z-index: 1;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }
        
        .about-image-wrapper:hover .about-image-overlay {
            opacity: 0;
        }
        
        .about-image {
            border: 6px solid var(--ms-card);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            z-index: 0;
        }
        
        .about-image-wrapper:hover .about-image {
            transform: scale(1.03);
            border-color: var(--ms-primary);
            box-shadow: 0 25px 50px rgba(99, 108, 203, 0.3) !important;
        }
        
        .floating-badge {
            animation: float-badge 3s ease-in-out infinite;
            transition: all 0.3s ease;
        }
        
        .floating-badge:hover {
            transform: translateY(45%) scale(1.05) !important;
        }
        
        .floating-icon {
            animation: pulse-icon 2s ease-in-out infinite;
        }
        
        @keyframes float-badge {
            0%, 100% { transform: translateY(50%) translateX(0); }
            50% { transform: translateY(45%) translateX(5px); }
        }
        
        @keyframes pulse-icon {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        [data-theme="dark"] .about-image,
        [data-bs-theme="dark"] .about-image {
            border-color: var(--ms-card) !important;
        }
        
        [data-theme="dark"] .about-image-wrapper:hover .about-image,
        [data-bs-theme="dark"] .about-image-wrapper:hover .about-image {
            border-color: var(--ms-primary) !important;
        }

        /* CTA Section */
        .cta-section {
            position: relative;
            overflow: hidden;
        }
        
        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: 
                radial-gradient(circle at 30% 40%, rgba(255,255,255,0.1) 0%, transparent 50%),
                radial-gradient(circle at 70% 60%, rgba(255,255,255,0.08) 0%, transparent 50%);
            pointer-events: none;
            animation: float 25s ease-in-out infinite;
        }
        
        /* CTA Card Class */
        .cta-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            border: 2px solid transparent;
        }
        
        .cta-card-bg {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(99, 108, 203, 0.03), rgba(110, 140, 251, 0.02));
            opacity: 0;
            transition: opacity 0.4s ease;
            border-radius: 1.5rem;
        }
        
        .cta-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 30px 60px rgba(99, 108, 203, 0.3) !important;
            border-color: rgba(99, 108, 203, 0.2);
        }
        
        .cta-card:hover .cta-card-bg {
            opacity: 1;
        }
        
        .z-index-1 {
            position: relative;
            z-index: 1;
        }

        /* Sections Dark Mode */
        [data-theme="dark"] section,
        [data-bs-theme="dark"] section {
            background-color: transparent;
        }

        [data-theme="dark"] section.py-5,
        [data-bs-theme="dark"] section.py-5 {
            background-color: transparent;
        }

        /* Text Muted Dark Mode */
        [data-theme="dark"] .text-muted,
        [data-bs-theme="dark"] .text-muted {
            color: var(--ms-muted) !important;
        }

        /* Small Text Dark Mode */
        [data-theme="dark"] .small,
        [data-bs-theme="dark"] .small {
            color: var(--ms-muted) !important;
        }

        /* Badge Dark Mode */
        [data-theme="dark"] .badge,
        [data-bs-theme="dark"] .badge {
            border-color: rgba(99, 108, 203, 0.3);
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <?php include 'includes/header.php'; ?>
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container position-relative">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-4">About MedShare</h1>
                    <p class="lead mb-0">Connecting surplus medicines with those in need, one donation at a time.</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- About Section -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <h2 class="section-title mb-4">Our Mission</h2>
                    <p class="lead text-muted mb-4">At MedShare, we believe that access to medicine is a fundamental right, not a privilege.</p>
                    <p class="mb-4">Founded in 2023, MedShare was born out of the need to bridge the gap between surplus medical supplies and communities in need. Our platform connects generous donors with individuals and organizations that can distribute these life-saving resources to those who need them most.</p>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-12 col-sm-6">
                            <div class="mission-item d-flex align-items-start p-3 rounded-3">
                                <div class="flex-shrink-0 me-3">
                                    <div class="mission-icon d-flex align-items-center justify-content-center rounded-circle" style="width: 40px; height: 40px; background: linear-gradient(135deg, #3c467b, #636ccb);">
                                        <i class="fas fa-recycle text-white"></i>
                                    </div>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-semibold">Reduce Medical Waste</h6>
                                    <p class="mb-0 small text-muted">Prevent unused medicines from going to waste</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="mission-item d-flex align-items-start p-3 rounded-3">
                                <div class="flex-shrink-0 me-3">
                                    <div class="mission-icon d-flex align-items-center justify-content-center rounded-circle" style="width: 40px; height: 40px; background: linear-gradient(135deg, #50589c, #6e8cfb);">
                                        <i class="fas fa-universal-access text-white"></i>
                                    </div>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-semibold">Improve Accessibility</h6>
                                    <p class="mb-0 small text-muted">Make medicines accessible to everyone</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mission-item d-flex align-items-start p-3 rounded-3">
                                <div class="flex-shrink-0 me-3">
                                    <div class="mission-icon d-flex align-items-center justify-content-center rounded-circle" style="width: 40px; height: 40px; background: linear-gradient(135deg, #636ccb, #6e8cfb);">
                                        <i class="fas fa-heart text-white"></i>
                                    </div>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-semibold">Save Lives</h6>
                                    <p class="mb-0 small text-muted">Every donation can make a life-changing difference</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="position-relative about-image-wrapper">
                        <div class="about-image-overlay"></div>
                        <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" 
                             alt="Medicine Donation" 
                             class="img-fluid rounded-4 shadow-lg about-image">
                        <div class="position-absolute bottom-0 end-0 bg-primary text-white p-4 rounded-start-4 shadow-lg floating-badge" style="transform: translateY(50%); z-index: 2;">
                            <div class="d-flex align-items-center gap-3">
                                <div class="floating-icon">
                                    <i class="fas fa-heartbeat fa-2x"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">Join Our Cause</h5>
                                    <small class="opacity-75">Make a difference today</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    
    <!-- How It Works -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">How It Works</h2>
                <p class="lead" style="color: var(--ms-about-muted)">Simple steps to make a difference</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card h-100">
                        <div class="feature-icon-wrapper">
                            <i class="fas fa-pills"></i>
                        </div>
                        <h3 class="mb-3">List Your Medicine</h3>
                        <p class="mb-0">Create a listing for the medicines you want to donate. Include details like name, type, quantity, and expiry date.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card h-100">
                        <div class="feature-icon-wrapper">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3 class="mb-3">Get Matched</h3>
                        <p class="mb-0">Our system matches your donation with individuals or organizations in need based on their requirements.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card h-100">
                        <div class="feature-icon-wrapper">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h3 class="mb-3">Make an Impact</h3>
                        <p class="mb-0">Complete the donation and know that you've made a meaningful difference in someone's life.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Team Section -->
    <section class="py-5" style="background: var(--ms-about-stat-bg);">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Our Team</h2>
                <p class="lead" style="color: var(--ms-about-muted)">Meet the team behind MedShare</p>
            </div>
            <div class="row justify-content-center g-4">
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="team-card card h-100 border-0 bg-transparent">
                        <div class="card-body text-center p-4 position-relative">
                            <div class="team-avatar mx-auto mb-3">
                                <div class="initials-circle bg-primary bg-opacity-10 text-primary">MA</div>
                            </div>
                            <h3 class="h5 mb-0 fw-semibold">Mohammed Anwar</h3>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="team-card card h-100 border-0 bg-transparent">
                        <div class="card-body text-center p-4 position-relative">
                            <div class="team-avatar mx-auto mb-3">
                                <div class="initials-circle bg-primary bg-opacity-10 text-primary">AS</div>
                            </div>
                            <h3 class="h5 mb-0 fw-semibold">Aly Sanad</h3>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="team-card card h-100 border-0 bg-transparent">
                        <div class="card-body text-center p-4 position-relative">
                            <div class="team-avatar mx-auto mb-3">
                                <div class="initials-circle bg-primary bg-opacity-10 text-primary">HE</div>
                            </div>
                            <h3 class="h5 mb-0 fw-semibold">Hossam Essam</h3>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="team-card card h-100 border-0 bg-transparent">
                        <div class="card-body text-center p-4 position-relative">
                            <div class="team-avatar mx-auto mb-3">
                                <div class="initials-circle bg-primary bg-opacity-10 text-primary">FM</div>
                            </div>
                            <h3 class="h5 mb-0 fw-semibold">Fatma Mohammed</h3>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3 mx-auto">
                    <div class="team-card card h-100 border-0 bg-transparent">
                        <div class="card-body text-center p-4 position-relative">
                            <div class="team-avatar mx-auto mb-3">
                                <div class="initials-circle bg-primary bg-opacity-10 text-primary">MR</div>
                            </div>
                            <h3 class="h5 mb-0 fw-semibold">Mohammed Ramadan</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <style>
        .team-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 16px;
            overflow: visible;
            padding: 1rem;
        }
        
        .team-card:hover {
            transform: translateY(-10px) scale(1.02);
        }
        
        .team-avatar {
            width: 120px;
            height: 120px;
            margin: 0 auto;
            position: relative;
            transition: all 0.4s ease;
        }
        
        .team-card:hover .team-avatar {
            transform: scale(1.1);
        }
        
        .initials-circle {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: 700;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 3px solid var(--ms-primary);
            background: linear-gradient(135deg, rgba(99, 108, 203, 0.1), rgba(110, 140, 251, 0.08));
            box-shadow: 0 8px 20px rgba(99, 108, 203, 0.2);
            position: relative;
            overflow: hidden;
        }
        
        .initials-circle::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(135deg, #3c467b, #50589c, #636ccb, #6e8cfb);
            background-size: 200% 200%;
            opacity: 0;
            transition: opacity 0.4s ease;
            animation: gradient-shift 4s ease infinite;
        }
        
        .team-card:hover .initials-circle {
            background: transparent !important;
            color: white !important;
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 12px 30px rgba(99, 108, 203, 0.4);
            border-color: transparent;
        }
        
        .team-card:hover .initials-circle::before {
            opacity: 1;
        }
        
        .team-card:hover .initials-circle {
            position: relative;
            z-index: 1;
        }
        
    </style>
    
    
    <!-- CTA Section -->
    <section class="py-5 cta-section" style="background: linear-gradient(135deg, #3c467b 0%, #50589c 25%, #636ccb 50%, #6e8cfb 100%); background-size: 200% 200%; animation: gradient-shift 15s ease infinite;">
        <div class="container position-relative">
            <div class="row justify-content-center">
                <div class="col-lg-9 col-xl-8 text-center">
                    <div class="p-5 p-lg-6 bg-white rounded-4 shadow-lg cta-card position-relative overflow-hidden">
                        <div class="cta-card-bg"></div>
                        <div class="position-relative z-index-1">
                            <div class="mb-4">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #3c467b, #636ccb);">
                                    <i class="fas fa-hand-holding-heart fa-2x text-white"></i>
                                </div>
                            </div>
                            <h2 class="mb-4 fw-bold" style="font-size: 2.5rem;">Ready to Make a Difference?</h2>
                            <p class="lead mb-5 text-muted" style="font-size: 1.2rem;">Join our community of donors and help us provide medicine to those in need. Every donation counts.</p>
                            <div class="d-flex flex-wrap justify-content-center gap-3">
                                <a href="register.php" class="btn btn-primary btn-lg px-5 py-3 rounded-pill fw-semibold">
                                    <i class="fas fa-user-plus me-2"></i>Sign Up Now
                                </a>
                                <a href="donation_form_ultra_simple.php" class="btn btn-outline-primary btn-lg px-5 py-3 rounded-pill fw-semibold">
                                    <i class="fas fa-pills me-2"></i>Donate Medicine
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <?php include 'includes/footer.php'; ?>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animate stats counter
        function animateStats() {
            const statNumbers = document.querySelectorAll('.stat-number');
            
            statNumbers.forEach(stat => {
                const target = parseInt(stat.getAttribute('data-count'));
                const duration = 2000; // 2 seconds
                const step = target / (duration / 16); // 60fps
                let current = 0;
                
                const updateNumber = () => {
                    current += step;
                    if (current < target) {
                        stat.textContent = Math.ceil(current).toLocaleString();
                        requestAnimationFrame(updateNumber);
                    } else {
                        stat.textContent = target.toLocaleString();
                    }
                };
                
                updateNumber();
            });
        }
        
        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Bootstrap tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
            
            // Run animation when stats section is in viewport
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        animateStats();
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });
            
            const statsSection = document.querySelector('.stats-section');
            if (statsSection) {
                observer.observe(statsSection);
            }
        });
    </script>
</body>
</html>
