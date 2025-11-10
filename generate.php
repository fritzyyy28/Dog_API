<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Generate Dog | HTTP Dog Gallery</title>
  <link rel="stylesheet" href="style.css">
  <!-- JavaScript for dog generation functionality -->
  <script src="script.js" defer></script>
</head>
<body>
  <!-- Include navigation bar -->
  <?php include 'navbar.php'; ?>

  <!-- Main content section for dog generation -->
  <section class="content generate">
    <div class="card">
      <h1>Generate Your HTTP Dog 🐾</h1>
      <p>Enter an HTTP code (e.g. 200, 404, 500)</p>

      <!-- Input area for HTTP code -->
      <div class="input-group">
        <input type="number" id="codeInput" placeholder="Enter HTTP Code...">
        <button onclick="generateDog()">Generate</button>
      </div>

      <!-- Container for displaying the generated dog image -->
      <div id="dogResult" class="dog-display"></div>
    </div>
  </section>

  <!-- Footer section -->
  <footer>
    <p>© 2025 HTTP Dog Gallery</p>
  </footer>
</body>
</html>