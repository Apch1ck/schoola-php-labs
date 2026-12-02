<?php
// Размер таблицы по умолчанию: от 1 до 10 строк и столбцов.
$cols = 10;
$rows = 10;
$color = '#dbeafe';

// Поля формы позволяют вызвать ту же функцию с другими параметрами.
if (isset($_GET['cols']) && is_string($_GET['cols'])) {
  $requestedCols = filter_var($_GET['cols'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 10]]);
  if ($requestedCols !== false) {
    $cols = $requestedCols;
  }
}
if (isset($_GET['rows']) && is_string($_GET['rows'])) {
  $requestedRows = filter_var($_GET['rows'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 10]]);
  if ($requestedRows !== false) {
    $rows = $requestedRows;
  }
}
if (isset($_GET['color']) && is_string($_GET['color']) && preg_match('/^#[0-9a-fA-F]{6}$/', $_GET['color'])) {
  $color = $_GET['color'];
}

function drawTable($cols, $rows, $color) {
  $headerColor = preg_match('/^#[0-9a-fA-F]{6}$/', $color) ? $color : '#dbeafe';
  echo '<table class="multiplication-table" style="--header-color: ' . htmlspecialchars($headerColor, ENT_QUOTES, 'UTF-8') . ';">';
  for ($row = 1; $row <= $rows; $row++) {
    echo '<tr>';
    for ($col = 1; $col <= $cols; $col++) {
      $value = $row * $col;
      if ($row === 1) {
        echo '<th scope="col">' . $value . '</th>';
      } elseif ($col === 1) {
        echo '<th scope="row">' . $value . '</th>';
      } else {
        echo '<td>' . $value . '</td>';
      }
    }
    echo '</tr>';
  }
  echo '</table>';
}
?>
<!DOCTYPE html>
<html>

<head>
  <title>Таблица умножения</title>
  <meta charset="utf-8" />
  <link rel="stylesheet" href="style.css" />
</head>

<body>

  <div id="header">
    <!-- Верхняя часть страницы -->
    <img src="logo.svg" width="187" height="29" alt="Наш логотип" class="logo" />
    <span class="slogan">приходите к нам учиться</span>
    <!-- Верхняя часть страницы -->
  </div>

  <div id="content">
    <!-- Заголовок -->
    <h1>Таблица умножения</h1>
    <!-- Заголовок -->
    <!-- Область основного контента -->
    <form action='' method='get'>
      <label>Количество колонок: </label>
      <br />
      <input name='cols' type='number' min='1' max='10' value="<?= $cols ?>" />
      <br />
      <label>Количество строк: </label>
      <br />
      <input name='rows' type='number' min='1' max='10' value="<?= $rows ?>" />
      <br />
      <label>Цвет: </label>
      <br />
      <input name='color' type='color' value="<?= htmlspecialchars($color, ENT_QUOTES, 'UTF-8') ?>" />
      <br />
      <br />
      <input type='submit' value='Создать' />
    </form>
    <!-- Таблица -->
    <?php drawTable($cols, $rows, $color); ?>
    <!-- Таблица -->
    <!-- Область основного контента -->
  </div>
  <div id="nav">
    <h2>Навигация по сайту</h2>
    <!-- Меню -->
    <ul>
      <li><a href='index.php'>Домой</a>
      </li>
      <li><a href='about.php'>О нас</a>
      </li>
      <li><a href='contact.php'>Контакты</a>
      </li>
      <li><a href='table.php'>Таблица умножения</a>
      </li>
      <li><a href='calc.php'>Калькулятор</a>
      </li>
    </ul>
    <!-- Меню -->
  </div>
  <div id="footer">
    <!-- Нижняя часть страницы -->
    &copy; Супер Мега Веб-мастер, 2000 &ndash; 2021
    <!-- Нижняя часть страницы -->
  </div>
</body>

</html>