@extends('layouts.master')

@section('title', 'Blog')

@section('content')
<!-- Hero Section -->
<section class="hero fade-in-up">
    <div class="container">
        <h2>IndieHacker Blog</h2>
        <p class="text-lg">Insights, strategies, and success stories from indie entrepreneurs building profitable online businesses. Learn from real founders who've been in the trenches.</p>
        <a href="#latest-posts" class="btn btn-lg">
            <span>Start Reading</span>
            <i class="fas fa-book-open"></i>
        </a>
    </div>
</section>

<div class="container">
    <!-- Featured Post -->
    <section class="section">
        <h2>Featured Story</h2>
        <div class="card fade-in-up" style="padding: 0; overflow: hidden;">
            <div style="background: linear-gradient(135deg, var(--primary-600) 0%, var(--accent-600) 100%); padding: 4rem 2rem; text-align: center; color: white; position: relative;">
                <span style="display: inline-block; background: rgba(255,255,255,0.2); padding: 0.5rem 1rem; border-radius: var(--radius-sm); margin-bottom: 1rem; font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.1em; position: relative; z-index: 1;">Success Story</span>
                <h3 style="color: white; font-size: 2.5rem; margin-bottom: 1rem; position: relative; z-index: 1;">From Side Project to $1.2M ARR: The Journey of SoloFounder</h3>
                <p style="font-size: 1.125rem; opacity: 0.95; max-width: 700px; margin: 0 auto 2rem auto; position: relative; z-index: 1;">How a single developer bootstrapped a SaaS product to seven figures without taking a dollar of venture capital.</p>
                <div style="display: flex; gap: 1rem; justify-content: center; align-items: center; position: relative; z-index: 1;">
                    <span style="font-size: 0.875rem; opacity: 0.9;"><i class="fas fa-user" style="margin-right: 0.5rem;"></i>Alex Chen</span>
                    <span style="font-size: 0.875rem; opacity: 0.9;"><i class="fas fa-calendar" style="margin-right: 0.5rem;"></i>January 15, 2026</span>
                    <span style="font-size: 0.875rem; opacity: 0.9;"><i class="fas fa-clock" style="margin-right: 0.5rem;"></i>8 min read</span>
                </div>
            </div>
            <div style="padding: 2rem;">
                <p style="font-size: 1.125rem; line-height: 1.8; color: var(--neutral-600); margin-bottom: 1.5rem;">
                    Three years ago, I was working as a senior developer at a tech startup, feeling burnt out and unfulfilled. I had built dozens of products for other companies, but none of them were mine. That's when I decided to take the plunge and build something of my own.
                </p>
                <p style="font-size: 1.125rem; line-height: 1.8; color: var(--neutral-600); margin-bottom: 1.5rem;">
                    I started SoloFounder as a weekend project – a simple tool to help freelancers manage their invoices. I didn't have grand dreams of building a million-dollar company. I just wanted to solve a real problem I was facing myself.
                </p>
                <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                    <a href="#" class="btn btn-secondary">
                        <i class="fas fa-arrow-right" style="margin-right: 0.5rem;"></i>Read Full Story
                    </a>
                    <span style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; background: var(--primary-50); border-radius: var(--radius-md); color: var(--primary-700); font-size: 0.875rem; font-weight: 500;">
                        <i class="fas fa-tag"></i>Bootstrapping
                    </span>
                    <span style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; background: var(--success-50); border-radius: var(--radius-md); color: var(--success-700); font-size: 0.875rem; font-weight: 500;">
                        <i class="fas fa-tag"></i>SaaS
                    </span>
                    <span style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; background: var(--accent-50); border-radius: var(--radius-md); color: var(--accent-700); font-size: 0.875rem; font-weight: 500;">
                        <i class="fas fa-tag"></i>Growth
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- Latest Posts -->
    <section class="section" id="latest-posts">
        <h2>Latest Articles</h2>
        <div class="grid grid-3">
            <article class="card fade-in-up" style="animation-delay: 0.1s;">
                <div style="background: linear-gradient(135deg, var(--primary-500) 0%, var(--primary-600) 100%); padding: 2rem; border-radius: var(--radius-xl); margin-bottom: 1.5rem; text-align: center; color: white;">
                    <i class="fas fa-rocket" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                </div>
                <span style="display: inline-block; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--primary-600); font-weight: 600; margin-bottom: 0.5rem;">Launch Strategy</span>
                <h3 style="font-size: 1.5rem; margin-bottom: 1rem;">How to Launch Your First Product with Zero Marketing Budget</h3>
                <p style="color: var(--neutral-600); margin-bottom: 1.5rem;">Learn guerrilla marketing tactics that helped indie founders get their first 100 customers without spending a dime on ads.</p>
                <div style="display: flex; align-items: center; justify-content: space-between; font-size: 0.875rem; color: var(--neutral-500);">
                    <span><i class="fas fa-calendar" style="margin-right: 0.5rem;"></i>Jan 12, 2026</span>
                    <span><i class="fas fa-clock" style="margin-right: 0.5rem;"></i>5 min read</span>
                </div>
                <div style="margin-top: 1rem;">
                    <a href="#" class="btn-secondary btn-sm">Read Article <i class="fas fa-arrow-right" style="margin-left: 0.5rem;"></i></a>
                </div>
            </article>

            <article class="card fade-in-up" style="animation-delay: 0.2s;">
                <div style="background: linear-gradient(135deg, var(--success-500) 0%, var(--success-600) 100%); padding: 2rem; border-radius: var(--radius-xl); margin-bottom: 1.5rem; text-align: center; color: white;">
                    <i class="fas fa-chart-line" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                </div>
                <span style="display: inline-block; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--success-600); font-weight: 600; margin-bottom: 0.5rem;">Pricing</span>
                <h3 style="font-size: 1.5rem; margin-bottom: 1rem;">The Psychology of Pricing: How to Set Your SaaS Price</h3>
                <p style="color: var(--neutral-600); margin-bottom: 1.5rem;">Discover the pricing strategies used by successful indie SaaS companies and find the perfect price point for your product.</p>
                <div style="display: flex; align-items: center; justify-content: space-between; font-size: 0.875rem; color: var(--neutral-500);">
                    <span><i class="fas fa-calendar" style="margin-right: 0.5rem;"></i>Jan 10, 2026</span>
                    <span><i class="fas fa-clock" style="margin-right: 0.5rem;"></i>7 min read</span>
                </div>
                <div style="margin-top: 1rem;">
                    <a href="#" class="btn-secondary btn-sm">Read Article <i class="fas fa-arrow-right" style="margin-left: 0.5rem;"></i></a>
                </div>
            </article>

            <article class="card fade-in-up" style="animation-delay: 0.3s;">
                <div style="background: linear-gradient(135deg, var(--warning-500) 0%, var(--warning-600) 100%); padding: 2rem; border-radius: var(--radius-xl); margin-bottom: 1.5rem; text-align: center; color: white;">
                    <i class="fas fa-code" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                </div>
                <span style="display: inline-block; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--warning-600); font-weight: 600; margin-bottom: 0.5rem;">Development</span>
                <h3 style="font-size: 1.5rem; margin-bottom: 1rem;">Building an MVP in One Weekend: A Practical Guide</h3>
                <p style="color: var(--neutral-600); margin-bottom: 1.5rem;">Step-by-step instructions for building a minimum viable product in 48 hours using modern no-code and low-code tools.</p>
                <div style="display: flex; align-items: center; justify-content: space-between; font-size: 0.875rem; color: var(--neutral-500);">
                    <span><i class="fas fa-calendar" style="margin-right: 0.5rem;"></i>Jan 8, 2026</span>
                    <span><i class="fas fa-clock" style="margin-right: 0.5rem;"></i>10 min read</span>
                </div>
                <div style="margin-top: 1rem;">
                    <a href="#" class="btn-secondary btn-sm">Read Article <i class="fas fa-arrow-right" style="margin-left: 0.5rem;"></i></a>
                </div>
            </article>

            <article class="card fade-in-up" style="animation-delay: 0.4s;">
                <div style="background: linear-gradient(135deg, var(--accent-500) 0%, var(--accent-600) 100%); padding: 2rem; border-radius: var(--radius-xl); margin-bottom: 1.5rem; text-align: center; color: white;">
                    <i class="fas fa-users" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                </div>
                <span style="display: inline-block; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--accent-600); font-weight: 600; margin-bottom: 0.5rem;">Community</span>
                <h3 style="font-size: 1.5rem; margin-bottom: 1rem;">How to Build a Community Around Your Product</h3>
                <p style="color: var(--neutral-600); margin-bottom: 1.5rem;">Learn the strategies for creating an engaged community that becomes your most powerful marketing asset.</p>
                <div style="display: flex; align-items: center; justify-content: space-between; font-size: 0.875rem; color: var(--neutral-500);">
                    <span><i class="fas fa-calendar" style="margin-right: 0.5rem;"></i>Jan 5, 2026</span>
                    <span><i class="fas fa-clock" style="margin-right: 0.5rem;"></i>6 min read</span>
                </div>
                <div style="margin-top: 1rem;">
                    <a href="#" class="btn-secondary btn-sm">Read Article <i class="fas fa-arrow-right" style="margin-left: 0.5rem;"></i></a>
                </div>
            </article>

            <article class="card fade-in-up" style="animation-delay: 0.5s;">
                <div style="background: linear-gradient(135deg, var(--error-500) 0%, var(--error-600) 100%); padding: 2rem; border-radius: var(--radius-xl); margin-bottom: 1.5rem; text-align: center; color: white;">
                    <i class="fas fa-lightbulb" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                </div>
                <span style="display: inline-block; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--error-600); font-weight: 600; margin-bottom: 0.5rem;">Ideation</span>
                <h3 style="font-size: 1.5rem; margin-bottom: 1rem;">Finding Profitable Niches: The Indie Hacker's Guide</h3>
                <p style="color: var(--neutral-600); margin-bottom: 1.5rem;">Discover underserved markets and uncover profitable niches where you can build a successful indie business.</p>
                <div style="display: flex; align-items: center; justify-content: space-between; font-size: 0.875rem; color: var(--neutral-500);">
                    <span><i class="fas fa-calendar" style="margin-right: 0.5rem;"></i>Jan 3, 2026</span>
                    <span><i class="fas fa-clock" style="margin-right: 0.5rem;"></i>8 min read</span>
                </div>
                <div style="margin-top: 1rem;">
                    <a href="#" class="btn-secondary btn-sm">Read Article <i class="fas fa-arrow-right" style="margin-left: 0.5rem;"></i></a>
                </div>
            </article>

            <article class="card fade-in-up" style="animation-delay: 0.6s;">
                <div style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); padding: 2rem; border-radius: var(--radius-xl); margin-bottom: 1.5rem; text-align: center; color: white;">
                    <i class="fas fa-envelope" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                </div>
                <span style="display: inline-block; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; color: #7c3aed; font-weight: 600; margin-bottom: 0.5rem;">Email Marketing</span>
                <h3 style="font-size: 1.5rem; margin-bottom: 1rem;">Building an Email List from Scratch: Zero to 10K Subscribers</h3>
                <p style="color: var(--neutral-600); margin-bottom: 1.5rem;">A complete guide to growing your email list organically and turning subscribers into paying customers.</p>
                <div style="display: flex; align-items: center; justify-content: space-between; font-size: 0.875rem; color: var(--neutral-500);">
                    <span><i class="fas fa-calendar" style="margin-right: 0.5rem;"></i>Dec 28, 2025</span>
                    <span><i class="fas fa-clock" style="margin-right: 0.5rem;"></i>9 min read</span>
                </div>
                <div style="margin-top: 1rem;">
                    <a href="#" class="btn-secondary btn-sm">Read Article <i class="fas fa-arrow-right" style="margin-left: 0.5rem;"></i></a>
                </div>
            </article>
        </div>
    </section>

    <!-- Categories -->
    <section class="section">
        <h2>Browse by Category</h2>
        <div class="grid grid-4">
            <div class="card text-center fade-in-up" style="animation-delay: 0.7s;">
                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary-500) 0%, var(--accent-500) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto;">
                    <i class="fas fa-rocket" style="color: white; font-size: 2rem;"></i>
                </div>
                <h3>Launch Strategy</h3>
                <p style="color: var(--neutral-600);">45 articles</p>
            </div>
            <div class="card text-center fade-in-up" style="animation-delay: 0.8s;">
                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--success-500) 0%, var(--success-600) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto;">
                    <i class="fas fa-chart-line" style="color: white; font-size: 2rem;"></i>
                </div>
                <h3>Growth Hacking</h3>
                <p style="color: var(--neutral-600);">38 articles</p>
            </div>
            <div class="card text-center fade-in-up" style="animation-delay: 0.9s;">
                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--warning-500) 0%, var(--warning-600) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto;">
                    <i class="fas fa-code" style="color: white; font-size: 2rem;"></i>
                </div>
                <h3>Development</h3>
                <p style="color: var(--neutral-600);">52 articles</p>
            </div>
            <div class="card text-center fade-in-up" style="animation-delay: 1s;">
                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--accent-500) 0%, var(--accent-600) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto;">
                    <i class="fas fa-dollar-sign" style="color: white; font-size: 2rem;"></i>
                </div>
                <h3>Monetization</h3>
                <p style="color: var(--neutral-600);">41 articles</p>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="section">
        <div style="background: linear-gradient(135deg, var(--primary-600) 0%, var(--accent-600) 100%); border-radius: var(--radius-2xl); padding: 4rem 2rem; text-align: center; color: white; position: relative; overflow: hidden;">
            <div style="position: relative; z-index: 1;">
                <i class="fas fa-envelope-open-text" style="font-size: 4rem; margin-bottom: 1.5rem; opacity: 0.9;"></i>
                <h2 style="color: white; margin-bottom: 1rem; position: relative; z-index: 1;">Join 10,000+ Indie Hackers</h2>
                <p style="font-size: 1.25rem; margin-bottom: 2.5rem; opacity: 0.95; max-width: 600px; margin-left: auto; margin-right: auto; position: relative; z-index: 1;">
                    Get weekly insights, success stories, and actionable tips delivered straight to your inbox. No spam, just value.
                </p>
                <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; position: relative; z-index: 1;">
                    <input type="email" placeholder="Enter your email" style="padding: 1rem 1.5rem; border-radius: var(--radius-lg); border: none; font-size: 1rem; min-width: 300px; max-width: 400px;">
                    <button class="btn" style="background: white; color: var(--primary-600);">
                        <span>Subscribe Now</span>
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
                <p style="font-size: 0.875rem; margin-top: 1.5rem; opacity: 0.8;">Unsubscribe anytime. We respect your inbox.</p>
            </div>
        </div>
    </section>

    <!-- Popular Topics -->
    <section class="section">
        <h2>Popular Topics</h2>
        <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; justify-content: center;">
            <a href="#" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background: var(--primary-50); border-radius: var(--radius-lg); color: var(--primary-700); text-decoration: none; font-weight: 500; transition: all var(--transition-fast);">
                <i class="fas fa-rocket"></i>Bootstrapping
            </a>
            <a href="#" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background: var(--success-50); border-radius: var(--radius-lg); color: var(--success-700); text-decoration: none; font-weight: 500; transition: all var(--transition-fast);">
                <i class="fas fa-chart-bar"></i>SaaS Metrics
            </a>
            <a href="#" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background: var(--warning-50); border-radius: var(--radius-lg); color: var(--warning-700); text-decoration: none; font-weight: 500; transition: all var(--transition-fast);">
                <i class="fas fa-bullhorn"></i>Marketing
            </a>
            <a href="#" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background: var(--accent-50); border-radius: var(--radius-lg); color: var(--accent-700); text-decoration: none; font-weight: 500; transition: all var(--transition-fast);">
                <i class="fas fa-users"></i>Community
            </a>
            <a href="#" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background: var(--error-50); border-radius: var(--radius-lg); color: var(--error-700); text-decoration: none; font-weight: 500; transition: all var(--transition-fast);">
                <i class="fas fa-lightbulb"></i>Ideation
            </a>
            <a href="#" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background: #8b5cf61a; border-radius: var(--radius-lg); color: #7c3aed; text-decoration: none; font-weight: 500; transition: all var(--transition-fast);">
                <i class="fas fa-envelope"></i>Email Marketing
            </a>
            <a href="#" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background: #10b9811a; border-radius: var(--radius-lg); color: #059669; text-decoration: none; font-weight: 500; transition: all var(--transition-fast);">
                <i class="fas fa-dollar-sign"></i>Pricing
            </a>
            <a href="#" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background: #f59e0b1a; border-radius: var(--radius-lg); color: #d97706; text-decoration: none; font-weight: 500; transition: all var(--transition-fast);">
                <i class="fas fa-code"></i>Product Development
            </a>
        </div>
    </section>
</div>
@endsection
