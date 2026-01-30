  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets/img/apple-icon.png') }}" />
  <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}" />
  <title>Home</title>

  <!-- Fonts and Icons -->
  <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900" />
  <link href="{{ asset('assets/css/quill.css') }}" rel="stylesheet" />
  <link href="{{ asset('assets/css/nucleo-icons.css') }}" rel="stylesheet" />
  <link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />
  <link href="{{ asset('assets/css/nucleo-icons.css') }}" rel="stylesheet" />
  <link rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
  <link href="{{ asset('assets/css/material-dashboard.css') }}" rel="stylesheet" />

  <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
  <!-- Font Awesome icons (free version)-->
  <!-- Google fonts-->
  <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
  <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700" rel="stylesheet" type="text/css" />
  <!-- Core theme CSS (includes Bootstrap)-->
  <link href="{{ asset('assets/css/styles.css') }}" rel="stylesheet" />
  {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> --}}

  <style>
      .message-box {
          position: fixed;
          top: 50%;
          left: 50%;
          transform: translate(-50%, -50%);
          background: #4CAF50;
          /* green */
          color: white;
          padding: 15px 30px;
          border-radius: 8px;
          font-size: 18px;
          font-family: 'Poppins', sans-serif;
          text-align: center;
          box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
          z-index: 9999;
          opacity: 1;
          transition: opacity 0.6s ease;
      }

      .error {
          color: red;
          font-family: Poppins;
          font-size: 14px;
      }

      .alert {
          margin-top: 10px;
          text-align: center;
          margin-left: 5px;
          margin-right: 5px;
      }
  </style>
  <script src={{ asset('assets/js/quill.js') }}></script>
  <script src={{ asset('assets/js/core/popper.min.js') }}></script>
  <script src={{ asset('assets/js/core/bootstrap.min.js') }}></script>
  <script src={{ asset('assets/js/plugins/perfect-scrollbar.min.js') }}></script>
  <script src={{ asset('assets/js/plugins/smooth-scrollbar.min.js') }}></script>
  <!-- Bootstrap core JS-->
  <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
  {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script> --}}
  <script src="{{ asset('assets/js/scripts.js') }}"></script>
  <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>
  <script>
      setTimeout(() => {
          document.querySelectorAll('.alert').forEach(msg => {
              msg.style.opacity = "0";
              setTimeout(() => msg.remove(), 600);
          });
      }, 3000);
  </script>
