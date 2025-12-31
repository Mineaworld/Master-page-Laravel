@extends('layouts.master')

@section('title', 'About Us')

@section('content')
<div class="container">
    <h1 style="text-align: center; font-size: 3rem; margin-bottom: 3rem; color: var(--neutral-900); font-weight: 800;">About IndieHacker</h1>

    <section class="section">
        <h2>Our Mission</h2>
        <div style="max-width: 800px; margin: 0 auto; text-align: center;">
            <p style="font-size: 1.125rem; line-height: 1.8; color: var(--neutral-600);">
                At IndieHacker, we are committed to empowering the next generation of entrepreneurs and makers. Our mission is to democratize entrepreneurship by providing the knowledge, tools, and community needed to build successful independent businesses.
            </p>
        </div>
    </section>

    <section class="section">
        <h2>Our Story</h2>
        <div class="grid grid-2" style="align-items: center;">
            <div class="fade-in-up">
                <p style="font-size: 1.125rem; line-height: 1.8; color: var(--neutral-600); margin-bottom: 1.5rem;">
                    Founded by indie entrepreneurs who've been through the trenches of building startups from scratch, IndieHacker was born from a simple realization: the best startup advice often comes from those who've actually done it.
                </p>
                <p style="font-size: 1.125rem; line-height: 1.8; color: var(--neutral-600);">
                    We started as a small community of makers sharing our successes and failures. Today, we've grown into a global platform that has helped thousands of indie entrepreneurs launch profitable products, achieve financial independence, and build businesses they're proud of.
                </p>
            </div>
            <div class="fade-in-up" style="animation-delay: 0.2s;">
                <div class="card" style="background: linear-gradient(135deg, var(--primary-50) 0%, var(--accent-50) 100%); border: none;">
                    <div style="text-align: center;">
                        <i class="fas fa-rocket" style="font-size: 3rem; color: var(--primary-600); margin-bottom: 1rem;"></i>
                        <h3 style="color: var(--primary-900);">From Zero to Hero</h3>
                        <p style="color: var(--primary-700); margin-top: 1rem;">We're not just teaching theory – we're sharing battle-tested strategies from real indie founders who've built everything from micro-SaaS to seven-figure bootstrapped companies.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <h2>Our Core Values</h2>
        <div class="grid grid-4">
            <div class="card text-center fade-in-up" style="animation-delay: 0.3s;">
                <div style="width: 64px; height: 64px; background: linear-gradient(135deg, var(--primary-500) 0%, var(--accent-500) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto;">
                    <i class="fas fa-shield-alt" style="color: white; font-size: 1.5rem;"></i>
                </div>
                <h3>Integrity</h3>
                <p>We conduct business with unwavering honesty, transparency, and ethical practices. Trust is the foundation of every client relationship.</p>
            </div>
            <div class="card text-center fade-in-up" style="animation-delay: 0.4s;">
                <div style="width: 64px; height: 64px; background: linear-gradient(135deg, var(--success-500) 0%, var(--success-600) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto;">
                    <i class="fas fa-lightbulb" style="color: white; font-size: 1.5rem;"></i>
                </div>
                <h3>Innovation</h3>
                <p>We thrive on creativity and forward-thinking. Our team constantly explores new technologies, methodologies, and approaches.</p>
            </div>
            <div class="card text-center fade-in-up" style="animation-delay: 0.5s;">
                <div style="width: 64px; height: 64px; background: linear-gradient(135deg, var(--accent-500) 0%, var(--accent-600) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto;">
                    <i class="fas fa-star" style="color: white; font-size: 1.5rem;"></i>
                </div>
                <h3>Excellence</h3>
                <p>We set high standards for ourselves and our work. Every project receives our full attention to detail and commitment to quality.</p>
            </div>
            <div class="card text-center fade-in-up" style="animation-delay: 0.6s;">
                <div style="width: 64px; height: 64px; background: linear-gradient(135deg, var(--warning-500) 0%, var(--warning-600) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto;">
                    <i class="fas fa-handshake" style="color: white; font-size: 1.5rem;"></i>
                </div>
                <h3>Collaboration</h3>
                <p>We believe in the power of partnership. We work closely with our community as partners, fostering open communication and shared success.</p>
            </div>
        </div>
    </section>

    <section class="section">
        <h2>Meet Our Community Leaders</h2>
        <div class="grid grid-4">
            <div class="card fade-in-up" style="animation-delay: 0.7s;">
                <div style="text-align: center;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary-500) 0%, var(--accent-500) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto;">
                        <i class="fas fa-user-tie" style="color: white; font-size: 2rem;"></i>
                    </div>
                    <h3>Alex Chen</h3>
                    <p style="color: var(--primary-600); font-weight: 600;">Founder & Chief Maker</p>
                    <p style="margin-bottom: 1rem;">Bootstrapped multiple SaaS products to $1M+ ARR. Author of "The Art of Bootstrapping".</p>
                    <div style="margin-top: 1rem;">
                        <a href="#" class="btn-secondary btn-sm">
                            <i class="fab fa-linkedin" style="margin-right: 0.5rem;"></i>LinkedIn
                        </a>
                    </div>
                </div>
            </div>
            <div class="card fade-in-up" style="animation-delay: 0.8s;">
                <div style="text-align: center;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--success-500) 0%, var(--success-600) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto;">
                        <i class="fas fa-users" style="color: white; font-size: 2rem;"></i>
                    </div>
                    <h3>Sarah Rodriguez</h3>
                    <p style="color: var(--success-600); font-weight: 600;">Community Director</p>
                    <p style="margin-bottom: 1rem;">Built a $50K/month micro-SaaS while traveling the world. Helps creators build sustainable lifestyles.</p>
                    <div style="margin-top: 1rem;">
                        <a href="#" class="btn-secondary btn-sm">
                            <i class="fab fa-twitter" style="margin-right: 0.5rem;"></i>Twitter
                        </a>
                    </div>
                </div>
            </div>
            <div class="card fade-in-up" style="animation-delay: 0.9s;">
                <div style="text-align: center;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--accent-500) 0%, var(--accent-600) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto;">
                        <i class="fas fa-chart-line" style="color: white; font-size: 2rem;"></i>
                    </div>
                    <h3>Mike Johnson</h3>
                    <p style="color: var(--accent-600); font-weight: 600;">Product Growth Expert</p>
                    <p style="margin-bottom: 1rem;">Grew solo project to 100K+ users through organic marketing. Specializes in product-led growth.</p>
                    <div style="margin-top: 1rem;">
                        <a href="#" class="btn-secondary btn-sm">
                            <i class="fab fa-linkedin" style="margin-right: 0.5rem;"></i>LinkedIn
                        </a>
                    </div>
                </div>
            </div>
            <div class="card fade-in-up" style="animation-delay: 1s;">
                <div style="text-align: center;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--warning-500) 0%, var(--warning-600) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto;">
                        <i class="fas fa-code" style="color: white; font-size: 2rem;"></i>
                    </div>
                    <h3>Emma Davis</h3>
                    <p style="color: var(--warning-600); font-weight: 600;">Technical Mentor</p>
                    <p style="margin-bottom: 1rem;">Full-stack developer turned indie entrepreneur. Helps founders avoid common pitfalls in product development.</p>
                    <div style="margin-top: 1rem;">
                        <a href="#" class="btn-secondary btn-sm">
                            <i class="fab fa-github" style="margin-right: 0.5rem;"></i>GitHub
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <h2>Our Commitment to Quality</h2>
        <div style="max-width: 900px; margin: 0 auto; text-align: center;">
            <p style="font-size: 1.125rem; line-height: 1.8; color: var(--neutral-600); margin-bottom: 2rem;">
                At IndieHacker, quality isn't just a goal – it's our standard. We're committed to delivering excellence in every aspect of our work, from initial consultation to final delivery and ongoing support.
            </p>
            <div class="grid grid-3">
                <div class="card fade-in-up" style="animation-delay: 1.1s;">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--primary-500) 0%, var(--accent-500) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto;">
                        <i class="fas fa-shield-alt" style="color: white; font-size: 1.25rem;"></i>
                    </div>
                    <h3>Quality Assurance</h3>
                    <p>Rigorous testing and quality control processes ensure that every solution we deliver meets the highest standards of performance and reliability.</p>
                </div>
                <div class="card fade-in-up" style="animation-delay: 1.2s;">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--success-500) 0%, var(--success-600) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto;">
                        <i class="fas fa-graduation-cap" style="color: white; font-size: 1.25rem;"></i>
                    </div>
                    <h3>Continuous Learning</h3>
                    <p>Our team stays current with the latest technologies and industry best practices through ongoing education and professional development.</p>
                </div>
                <div class="card fade-in-up" style="animation-delay: 1.3s;">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--accent-500) 0%, var(--accent-600) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto;">
                        <i class="fas fa-heart" style="color: white; font-size: 1.25rem;"></i>
                    </div>
                    <h3>Customer Success</h3>
                    <p>Your success is our success. We provide comprehensive support and guidance to ensure you get maximum value from our solutions.</p>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection