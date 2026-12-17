  </main>

  <footer class="footer">Tugas Pertemuan 8 · PHP Native &amp; MySQL</footer>

  <script>
    // Konfirmasi sebelum menghapus
    document.querySelectorAll('form[data-konfirmasi]').forEach(function (form) {
      form.addEventListener('submit', function (e) {
        if (!confirm('Hapus data ' + form.dataset.nama + '?')) e.preventDefault();
      });
    });

    // Kolom NRP hanya menerima angka
    var nrp = document.getElementById('nrp');
    if (nrp) nrp.addEventListener('input', function () {
      nrp.value = nrp.value.replace(/\D/g, '');
    });
  </script>
</body>
</html>
