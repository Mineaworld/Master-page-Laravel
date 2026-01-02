<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <div class="fade-in-up">
                <h3>IndieHacker</h3>
                <p style="font-size: 1.125rem; line-height: 1.7;">Empowering indie entrepreneurs since 2020. We help makers, creators, and builders launch successful products and achieve financial independence through bootstrapping.</p>
                <div style="margin-top: 1.5rem;">
                    <a href="#" class="btn-secondary btn-sm">
                        <i class="fab fa-twitter" style="margin-right: 0.5rem;"></i>Twitter
                    </a>
                    <a href="#" class="btn-secondary btn-sm">
                        <i class="fab fa-linkedin" style="margin-right: 0.5rem;"></i>LinkedIn
                    </a>
                    <a href="#" class="btn-secondary btn-sm">
                        <i class="fab fa-github" style="margin-right: 0.5rem;"></i>GitHub
                    </a>
                </div>
            </div>
            <div class="fade-in-up" style="animation-delay: 0.1s;">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="{{ url('/') }}" style="display: flex; align-items: center; margin-bottom: 0.75rem;">
                        <i class="fas fa-home" style="margin-right: 0.5rem; color: var(--primary-400);"></i>Home
                    </a></li>
                    <li><a href="{{ url('/about') }}" style="display: flex; align-items: center; margin-bottom: 0.75rem;">
                        <i class="fas fa-info-circle" style="margin-right: 0.5rem; color: var(--primary-400);"></i>About
                    </a></li>
                    <li><a href="{{ url('/blog') }}" style="display: flex; align-items: center; margin-bottom: 0.75rem;">
                        <i class="fas fa-book-open" style="margin-right: 0.5rem; color: var(--primary-400);"></i>Blog
                    </a></li>
                    <li><a href="{{ url('/contact') }}" style="display: flex; align-items: center; margin-bottom: 0.75rem;">
                        <i class="fas fa-envelope" style="margin-right: 0.5rem; color: var(--primary-400);"></i>Contact
                    </a></li>
                </ul>
            </div>
            <div class="fade-in-up" style="animation-delay: 0.2s;">
                <h4>Contact Info</h4>
                <p style="margin-bottom: 0.5rem; font-size: 1rem;">
                    <i class="fas fa-map-marker-alt" style="margin-right: 0.5rem; color: var(--primary-400);"></i>
                    <strong>Address:</strong><br>
                    123 Business Street<br>
                    City, State 12345<br>
                    United States
                </p>
                <p style="margin-bottom: 0.5rem; font-size: 1rem;">
                    <i class="fas fa-phone" style="margin-right: 0.5rem; color: var(--primary-400);"></i>
                    <strong>Phone:</strong> <a href="tel:+15551234567" style="color: var(--primary-300); text-decoration: none;">(555) 123-4567</a>
                </p>
                <p style="font-size: 1rem;">
                    <i class="fas fa-envelope" style="margin-right: 0.5rem; color: var(--primary-400);"></i>
                    <strong>Email:</strong> <a href="mailto:hello@indiehacker.com" style="color: var(--primary-300); text-decoration: none;">hello@indiehacker.com</a>
                </p>
            </div>
        </div>
        <hr style="border: none; height: 1px; background: rgba(255,255,255,0.1); margin: 3rem 0;">

        <!-- Additional Footer Content -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; margin-bottom: 2rem; text-align: center;">
            <div class="fade-in-up" style="animation-delay: 0.3s;">
                <h4 style="color: white; margin-bottom: 1rem;">Newsletter</h4>
                <p style="color: var(--neutral-300); font-size: 0.875rem; margin-bottom: 1rem;">Get indie hacking tips and updates delivered to your inbox.</p>
                <div style="display: flex; gap: 0.5rem; justify-content: center;">
                    <input type="email" placeholder="Your email" style="padding: 0.5rem; border-radius: var(--radius-md); border: 1px solid var(--neutral-600); background: rgba(255, 255, 255, 0.1); color: white; flex: 1;">
                    <button class="btn-secondary" style="padding: 0.5rem 1rem;">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </div>
            <div class="fade-in-up" style="animation-delay: 0.4s;">
                <h4 style="color: white; margin-bottom: 1rem;">Resources</h4>
                <p style="color: var(--neutral-300); font-size: 0.875rem; margin-bottom: 1rem;">Free guides, templates, and tools for indie founders.</p>
                <a href="#" class="btn btn-secondary btn-sm">
                    <i class="fas fa-book" style="margin-right: 0.5rem;"></i>Explore Resources
                </a>
            </div>
            <div class="fade-in-up" style="animation-delay: 0.5s;">
                <h4 style="color: white; margin-bottom: 1rem;">Community</h4>
                <p style="color: var(--neutral-300); font-size: 0.875rem; margin-bottom: 1rem;">Join our Discord community of 10K+ indie hackers.</p>
                <a href="#" class="btn btn-secondary btn-sm">
                    <i class="fab fa-discord" style="margin-right: 0.5rem;"></i>Join Discord
                </a>
            </div>
        </div>

        <div style="text-align: center; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1);">
            <p style="color: var(--neutral-400); font-size: 0.875rem;">&copy; {{ date('Y') }} IndieHacker. All rights reserved. | Built with <i class="fas fa-heart" style="color: var(--error-500);"></i> for indie makers</p>
            <p style="color: var(--neutral-500); font-size: 0.75rem; margin-top: 0.5rem;">
                <a href="#" style="color: var(--neutral-400); text-decoration: none; margin: 0 0.5rem;">Privacy Policy</a>
                <span style="color: var(--neutral-600);">•</span>
                <a href="#" style="color: var(--neutral-400); text-decoration: none; margin: 0 0.5rem;">Terms of Service</a>
            </p>
        </div>
    </div>
</footer>