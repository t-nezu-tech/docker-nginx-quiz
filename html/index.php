<?php
echo "<h1>Takashi PHP Test</h1>";
?>

<p id="clock"></p>

<script>
function updateClock() {
  const now = new Date();

  const formatted =
    now.getFullYear() + "-" +
    String(now.getMonth() + 1).padStart(2, '0') + "-" +
    String(now.getDate()).padStart(2, '0') + " " +
    String(now.getHours()).padStart(2, '0') + ":" +
    String(now.getMinutes()).padStart(2, '0') + ":" +
    String(now.getSeconds()).padStart(2, '0');

  document.getElementById("clock").textContent = formatted;
}

// 初回実行
updateClock();

// 1秒ごとに更新
setInterval(updateClock, 1000);
</script>
