<footer class="site-footer mt-5">
 <div class="container py-4 d-flex flex-column flex-md-row justify-content-between gap-2">
  <div><strong>KickBook Cirebon</strong><div class="small text-secondary">Booking lapangan mini soccer jadi lebih mudah.</div></div>
  <div class="small text-secondary">© <?= date('Y') ?> KickBook Cirebon · Project Sistem Informasi</div>
 </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= isset($isAdminPage) && $isAdminPage ? '../assets/app.js' : 'assets/app.js' ?>"></script>
</body></html>
