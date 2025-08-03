<?php
session_start();
$langCode = $_SESSION["lang"] ?? "th";
include("lang/lang_$langCode.php");
?>

<!DOCTYPE html>
<html lang="<?= $langCode ?>">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>LuxStay</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <header>
    <div class="language-switch">
      <a href="switch_lang.php">
        🌐 <?= strtoupper($langCode) ?>
      </a>
    </div>
    <div class="navbar">
      <div class="logo">LuxStay</div>
      <nav>
        <a href="#"><?= $lang["home"] ?></a>
        <a href="#"><?= $lang["hotels"] ?></a>
        <a href="#"><?= $lang["about"] ?></a>
        <a href="#"><?= $lang["contact"] ?></a>
      </nav>
      <div class="auth-buttons">
        <a href="login.php" class="btn-outline"><?= $lang["login"] ?></a>
        <a href="register.php" class="btn-filled"><?= $lang["register"] ?></a>
      </div>
    </div>
  </header>

  <section class="hero">
    <h1><?= $lang["searchTitle"] ?></h1>
    <p><?= $lang["searchSubtitle"] ?></p>

    <form action="search.php" method="get" class="search-box">
      <input type="text" name="destination" placeholder="<?= $lang['location'] ?>" required>
      <input type="date" name="checkin" placeholder="<?= $lang['checkin'] ?>" required>
      <input type="date" name="checkout" placeholder="<?= $lang['checkout'] ?>" required>
      <select name="guests">
        <option value="1"><?= $lang['guest1'] ?></option>
        <option value="2"><?= $lang['guest2'] ?></option>
        <option value="3"><?= $lang['guest3'] ?></option>
        <option value="4"><?= $lang['guest4'] ?></option>
      </select>
      <button type="submit"><?= $lang['search'] ?></button>
    </form>
  </section>
</body>
</html>
