</main>

<footer class="site-footer">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="brand-roundel" aria-hidden="true">
                        <svg viewBox="0 0 64 40" width="34" height="22"><path fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round" d="M4 32 L16 16 L22 23 L30 10 L37 20 L45 12 L52 22 L60 32"/></svg>
                    </span>
                    <div>
                        <div class="brand-name text-white">TOPTIME</div>
                        <div class="brand-sub text-white-50">Holiday Apartments</div>
                    </div>
                </div>
                <p class="text-white-50 small mb-0">
                    <?= t([
                        'ru' => 'Апартаменты самозаселения в Райте у Зеефельда. Тихий дом в эпицентре лыжных и велосипедных маршрутов Тироля.',
                        'en' => 'Self check-in apartments in Reith bei Seefeld. A quiet home in the heart of Tyrolean ski and cycling routes.',
                        'de' => 'Self-Check-in Apartments in Reith bei Seefeld. Ruhiges Haus im Zentrum der Tiroler Ski- und Radwege.'
                    ]) ?>
                </p>
            </div>
            
            <div class="col-6 col-lg-2">
                <h6 class="footer-title"><?= t(['ru'=>'Навигация','en'=>'Navigate','de'=>'Navigation']) ?></h6>
                <ul class="list-unstyled footer-links">
                    <?php if (pageIsPublished('apartments')): ?>
                    <li><a href="<?= url('apartments.php') ?>"><?= t(['ru'=>'Апартаменты','en'=>'Apartments','de'=>'Apartments']) ?></a></li>
                    <?php endif; ?>
                    <?php if (pageIsPublished('guide')): ?>
                    <li><a href="<?= url('guide.php') ?>"><?= t(['ru'=>'Путеводитель','en'=>'Guide','de'=>'Reiseführer']) ?></a></li>
                    <?php endif; ?>
                    <?php if (pageIsPublished('services')): ?>
                    <li><a href="<?= url('services.php') ?>"><?= t(['ru'=>'Услуги','en'=>'Services','de'=>'Service']) ?></a></li>
                    <?php endif; ?>
                    <?php if (pageIsPublished('booking')): ?>
                    <li><a href="<?= url('booking.php') ?>"><?= t(['ru'=>'Бронирование','en'=>'Booking','de'=>'Buchung']) ?></a></li>
                    <?php endif; ?>
                </ul>
            </div>
            
            <div class="col-6 col-lg-3">
                <h6 class="footer-title"><?= t(['ru'=>'Информация','en'=>'Info','de'=>'Info']) ?></h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="<?= url('impressum.php') ?>">Impressum</a></li>
                    <li><a href="<?= url('privacy.php') ?>"><?= t(['ru'=>'Конфиденциальность','en'=>'Privacy','de'=>'Datenschutz']) ?></a></li>
                    <li><a href="<?= url('rules.php') ?>"><?= t(['ru'=>'Правила проживания','en'=>'House rules','de'=>'Hausordnung']) ?></a></li>
                </ul>
            </div>
            
            <div class="col-lg-3">
                <h6 class="footer-title"><?= t(['ru'=>'Контакты','en'=>'Contact','de'=>'Kontakt']) ?></h6>
                <p class="text-white-50 small mb-2">
                    <?= e(getSetting('address', 'Leithener Dorfstraße 9<br>6103 Reith bei Seefeld<br>Tirol, Austria')) ?>
                </p>
                <p class="text-white-50 small mb-0">
                    <a href="mailto:<?= e(getSetting('email', 'info@toptime.at')) ?>" class="text-white-50">
                        <?= e(getSetting('email', 'info@toptime.at')) ?>
                    </a>
                </p>
            </div>
        </div>
        
        <hr class="border-secondary my-4">
        
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <div class="small text-white-50">
                © <?= date('Y') ?> TOPTIME Holiday Apartments
            </div>
            <div class="small text-white-50">
                <?= t(['ru'=>'Бесконтактный отель · 24/7','en'=>'Contactless hotel · 24/7','de'=>'Kontaktloses Hotel · 24/7']) ?>
            </div>
        </div>
    </div>
</footer>

<?php if (($currentPage ?? '') !== 'booking'): ?>
<a href="<?= url('booking.php') ?>" class="sticky-book" id="sticky-book">
    <?= icon('calendar', 'me-1') ?>
    <?= t(['ru'=>'Забронировать','en'=>'Book now','de'=>'Jetzt buchen']) ?>
</a>
<?php endif; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= url('assets/js/main.js') ?>"></script>
<?php if (!empty($useLightbox)): ?>
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  if (typeof GLightbox === 'function') {
    GLightbox({ selector: '.glightbox', touchNavigation: true, loop: true });
  }
});
</script>
<?php endif; ?>
<?php require __DIR__ . '/inline_editor.php'; ?>
</body>
</html>
