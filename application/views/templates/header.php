<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="en-US" dir="ltr" data-navigation-type="default" data-navbar-horizontal-shape="default">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- ===============================================-->
  <!--    Document Title-->
  <!-- ===============================================-->
  <title><?php echo $pageTitle ?? 'Welcome to CodeIgniter'; ?></title>
  <base href="<?php echo base_url(); ?>" />
  <!-- ===============================================-->
  <!--    Favicons-->
  <!-- ===============================================-->
  <link rel="apple-touch-icon" sizes="180x180" href="assets/img/favicons/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicons/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="assets/img/favicons/favicon-16x16.png">
  <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicons/favicon.ico">
  <link rel="manifest" href="assets/img/favicons/manifest.json">
  <meta name="msapplication-TileImage" content="assets/img/favicons/mstile-150x150.png">
  <meta name="theme-color" content="#ffffff">
  <script src="assets/vendors/simplebar/simplebar.min.js"></script>
  <script src="assets/js/config.js"></script>

  <!-- ===============================================-->
  <!--    Stylesheets-->
  <!-- ===============================================-->

  <!-- <link href="assets/vendors/choices/choices.min.css" rel="stylesheet"> -->
  <!-- <link href="assets/vendors/flatpickr/flatpickr.min.css" rel="stylesheet"> -->


  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
  <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700;800;900&amp;display=swap" rel="stylesheet">
  <link href="assets/vendors/simplebar/simplebar.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
  <link href="assets/css/theme.min.css" type="text/css" rel="stylesheet">
  <link href="assets/css/user.min.css" type="text/css" rel="stylesheet">

  <script src="assets/vendors/jquery/jquery.min.js"></script>

  <!-- Toastify -->
  <link href="assets/vendors/toastify/toastify.min.css" type="text/css" rel="stylesheet">
  <script src="assets/vendors/toastify/toastify.js"></script>

</head>

<style>
  .table-responsive::-webkit-scrollbar {
    width: 8px;
    height: 8px;
  }

  .table-responsive::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 0px;
  }

  .table-responsive::-webkit-scrollbar-thumb {
    background-color: #CCD0D3;
    border-radius: 0px;
  }

  .table-responsive::-webkit-scrollbar-thumb:hover {
    background-color: #646E78;
  }
</style>

<body>
  <!-- ===============================================-->
  <!--    Main Content-->
  <!-- ===============================================-->
  <main class="main" id="top">

    <!-- side menubar start -->
    <?php include('side_menubar.php') ?>
    <!-- side menubar end -->
    <!-- top navbar start -->
    <?php include('top_navbar.php') ?>
    <!-- top navbar end -->
    <script>
      var navbarTopShape = window.config.config.phoenixNavbarTopShape;
      var navbarPosition = window.config.config.phoenixNavbarPosition;
      var body = document.querySelector('body');
      // var navbarDefault = document.querySelector('#navbarDefault');

      var documentElement = document.documentElement;
      var navbarVertical = document.querySelector('.navbar-vertical');

      // navbarDefault.removeAttribute('style');
      navbarVertical.removeAttribute('style');

      var navbarTopStyle = window.config.config.phoenixNavbarTopStyle;
      var navbarTop = document.querySelector('.navbar-top');
      if (navbarTopStyle === 'darker') {
        navbarTop.setAttribute('data-navbar-appearance', 'darker');
      }

      var navbarVerticalStyle = window.config.config.phoenixNavbarVerticalStyle;
      var navbarVertical = document.querySelector('.navbar-vertical');
      if (navbarVerticalStyle === 'darker') {
        navbarVertical.setAttribute('data-navbar-appearance', 'darker');
      }
    </script>
    <div id="container" class="content">
      <?php echo $contents; ?>
      <!-- footer start -->
      <?php include('footer.php'); ?>
      <!-- footer end -->
    </div>
  </main><!-- ===============================================-->
  <!--    End of Main Content-->
  <!-- ===============================================-->
  <div style="display: none;">
    <?php include('theme_customizer.php'); ?>
  </div>

  <!-- Universal Image View Modal -->
  <div class="modal fade" id="imageViewModal" tabindex="-1" aria-labelledby="imageViewLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow-none" style="background-color: transparent;">
        <div class="modal-body p-0 text-center">
          <img id="modalImage" alt="Preview" class="img-fluid rounded-3" style="max-height: 85vh; object-fit: contain;">
        </div>
      </div>
    </div>
  </div>

  <!-- ===============================================-->
  <!--    JavaScripts-->
  <!-- ===============================================-->
  <script src="assets/vendors/popper/popper.min.js"></script>
  <script src="assets/vendors/bootstrap/bootstrap.min.js"></script>
  <script src="assets/vendors/anchorjs/anchor.min.js"></script>
  <script src="assets/vendors/is/is.min.js"></script>
  <script src="assets/vendors/fontawesome/all.min.js"></script>
  <script src="assets/vendors/lodash/lodash.min.js"></script>
  <script src="assets/vendors/list.js/list.min.js"></script>
  <script src="assets/vendors/feather-icons/feather.min.js"></script>
  <script src="assets/vendors/dayjs/dayjs.min.js"></script>

  <!-- <script src="assets/vendors/choices/choices.min.js"></script> -->
  <!-- <script src="assets/vendors/flatpickr/flatpickr.min.js"></script> -->

  <script src="assets/js/phoenix.js"></script>

  <script>
    document.addEventListener('input', function(e) {
      if (e.target.classList.contains('int-input')) {
        e.target.value = e.target.value.replace(/[^0-9]/g, '');
      }
    });

    document.querySelectorAll(".date-input").forEach(dateInput => {
      dateInput.addEventListener("click", () => {
        if (dateInput.showPicker) {
          dateInput.showPicker(); // Chrome, Edge
        } else {
          dateInput.focus(); // Safari, Firefox fallback
        }
      });
    });

    function image_view(imageUrl) {
      document.getElementById('modalImage').src = imageUrl;
      var modal = new bootstrap.Modal(document.getElementById('imageViewModal'));
      modal.show();
    }

    function toastify(statuscode, message, duration = 1000) {
      let bgColor = "#333"; // Default

      if (statuscode.toLowerCase() == "txn") {
        bgColor = "#4CAF50";
      } else if (statuscode.toLowerCase() == "err") {
        bgColor = "#FF3E3E";
      } else {
        bgColor = "#FFA500";
      }

      Toastify({
        text: message,
        duration: duration,
        close: true,
        gravity: "top",
        position: "right",
        stopOnFocus: true,
        style: {
          background: bgColor,
          color: "#fff",
          fontWeight: "bold"
        }
      }).showToast();
    }
  </script>

</body>

</html>