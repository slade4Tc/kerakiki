<?php
$instagramUrl = setting('instagram_url', '#');
$whatsappUrl = setting('whatsapp_url', '#');
$facebookUrl = setting('facebook_url', '#');
?>
</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <h3>KerakiKi</h3>
            <p>Χειροποίητα κεριά σόγιας με premium boutique αισθητική.</p>
        </div>
        <div>
            <h4>Socials</h4>
            <a href="<?= e($instagramUrl) ?>" target="_blank">Instagram</a>
            <a href="<?= e($whatsappUrl) ?>" target="_blank">WhatsApp</a>
            <a href="<?= e($facebookUrl) ?>" target="_blank">Facebook</a>
        </div>
        <div>
            <h4>Newsletter</h4>
            <form class="newsletter-dummy">
                <input type="email" placeholder="Το email σου">
                <button type="button">Εγγραφή</button>
            </form>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
<script src="/assets/js/main.js"></script>
<script src="/assets/js/animations.js"></script>
</body>
</html>
