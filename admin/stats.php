<?php session_start(); include '../includes/header.php'; include '../includes/sidebar.php'; ?>
<div class="main"><h3>Statistiques</h3><canvas id="s"></canvas>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>new Chart(document.getElementById('s'),{type:'pie',data:{labels:['H','F'],datasets:[{data:[10,8]}]}});</script>
</div></body></html>