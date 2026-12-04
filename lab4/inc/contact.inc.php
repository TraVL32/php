<h3>Адрес</h3>
<address>123456 Орёл, улица Комсомольская, дом 95</address>
<h3>Задайте вопрос</h3>
<form action="<?= htmlspecialchars($formAction) ?>" method="post">
  <p>
    <label for="subject">Тема письма</label><br>
    <input id="subject" name="subject" type="text" size="50">
  </p>
  <p>
    <label for="body">Содержание</label><br>
    <textarea id="body" name="body" cols="50" rows="10"></textarea>
  </p>
  <button type="submit">Отправить</button>
</form>

