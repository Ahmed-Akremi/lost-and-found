<?php $minimalLayout = $minimalLayout ?? false; ?>
<?php if (!$minimalLayout): ?>
    </main>
    <footer class="site-footer">

    </footer>
<?php endif; ?>
<script>
    document.querySelectorAll('.toast').forEach((toast) => {
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(-20px)';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    });
</script>
</body>
</html>
