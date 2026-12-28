</main>

  <span class="border"></span>
  <footer class="container py-4">
    <p class="text-secondary text-center">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    const html = document.documentElement;

    html.setAttribute("data-bs-theme", localStorage.getItem("theme") || "light");

    document.querySelectorAll("[data-theme]").forEach((lien) => {
      lien.addEventListener("click", (e) => {
        e.preventDefault();
        const theme = lien.dataset.theme;
        html.setAttribute("data-bs-theme", theme);
        localStorage.setItem("theme", theme);
      });
    });
  </script>
</body>
</html>