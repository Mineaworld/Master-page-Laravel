@extends('layouts.master')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<section class="hero fade-in-up">
    <div class="container">
        <h2>Welcome to IndieHacker</h2>
        <p class="text-lg">We provide innovative tools and resources to help indie entrepreneurs build successful digital businesses and thrive in the startup ecosystem</p>
        <a href="{{ url('/contact') }}" class="btn btn-lg">
            <span>Get Started Today</span>
            <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</section>

<div class="container">
    <!-- Services Section -->
    <section class="section">
        <h2>Our Premium Services</h2>
        <div class="grid grid-3">
            <div class="card fade-in-up">
                <div style="display: flex; align-items: center; margin-bottom: 1.5rem;">
                    <div style="width: 48px; height: 48px; background: linear-gradient(135deg, var(--primary-500) 0%, var(--accent-500) 100%); border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center; margin-right: 1rem;">
                        <i class="fas fa-rocket" style="color: white; font-size: 1.25rem;"></i>
                    </div>
                    <h3 style="margin: 0;">MVP Development</h3>
                </div>
                <p>Build minimum viable products quickly and efficiently. Learn lean development methodologies, rapid prototyping techniques, and how to launch products that users actually want without over-engineering.</p>
                <div style="margin-top: 1.5rem;">
                    <a href="#" class="btn-secondary">Learn More <i class="fas fa-arrow-right" style="margin-left: 0.5rem;"></i></a>
                </div>
            </div>
            <div class="card fade-in-up" style="animation-delay: 0.1s;">
                <div style="display: flex; align-items: center; margin-bottom: 1.5rem;">
                    <div style="width: 48px; height: 48px; background: linear-gradient(135deg, var(--success-500) 0%, var(--success-600) 100%); border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center; margin-right: 1rem;">
                        <i class="fas fa-chart-line" style="color: white; font-size: 1.25rem;"></i>
                    </div>
                    <h3 style="margin: 0;">SaaS Strategies</h3>
                </div>
                <p>Master the art of building profitable software-as-a-service businesses. From pricing models to customer acquisition, we teach you the essential skills for running successful SaaS companies.</p>
                <div style="margin-top: 1.5rem;">
                    <a href="#" class="btn-secondary">Learn More <i class="fas fa-arrow-right" style="margin-left: 0.5rem;"></i></a>
                </div>
            </div>
            <div class="card fade-in-up" style="animation-delay: 0.2s;">
                <div style="display: flex; align-items: center; margin-bottom: 1.5rem;">
                    <div style="width: 48px; height: 48px; background: linear-gradient(135deg, var(--warning-500) 0%, var(--warning-600) 100%); border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center; margin-right: 1rem;">
                        <i class="fas fa-bullhorn" style="color: white; font-size: 1.25rem;"></i>
                    </div>
                    <h3 style="margin: 0;">Product Marketing</h3>
                </div>
                <p>Launch your products like a pro. Learn guerrilla marketing tactics, product launch strategies, and how to build an audience before you even write a single line of code.</p>
                <div style="margin-top: 1.5rem;">
                    <a href="#" class="btn-secondary">Learn More <i class="fas fa-arrow-right" style="margin-left: 0.5rem;"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section">
        <h2>Why Choose IndieHacker?</h2>
        <div class="grid grid-4">
            <div class="card fade-in-up" style="animation-delay: 0.3s;">
                <div style="text-align: center;">
                    <div style="width: 64px; height: 64px; background: linear-gradient(135deg, var(--primary-500) 0%, var(--accent-500) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto;">
                        <i class="fas fa-trophy" style="color: white; font-size: 1.5rem;"></i>
                    </div>
                    <h3>Indie Success Stories</h3>
                    <p>Join thousands of successful indie entrepreneurs who've built profitable online businesses with our guidance. From side projects to full-time ventures.</p>
                </div>
            </div>
            <div class="card fade-in-up" style="animation-delay: 0.4s;">
                <div style="text-align: center;">
                    <div style="width: 64px; height: 64px; background: linear-gradient(135deg, var(--success-500) 0%, var(--success-600) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto;">
                        <i class="fas fa-seedling" style="color: white; font-size: 1.5rem;"></i>
                    </div>
                    <h3>Bootstrap-Friendly</h3>
                    <p>Focus on lean startup methodologies and bootstrapping techniques that work. Launch products with minimal investment and maximize your resources.</p>
                </div>
            </div>
            <div class="card fade-in-up" style="animation-delay: 0.5s;">
                <div style="text-align: center;">
                    <div style="width: 64px; height: 64px; background: linear-gradient(135deg, var(--accent-500) 0%, var(--accent-600) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto;">
                        <i class="fas fa-users" style="color: white; font-size: 1.5rem;"></i>
                    </div>
                    <h3>Community-Driven</h3>
                    <p>Be part of a thriving community of indie hackers, makers, and entrepreneurs. Share experiences, get feedback, and collaborate with like-minded creators.</p>
                </div>
            </div>
            <div class="card fade-in-up" style="animation-delay: 0.6s;">
                <div style="text-align: center;">
                    <div style="width: 64px; height: 64px; background: linear-gradient(135deg, var(--warning-500) 0%, var(--warning-600) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto;">
                        <i class="fas fa-lightbulb" style="color: white; font-size: 1.5rem;"></i>
                    </div>
                    <h3>Real-World Tactics</h3>
                    <p>Learn proven strategies that actually work in the indie space. From product launches to marketing hacks, we provide actionable insights from successful indie entrepreneurs.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="section">
        <h2>Our Impact in Numbers</h2>
        <div class="grid grid-4">
            <div class="card text-center fade-in-up" style="animation-delay: 0.7s;">
                <div style="font-size: 3rem; font-weight: 800; background: linear-gradient(135deg, var(--primary-600) 0%, var(--accent-600) 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin-bottom: 1rem;">500+</div>
                <div style="font-size: 1.125rem; color: var(--neutral-600); font-weight: 600;">Projects Completed</div>
            </div>
            <div class="card text-center fade-in-up" style="animation-delay: 0.8s;">
                <div style="font-size: 3rem; font-weight: 800; background: linear-gradient(135deg, var(--success-600) 0%, var(--success-500) 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin-bottom: 1rem;">98%</div>
                <div style="font-size: 1.125rem; color: var(--neutral-600); font-weight: 600;">Success Rate</div>
            </div>
            <div class="card text-center fade-in-up" style="animation-delay: 0.9s;">
                <div style="font-size: 3rem; font-weight: 800; background: linear-gradient(135deg, var(--accent-600) 0%, var(--primary-600) 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin-bottom: 1rem;">10K+</div>
                <div style="font-size: 1.125rem; color: var(--neutral-600); font-weight: 600;">Community Members</div>
            </div>
            <div class="card text-center fade-in-up" style="animation-delay: 1s;">
                <div style="font-size: 3rem; font-weight: 800; background: linear-gradient(135deg, var(--warning-600) 0%, var(--warning-500) 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin-bottom: 1rem;">15+</div>
                <div style="font-size: 1.125rem; color: var(--neutral-600); font-weight: 600;">Years Experience</div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section">
        <div style="text-align: center; max-width: 800px; margin: 0 auto;">
            <h2>Ready to Start Your Indie Journey?</h2>
            <p style="font-size: 1.25rem; color: var(--neutral-600); line-height: 1.7; margin-bottom: 2.5rem;">
                Join thousands of successful indie entrepreneurs who've partnered with IndieHacker to achieve their startup goals. Let's build something amazing together.
            </p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="{{ url('/contact') }}" class="btn btn-lg">
                    <span>Start Your Journey</span>
                    <i class="fas fa-rocket"></i>
                </a>
                <a href="{{ url('/about') }}" class="btn btn-secondary btn-lg">
                    <span>Learn More About Us</span>
                    <i class="fas fa-info-circle"></i>
                </a>
            </div>
        </div>
    </section>
</div>
@endsection