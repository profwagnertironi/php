<?php
  if (isset($_POST['btn-inserir'])) {
      include_once "inserir.php";
  } elseif (isset($_POST['btn-alterar'])) {
      include_once "alterar.php";
  } elseif (isset($_POST['btn-excluir'])) {
      include_once "excluir.php";
  } elseif (isset($_POST['btn-consultar'])) {
      include_once "consultar.php";
  }else {
      echo "<h1>Nenhum botão foi pressionado</h1>";
  }
?>