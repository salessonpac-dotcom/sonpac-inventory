
  <footer class="main-footer">
    <div class="pull-right hidden-xs">
      <b>Version</b> 0.1.0
    </div>
  </footer>

  <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->

<script type="text/javascript">
  (function() {
    function hideAlert($el) {
      $el.stop(true, true).fadeOut(300, function() { $(this).remove(); });
    }

    // X button dismiss
    $(document).on('click', '.alert .close, [data-dismiss="alert"]', function(e) {
      e.preventDefault();
      e.stopPropagation();
      hideAlert($(this).closest('.alert'));
    });

    // Auto-dismiss + sessionStorage guard (prevents re-showing on browser back)
    $('.content-wrapper .alert').each(function() {
      var $alert = $(this);
      var key = 'flash__' + $alert.text().trim().substring(0, 50);
      if (sessionStorage.getItem(key)) {
        $alert.remove(); // already seen this message, hide instantly
      } else {
        sessionStorage.setItem(key, '1');
        setTimeout(function() { hideAlert($alert); }, 3000);
      }
    });
  })();
</script>

</body>
</html>
