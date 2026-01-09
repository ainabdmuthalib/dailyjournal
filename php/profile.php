<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Profile</title>
    <link rel="stylesheet" href="../css/stylesheet.css" />
    <link rel="stylesheet" href="../css/responsive.css" />
    <link rel="stylesheet" href="../css/profile.css" />
    <link
      rel="stylesheet"
      href="https://use.fontawesome.com/releases/v5.6.3/css/all.css"
      integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/"
      crossorigin="anonymous"
    />
  </head>
  <body>
    <header>
      <a href="../index.html" class="logo">Daily Journal</a>
      <div class="toggle" onclick="toggleMenu();"></div>
      <ul class="menu">
        <li class="menu-profile"><a href="../php/profile.php">Profile</a></li>
        <li class="menu-create"><a href="../php/create.php">Create</a></li>
        <li class="menu-journals"><a href="../php/journals.php">Journal</a></li>
      </ul>
    </header>
    <section class="bg">
      <div class="profile-container">
          <h3>Ain Binti Abd Muthalib</h3>
          <h3>2022646248</h3>
          <h3>RCDCS2405A</h3>
      </div>
      <div class="profile-img">
        <img src="../img/profile.PNG" alt="Profile Picture">
      </div>
    </section>

    <div class="footer">&copy; 2024 Ain Binti Abd Muthalib</div>

    <script src="../js/profile.js"></script>
  </body>
</html>