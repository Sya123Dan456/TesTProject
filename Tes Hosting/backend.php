<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nama = htmlspecialchars($_POST["nama"]);
  echo "<h2>Halo, $nama! Terima kasih telah mengirimkan data.</h2>";
}
?>