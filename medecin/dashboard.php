<?php session_start(); include '../includes/header.php'; include '../includes/sidebar.php'; ?>
<div class="main"><h3>Dashboard Médecin</h3>
    <canvas id="c"></canvas>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        new Chart(document.getElementById('c'),{type:'bar',data:{labels:['Lun','Mar','Mer'],datasets:[{data:[3,5,2]}]}});
    </script></div></body></html>