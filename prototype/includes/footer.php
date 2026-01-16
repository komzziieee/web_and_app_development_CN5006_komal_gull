<footer class="footer">
    <div class="footer-content">
        <div class="footer-section">
            <h4>Metropolitan College</h4>
            <p>Excellence in Higher Education</p>
            <p>Athens, Greece</p>
        </div>
        <div class="footer-section">
            <h4>Quick Links</h4>
            <a href="<?php echo $base_url ?? '../'; ?>index.php#about">About Us</a>
            <a href="<?php echo $base_url ?? '../'; ?>index.php#campus">Campus</a>
            <a href="<?php echo $base_url ?? '../'; ?>index.php#map">Location</a>
        </div>
        <div class="footer-section">
            <h4>Contact</h4>
            <p>+30 21 3333 0300</p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> Metropolitan College Athens. All rights reserved.</p>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php if (isset($include_leaflet) && $include_leaflet): ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""></script>
<?php endif; ?>

<script src="<?php echo $base_url ?? '../'; ?>js/main.js"></script>
</body>
</html>