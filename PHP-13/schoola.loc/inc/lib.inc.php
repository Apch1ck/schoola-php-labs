<?php
// Общие функции сайта.
function drawMenu($menu, $vertical = true) {
  $class = $vertical ? 'menu-vertical' : 'menu-horizontal';
  echo '<ul class="' . $class . '">';
  foreach ($menu as $item) {
    $href = htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8');
    $link = htmlspecialchars($item['link'], ENT_QUOTES, 'UTF-8');
    echo '<li><a href="' . $href . '">' . $link . '</a></li>';
  }
  echo '</ul>';
}

function drawTable($cols, $rows, $color) {
  // Цвет допускается в виде #RRGGBB или названия из латинских букв.
  $headerColor = preg_match('/^(?:#[0-9a-fA-F]{6}|[a-zA-Z]{1,20})$/', $color) ? $color : 'yellow';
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
