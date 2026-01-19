<header id="main-header">
    <div class="header-container">
        <div class="logo">
            <img src="https://placehold.co/100x40/lightgreen/white?text=Logo" alt="Praxis Logo">
        </div>
        
        <nav class="main-nav">
            <ul>
                <li><a href="?page=welcome" class="<?= (!isset($_GET['page']) || $_GET['page'] === 'welcome') ? 'active' : '' ?>">Willkommen</a></li>
                <li><a href="?page=physiotherapy" class="<?= (isset($_GET['page']) && $_GET['page'] === 'physiotherapy') ? 'active' : '' ?>">Physiotherapie</a></li>
                <li><a href="?page=about" class="<?= (isset($_GET['page']) && $_GET['page'] === 'about') ? 'active' : '' ?>">Über uns</a></li>
                <li><a href="?page=contact" class="<?= (isset($_GET['page']) && $_GET['page'] === 'contact') ? 'active' : '' ?>">Kontakt</a></li>
            </ul>
        </nav>
        
        <div class="contact-button">
            <a href="tel:+495171588512">
                <span class="phone-icon">📞</span>
                <span class="phone-number">+49 5171 588512</span>
            </a>
        </div>
    </div>
</header>
