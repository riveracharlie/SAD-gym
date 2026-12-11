<?php
$title = 'Kiosk';
$base = '';
require __DIR__ . '/includes/head.php';
?>

<body class="bg-dark text-light">
  <main class="min-vh-100 d-flex flex-column align-items-center justify-content-center p-3 text-center">


    <p class="text-uppercase fw-semibold text-warning small mb-2" style="letter-spacing:.2em">
      WELCOME!
    </p>

    <h1 class="display-1 fw-bold mb-2">SOUTH GYM</h1>
    <p class="lead text-secondary mb-5">Enter your name to check in.</p>

    <form class="w-100" style="max-width:42rem" action="kiosk-welcome.php" method="get" role="search">
      <div class="input-group input-group-lg shadow">
        <input
          type="search"
          class="form-control border-0"
          name="name"
          placeholder="Your name"
          aria-label="Your name"
          autocomplete="off"
          autofocus
          required>
        <button class="btn btn-warning fw-semibold px-4" type="submit">Check In</button>
      </div>
    </form>
    <p class="text-secondary small mt-4 mb-0">
      Can't find your name? Please ask the front desk.
    </p>

  </main>
  <?php require __DIR__ . '/includes/scripts.php'; ?>
</body>

</html>