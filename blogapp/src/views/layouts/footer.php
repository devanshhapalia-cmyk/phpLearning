</div><!-- /.container -->

<footer>
    <div class="container text-center">
        <p class="mb-0">&copy; <?= date('Y') ?> <?= APP_NAME ?>. Built with PHP MVC.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Auto-dismiss flash messages
    setTimeout(() => {
        document.querySelectorAll('.flash-msg').forEach(el => el.classList.remove('show'));
    }, 4000);
</script>
</body>
</html>
