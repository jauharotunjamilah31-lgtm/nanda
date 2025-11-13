<?php
session_start();
session_destroy();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Logout - MathLove</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #cdb4db, #ffc8dd, #bde0fe);
      background-size: 200% 200%;
      animation: gradientMove 6s ease infinite;
    }
    @keyframes gradientMove {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }
    .fade-out {
      animation: fadeOut 2s ease forwards;
    }
    @keyframes fadeOut {
      to { opacity: 0; transform: scale(0.9); }
    }
  </style>
</head>
<body class="flex justify-center items-center min-h-screen text-center">
  <div id="bye" class="bg-white p-8 rounded-2xl shadow-lg w-96 fade-in">
    <div class="text-6xl mb-3 animate-bounce">👋</div>
    <h1 class="text-2xl font-bold text-purple-600 mb-2">Sampai jumpa lagi!</h1>
    <p class="text-gray-600 mb-4">Kamu sudah logout dari <b>MathLove</b> 💖</p>
    <a href="login.php" class="bg-blue-400 text-white px-4 py-2 rounded-lg hover:bg-blue-500 transition">Kembali ke Login</a>
  </div>

  <script>
    setTimeout(() => {
      document.getElementById('bye').classList.add('fade-out');
      setTimeout(() => window.location.href = 'login.php', 1800);
    }, 2500);
  </script>
</body>
</html>


