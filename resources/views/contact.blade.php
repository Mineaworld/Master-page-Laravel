@extends('layouts.master')

@section('title', 'Contact Us')

@section('content')
<div class="container">
    <h1 style="text-align: center; font-size: 3rem; margin-bottom: 1rem; color: var(--neutral-900); font-weight: 800;">Get in Touch</h1>
    <p style="text-align: center; font-size: 1.125rem; color: var(--neutral-600); margin-bottom: 3rem;">We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>

    @if(session('success'))
        <div class="alert alert-success fade-in-up">
            <i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-2">
        <!-- Contact Form -->
        <div class="fade-in-up">
            <div style="background: linear-gradient(135deg, var(--primary-50) 0%, var(--accent-50) 100%); border: 2px solid var(--primary-200); border-radius: var(--radius-2xl); padding: 2rem;">
                <div style="text-align: center; margin-bottom: 2rem;">
                    <div style="width: 64px; height: 64px; background: linear-gradient(135deg, var(--primary-500) 0%, var(--accent-500) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                        <i class="fas fa-envelope" style="color: white; font-size: 1.5rem;"></i>
                    </div>
                    <h2 style="color: var(--primary-900); margin: 0;">Send us a Message</h2>
                </div>

                <form action="{{ url('/contact') }}" method="POST" style="margin: 0;">
                    @csrf
                    <div class="form-group">
                        <label for="name"><i class="fas fa-user" style="margin-right: 0.5rem;"></i>Your Name *</label>
                        <input type="text" name="name" id="name" class="form-control" required placeholder="John Smith">
                    </div>

                    <div class="form-group">
                        <label for="email"><i class="fas fa-envelope" style="margin-right: 0.5rem;"></i>Email Address *</label>
                        <input type="email" name="email" id="email" class="form-control" required placeholder="john@example.com">
                    </div>

                    <div class="form-group">
                        <label for="phone"><i class="fas fa-phone" style="margin-right: 0.5rem;"></i>Phone Number</label>
                        <input type="tel" name="phone" id="phone" class="form-control" placeholder="+1 (555) 123-4567">
                    </div>

                    <div class="form-group">
                        <label for="company"><i class="fas fa-building" style="margin-right: 0.5rem;"></i>Company Name</label>
                        <input type="text" name="company" id="company" class="form-control" placeholder="Your Company">
                    </div>

                    <div class="form-group">
                        <label for="service"><i class="fas fa-code" style="margin-right: 0.5rem;"></i>Service Interest</label>
                        <select name="service" id="service" class="form-control">
                            <option value="">Select a service</option>
                            <option value="mvp-development">MVP Development</option>
                            <option value="saas-strategies">SaaS Strategies</option>
                            <option value="product-marketing">Product Marketing</option>
                            <option value="consulting">General Consulting</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="message"><i class="fas fa-comment" style="margin-right: 0.5rem;"></i>Message *</label>
                        <textarea name="message" id="message" class="form-control" rows="5" required placeholder="Tell us about your project and how we can help you..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-lg" style="width: 100%;">
                        <span>Send Message</span>
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="fade-in-up" style="animation-delay: 0.2s;">
            <div style="background: linear-gradient(135deg, var(--accent-50) 0%, var(--primary-50) 100%); border: 2px solid var(--accent-200); border-radius: var(--radius-2xl); padding: 2rem;">
                <div style="text-align: center; margin-bottom: 2rem;">
                    <div style="width: 64px; height: 64px; background: linear-gradient(135deg, var(--accent-500) 0%, var(--primary-500) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                        <i class="fas fa-map-marker-alt" style="color: white; font-size: 1.5rem;"></i>
                    </div>
                    <h2 style="color: var(--accent-900); margin: 0;">Contact Information</h2>
                </div>

                <div style="space-y: 1.5rem;">
                    <div class="card" style="background: white; border: 1px solid var(--neutral-200);">
                        <div style="display: flex; align-items: center;">
                            <div style="width: 48px; height: 48px; background: linear-gradient(135deg, var(--primary-500) 0%, var(--accent-500) 100%); border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center; margin-right: 1rem;">
                                <i class="fas fa-map-marker-alt" style="color: white; font-size: 1.25rem;"></i>
                            </div>
                            <div>
                                <h3 style="margin: 0 0 0.5rem 0; color: var(--primary-900);">Main Office</h3>
                                <p style="margin: 0; color: var(--neutral-600);">
                                    123 Business Street, Suite 100<br>
                                    Innovation District<br>
                                    City, State 12345
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="card" style="background: white; border: 1px solid var(--neutral-200);">
                        <div style="display: flex; align-items: center;">
                            <div style="width: 48px; height: 48px; background: linear-gradient(135deg, var(--success-500) 0%, var(--success-600) 100%); border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center; margin-right: 1rem;">
                                <i class="fas fa-phone" style="color: white; font-size: 1.25rem;"></i>
                            </div>
                            <div>
                                <h3 style="margin: 0 0 0.5rem 0; color: var(--success-900);">Contact Numbers</h3>
                                <p style="margin: 0; color: var(--neutral-600);">
                                    <strong>Main:</strong> <a href="tel:+15551234567" style="color: var(--success-600); text-decoration: none;">(555) 123-4567</a><br>
                                    <strong>Support:</strong> <a href="tel:+15551234568" style="color: var(--success-600); text-decoration: none;">(555) 123-4568</a>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="card" style="background: white; border: 1px solid var(--neutral-200);">
                        <div style="display: flex; align-items: center;">
                            <div style="width: 48px; height: 48px; background: linear-gradient(135deg, var(--accent-500) 0%, var(--accent-600) 100%); border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center; margin-right: 1rem;">
                                <i class="fas fa-envelope" style="color: white; font-size: 1.25rem;"></i>
                            </div>
                            <div>
                                <h3 style="margin: 0 0 0.5rem 0; color: var(--accent-900);">Email Addresses</h3>
                                <p style="margin: 0; color: var(--neutral-600);">
                                    <strong>Community:</strong> <a href="mailto:hello@indiehacker.com" style="color: var(--accent-600); text-decoration: none;">hello@indiehacker.com</a><br>
                                    <strong>Partnerships:</strong> <a href="mailto:partners@indiehacker.com" style="color: var(--accent-600); text-decoration: none;">partners@indiehacker.com</a><br>
                                    <strong>Support:</strong> <a href="mailto:support@indiehacker.com" style="color: var(--accent-600); text-decoration: none;">support@indiehacker.com</a>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="card" style="background: white; border: 1px solid var(--neutral-200);">
                        <div style="display: flex; align-items: center;">
                            <div style="width: 48px; height: 48px; background: linear-gradient(135deg, var(--warning-500) 0%, var(--warning-600) 100%); border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center; margin-right: 1rem;">
                                <i class="fas fa-clock" style="color: white; font-size: 1.25rem;"></i>
                            </div>
                            <div>
                                <h3 style="margin: 0 0 0.5rem 0; color: var(--warning-900);">Business Hours</h3>
                                <p style="margin: 0; color: var(--neutral-600);">
                                    <strong>Monday - Friday:</strong> 9:00 AM - 6:00 PM EST<br>
                                    <strong>Saturday:</strong> 10:00 AM - 4:00 PM EST<br>
                                    <strong>Sunday:</strong> Closed
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="card" style="background: white; border: 1px solid var(--neutral-200);">
                        <div style="display: flex; align-items: center;">
                            <div style="width: 48px; height: 48px; background: linear-gradient(135deg, var(--primary-500) 0%, var(--accent-500) 100%); border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center; margin-right: 1rem;">
                                <i class="fas fa-globe" style="color: white; font-size: 1.25rem;"></i>
                            </div>
                            <div>
                                <h3 style="margin: 0 0 0.5rem 0; color: var(--primary-900);">Additional Offices</h3>
                                <p style="margin: 0; color: var(--neutral-600);">
                                    <strong>West Coast:</strong> San Francisco, CA<br>
                                    <strong>European:</strong> London, UK<br>
                                    <strong>Asia Pacific:</strong> Singapore
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Response Time Information -->
    <section class="section">
        <div style="max-width: 800px; margin: 0 auto; text-align: center;">
            <h2>What to Expect</h2>
            <div class="grid grid-3">
                <div class="card fade-in-up" style="animation-delay: 0.3s;">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--primary-500) 0%, var(--accent-500) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto;">
                        <i class="fas fa-bolt" style="color: white; font-size: 1.25rem;"></i>
                    </div>
                    <h3>Quick Response</h3>
                    <p>We typically respond to all inquiries within 24 hours during business days. Urgent matters are prioritized and handled promptly.</p>
                </div>
                <div class="card fade-in-up" style="animation-delay: 0.4s;">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--success-500) 0%, var(--success-600) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto;">
                        <i class="fas fa-gift" style="color: white; font-size: 1.25rem;"></i>
                    </div>
                    <h3>Free Consultation</h3>
                    <p>Your initial consultation is completely free. We'll discuss your needs and provide honest recommendations without any obligation.</p>
                </div>
                <div class="card fade-in-up" style="animation-delay: 0.5s;">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--accent-500) 0%, var(--accent-600) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto;">
                        <i class="fas fa-users" style="color: white; font-size: 1.25rem;"></i>
                    </div>
                    <h3>Personalized Approach</h3>
                    <p>Every project is unique. We take the time to understand your specific requirements and tailor our solutions accordingly.</p>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection