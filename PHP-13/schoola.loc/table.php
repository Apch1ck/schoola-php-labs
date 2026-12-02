<?php
// Форма отправляет параметры методом POST на текущую страницу.
$cols = 10;
$rows = 10;
$color = 'yellow';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
  if (isset($_POST['cols']) && is_string($_POST['cols'])) {
    $cols = min(10, abs((int) $_POST['cols'])) ?: 10;
  }
  if (isset($_POST['rows']) && is_string($_POST['rows'])) {
    $rows = min(10, abs((int) $_POST['rows'])) ?: 10;
  }
  if (isset($_POST['color']) && is_string($_POST['color'])) {
    $submittedColor = trim(strip_tags($_POST['color']));
    if (preg_match('/^(?:#[0-9a-fA-F]{6}|[a-zA-Z]{1,20})$/', $submittedColor)) {
      $color = $submittedColor;
    }
  }
}
?>
<form action="<?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? 'index.php?id=table', ENT_QUOTES, 'UTF-8') ?>" method="post">
  <label for="cols">Количество колонок:</label><br />
  <input id="cols" name="cols" type="number" min="1" max="10" value="<?= $cols ?>" /><br />
  <label for="rows">Количество строк:</label><br />
  <input id="rows" name="rows" type="number" min="1" max="10" value="<?= $rows ?>" /><br />
  <label for="color">Цвет первой строки и первого столбца:</label><br />
  <input id="color" name="color" type="text" value="<?= htmlspecialchars($color, ENT_QUOTES, 'UTF-8') ?>" /><br /><br />
  <input type="submit" value="Создать" />
</form>
<!-- Таблица -->
<?php drawTable($cols, $rows, $color); ?>
<!-- Таблица -->
