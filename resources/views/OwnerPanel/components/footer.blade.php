<script>
    const sidebar = document.getElementById("sidebar");
    const closeBtn = document.getElementById("closeBtn");
    const openBtn = document.getElementById("openBtn");

    closeBtn.addEventListener("click", () => {
        sidebar.classList.add("-translate-x-full");
    });

    openBtn.addEventListener("click", () => {
        sidebar.classList.remove("-translate-x-full");
    });
</script>

</body>

</html>