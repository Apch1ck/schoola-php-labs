# PHP-13 — подключаемые файлы и маршруты

Готовый сайт находится в папке schoola.loc. Для Open Server скопируйте эту папку в C:\OSPanel\home\ и откройте http://schoola.loc/.

## Что показать

- Главная: http://schoola.loc/
- О сайте: http://schoola.loc/index.php?id=about
- Контакты: http://schoola.loc/index.php?id=contact
- Таблица: http://schoola.loc/index.php?id=table
- Калькулятор: http://schoola.loc/index.php?id=calc

На странице таблицы введите количество колонок и строк от 1 до 10 и цвет, например orange или #ffcc00. После отправки формы POST таблица перестроится, а введённые значения останутся в полях.

## Как устроен сайт

- inc/lib.inc.php хранит функции drawMenu() и drawTable().
- inc/data.inc.php задаёт дату, приветствие и массив ссылок меню.
- inc/top.inc.php, menu.inc.php, bottom.inc.php и index.inc.php хранят повторно используемые части страницы.
- index.php подключает эти файлы, читает параметр GET id и выбирает содержимое и заголовок через switch.
- about.php, contact.php, calc.php и table.php теперь содержат только основную часть страницы. table.php принимает POST и вызывает drawTable().

Параметр id обрабатывается как строка и выбирается только из известных значений. Текст для HTML выводится с экранированием, а размеры таблицы ограничены значениями от 1 до 10.