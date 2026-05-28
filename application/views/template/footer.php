<!-- Main Footer -->
  <footer class="main-footer">
    <strong>Copyright &copy; <?php echo date('Y'); ?> <a href="#">CV Ziyad Aircond Indonesia</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>SPK TOPSIS</b> v1.0
    </div>
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->

<!-- jQuery -->
<script src="<?php echo base_url('assets/plugins/jquery/jquery.min.js'); ?>"></script>
<!-- Bootstrap -->
<script src="<?php echo base_url('assets/plugins/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
<!-- DataTables & Plugins -->
<script src="<?php echo base_url('assets/plugins/datatables/jquery.dataTables.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/plugins/datatables-responsive/js/dataTables.responsive.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js'); ?>"></script>
<!-- AdminLTE -->
<script src="<?php echo base_url('assets/dist/js/adminlte.min.js'); ?>"></script>
<!-- Chart.js CDN for modern visual dashboard trend graphs -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Interactive Sidebar Filter Script -->
<script>
function filterSidebarMenu(query) {
  query = query.toLowerCase();
  const items = document.querySelectorAll('.nav-sidebar .nav-item');
  items.forEach(item => {
    // Skip nav-headers from hiding, but hide if all children are hidden
    if (item.classList.contains('nav-header')) return;
    
    const text = item.textContent.toLowerCase();
    if (text.includes(query)) {
      item.style.display = '';
    } else {
      item.style.display = 'none';
    }
  });
  
  // Clean up headers with no visible items
  const headers = document.querySelectorAll('.nav-sidebar .nav-header');
  headers.forEach(header => {
    let next = header.nextElementSibling;
    let hasVisibleSibling = false;
    while (next && !next.classList.contains('nav-header')) {
      if (next.style.display !== 'none') {
        hasVisibleSibling = true;
        break;
      }
      next = next.nextElementSibling;
    }
    header.style.display = hasVisibleSibling || query === '' ? '' : 'none';
  });
}
</script>
</body>
</html>
