<?php
include 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Password salah! 😢";
        }
    } else {
        $error = "Email belum terdaftar. 🥺";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login - MathLove</title>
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
      font-size: 60px;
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
      box-shadow: 0 0 10px #cdb4db;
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
      🐰
    </div>

    <h2 class="text-3xl font-bold text-purple-600 mb-4 mt-10">Login ke MathLove</h2>
    <p class="text-gray-600 mb-6 text-sm">Yuk lanjut belajar bareng! 💖</p>

    <?php if(isset($error)): ?>
      <p class="text-red-500 mb-3"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if(isset($_GET['success']) && $_GET['success'] == 'registered'): ?>
      <p class="text-green-500 mb-3">Akun berhasil dibuat! Silakan login 💕</p>
    <?php endif; ?>

    <form method="POST" class="space-y-3">
      <input type="email" name="email" placeholder="Email" required class="w-full p-2 border rounded-lg">
      <input type="password" name="password" placeholder="Password" required class="w-full p-2 border rounded-lg">
      <button type="submit" class="btn w-full text-white py-2 rounded-lg font-semibold">🌸 Login Sekarang 🌸</button>
    </form>

    <p class="text-sm text-gray-700 mt-5">
      Belum punya akun? 
      <a href="register.php" class="text-purple-600 hover:underline font-semibold">Daftar Yuk 💌</a>
    </p>
  </div>
</body>
</html>
