<footer>
  <div class="container footer-inner">
    <div>© <span id="year"></span> Wedding Management System. </div>
    <div class="footer-links">
      <span>PHP + MySQL (Simple)</span>
    </div>
  </div>
</footer>

<script src="assets/js/common.js"></script>
<?php if (isset($page_script) && $page_script): ?>
<script src="<?php echo htmlspecialchars($page_script); ?>"></script>
<?php endif; ?>
</body>
</html>
