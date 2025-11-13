<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "sss", $username, $email, $password);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: login.php?success=registered");
        exit();
    } else {
        $error = "Gagal mendaftar. Username atau email sudah digunakan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register - MathLove</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #b8c0ff, #cdb4db, #ffc8dd);
      background-size: 200% 200%;
      animation: gradientMove 8s ease infinite;
    }

    @keyframes gradientMove {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .card {
      animation: fadeInUp 0.8s ease-out;
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .cute-char {
      font-size: 64px;
      animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }

    .btn {
      background: linear-gradient(90deg, #a2b9ff, #cdb4db);
      transition: all 0.3s ease;
    }

    .btn:hover {
      background: linear-gradient(90deg, #bde0fe, #cdb4db);
      transform: scale(1.05);
    }

    input:focus {
      outline: none;
      border-color: #b8c0ff;
      box-shadow: 0 0 5px #b8c0ff;
    }
  </style>
</head>
<body class="flex justify-center items-center min-h-screen">
  <div class="card bg-white p-8 rounded-2xl shadow-lg w-96 text-center relative">
    <div class="cute-char absolute -top-14 left-1/2 transform -translate-x-1/2">
      🧮
    </div>
    <h2 class="text-3xl font-bold text-purple-600 mb-4 mt-10">Buat Akun MathLove</h2>
    <p class="text-gray-600 mb-6 text-sm">Belajar matematika jadi seru dan interaktif 💖</p>

    <?php if(isset($error)): ?>
      <p class="text-red-500 mb-3"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" class="space-y-3">
      <input type="text" name="username" placeholder="Username" required class="w-full p-2 border rounded-lg">
      <input type="email" name="email" placeholder="Email" required class="w-full p-2 border rounded-lg">
      <input type="password" name="password" placeholder="Password" required class="w-full p-2 border rounded-lg">
      <button type="submit" class="btn w-full text-white py-2 rounded-lg font-semibold">✨ Daftar Sekarang ✨</button>
    </form>

    <p class="text-sm text-gray-700 mt-5">
      Sudah punya akun? 
      <a href="login.php" class="text-purple-600 hover:underline font-semibold">Login Yuk 💌</a>
    </p>
  </div>
</body>
</html>

