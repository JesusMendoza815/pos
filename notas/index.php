<?php 
require "methods.php"; 
require "header.php";
?>
<main>
  <form action="">
    <label for="title">Titulo</label>
    <input type="text" name="title" id="title" required>
    <input type="text" name="content" id="content" required>
    <input type="submit" value="Guardar" class="btn-save" placeholder="Escribe tu nota">
  </form>

  <ul>
    <?php foreach ($data as $note) {
      $title = $note["title"];
      $content = $note["content"];
      echo "<li>$title: $content</li>";
    } ?>
  </ul>

</main>
<?php require "footer.php" ?>