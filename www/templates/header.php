<?php
$header_classes = 'header';
if (basename($_SERVER['SCRIPT_NAME']) !== 'index.php') {
    $header_classes .= ' header--line';
}
?>
<header class="<?php echo $header_classes; ?>">
  <div class="container">
    <a class="logo" href="./index.php">
      <img class="logo__img" src="./images/logo.svg" alt="Логотип" />
      <span class="logo__text">Галактический вестник</span>
    </a>
  </div>
</header>