        <footer class="footer">
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-center text-sm-left d-block d-sm-inline-block">Copyright © 2023<a href="#" target="_blank" class="ml-1">Parul Hospital Ivf</a>. All rights reserved.</span>
          </div>
        </footer>
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->

  <!-- base:js -->
  <script src="<?php echo base_url(); ?>vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page-->
  <script src="<?php echo base_url(); ?>vendors/flot/jquery.flot.js"></script>
  <script src="<?php echo base_url(); ?>vendors/flot/jquery.flot.resize.js"></script>
  <script src="<?php echo base_url(); ?>vendors/chart.js/Chart.min.js"></script>
  <script src="<?php echo base_url(); ?>vendors/jquery-validation/jquery.validate.min.js"></script>
  <script src="<?php echo base_url(); ?>vendors/bootstrap-maxlength/bootstrap-maxlength.min.js"></script>
  <!-- End plugin js for this page-->
  <!-- inject:js -->
  <script src="<?php echo base_url(); ?>js/off-canvas.js"></script>
  <script src="<?php echo base_url(); ?>js/hoverable-collapse.js"></script>
  <script src="<?php echo base_url(); ?>js/template.js"></script>
  <script src="<?php echo base_url(); ?>js/settings.js"></script>
  <script src="<?php echo base_url(); ?>js/todolist.js"></script>
  <!-- endinject -->
 <script src="<?php echo base_url(); ?>vendors/datatables.net/jquery.dataTables.js"></script>
  <script src="<?php echo base_url(); ?>vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script>
  <script>
      (function($) {
  'use strict';
  $(function() {
    $('#order-listing').DataTable({
      "aLengthMenu": [
        [5, 10, 15, -1],
        [5, 10, 15, "All"]
      ],
      "iDisplayLength": 10,
      "language": {
        search: ""
      }
    });
    $('#order-listing').each(function() {
      var datatable = $(this);
      // SEARCH - Add the placeholder for Search and Turn this into in-line form control
      var search_input = datatable.closest('.dataTables_wrapper').find('div[id$=_filter] input');
      search_input.attr('placeholder', 'Search');
      search_input.removeClass('form-control-sm');
      // LENGTH - Inline-Form control
      var length_sel = datatable.closest('.dataTables_wrapper').find('div[id$=_length] select');
      length_sel.removeClass('form-control-sm');
    });
  });
})(jQuery);
  </script>
  <script src="<?php echo base_url(); ?>vendors/jquery-validation/jquery.validate.min.js"></script>
  <script src="<?php echo base_url(); ?>vendors/bootstrap-maxlength/bootstrap-maxlength.min.js"></script>
   <script src="<?php echo base_url(); ?>js/form-validation.js"></script>
  <script src="<?php echo base_url(); ?>js/bt-maxLength.js"></script>
  <!-- Custom js for this page-->
  <script src="<?php echo base_url(); ?>js/form-validation.js"></script>
  <script src="<?php echo base_url(); ?>js/bt-maxLength.js"></script>
  <script src="<?php echo base_url(); ?>js/dashboard.js"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta/js/bootstrap.min.js"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.9/summernote-bs4.js"></script>
    <script>
        $('textarea#summernote').summernote({
        placeholder: 'Description',
        tabsize: 2,
        height: 100,
  toolbar: [
        ['style', ['style']],
        ['font', ['bold', 'italic', 'underline', 'clear']],
        // ['font', ['bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript', 'clear']],
        //['fontname', ['fontname']],
       // ['fontsize', ['fontsize']],
        ['color', ['color']],
        ['para', ['ul', 'ol', 'paragraph']],
        ['height', ['height']],
        ['table', ['table']],
        ['insert', ['link', 'picture', 'hr']],
        //['view', ['fullscreen', 'codeview']],
        ['help', ['help']]
      ],
      });
    </script>
  <!-- End custom js for this page-->
</body>

</html>

