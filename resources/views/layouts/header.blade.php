<header class="header fade-in-up">
    <div class="container">
        <h1>IndieHacker</h1>
        <p>Empowering Indie Entrepreneurs and Digital Innovators</p>
    </div>
</header>

<nav class="nav">
    <div class="container">
        <ul>
            <li><a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ url('/about') }}" class="{{ request()->is('about*') ? 'active' : '' }}">About</a></li>
            <li><a href="{{ url('/blog') }}" class="{{ request()->is('blog*') ? 'active' : '' }}">Blog</a></li>
            <li><a href="{{ url('/contact') }}" class="{{ request()->is('contact*') ? 'active' : '' }}">Contact</a></li>
        </ul>
    </div>
</nav>