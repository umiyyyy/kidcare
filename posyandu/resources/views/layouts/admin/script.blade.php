<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // helper kecil: highlight active link
    document.querySelectorAll('.nav-link').forEach(function(el){
        if (el.href === location.href) { el.classList.add('active'); }
    });
</script>
