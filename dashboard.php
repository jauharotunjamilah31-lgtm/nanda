<?php
include __DIR__ . '/auth.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - MathLove</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

    body {
      font-family: 'Poppins', sans-serif;
      overflow-x: hidden;
      background: linear-gradient(135deg, #cdb4db, #bde0fe, #a2d2ff);
      background-size: 300% 300%;
      animation: bgmove 12s ease infinite;
    }

    @keyframes bgmove {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .float {
      animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-12px); }
    }

    .fade-in {
      animation: fadeIn 1.5s ease-out forwards;
      opacity: 0;
    }

    @keyframes fadeIn {
      to { opacity: 1; }
    }

    .bubble {
      position: absolute;
      bottom: -100px;
      background: rgba(255,255,255,0.6);
      border-radius: 50%;
      animation: bubbleUp 10s infinite ease-in;
    }

    @keyframes bubbleUp {
      0% { transform: translateY(0) scale(1); opacity: 1; }
      100% { transform: translateY(-800px) scale(1.3); opacity: 0; }
    }

    .star {
      position: absolute;
      width: 5px;
      height: 5px;
      background: white;
      border-radius: 50%;
      animation: twinkle 2s infinite ease-in-out alternate;
    }

    @keyframes twinkle {
      from { opacity: 0.3; transform: scale(1); }
      to { opacity: 1; transform: scale(1.4); }
    }

    .btn-logout {
      position: absolute;
      top: 20px;
      right: 20px;
      background: linear-gradient(90deg, #b8c0ff, #cdb4db);
      color: white;
      font-weight: 600;
      padding: 10px 20px;
      border-radius: 9999px;
      transition: all 0.3s ease;
    }

    .btn-logout:hover {
      background: linear-gradient(90deg, #cdb4db, #ffc8dd);
      transform: scale(1.05);
      box-shadow: 0 0 12px rgba(255,255,255,0.6);
    }

    .btn-answer {
      background: linear-gradient(90deg, #b8c0ff, #cdb4db);
      transition: all 0.3s ease;
      color: white;
      padding: 0.5rem;
      border-radius: 0.5rem;
      font-weight: 600;
    }

    .btn-answer:hover {
      background: linear-gradient(90deg, #cdb4db, #ffc8dd);
      transform: scale(1.05);
      box-shadow: 0 0 8px rgba(255,255,255,0.6);
    }
  </style>
</head>
<body class="relative min-h-screen flex flex-col items-center justify-center text-center text-gray-800">

  <!-- Tombol Logout di pojok kanan atas -->
  <a href="logout.php" class="btn-logout">Logout 💖</a>

  <!-- Awan animasi -->
  <div class="absolute top-10 left-20 text-6xl float">☁️</div>
  <div class="absolute top-20 right-20 text-7xl float" style="animation-delay:1s;">☁️</div>

  <!-- Karakter lucu -->
  <div class="text-8xl mb-4 animate-bounce">🧮</div>

  <h1 class="text-4xl font-bold text-purple-700 mb-2 fade-in">Halo, <?= htmlspecialchars($_SESSION['username']); ?>! 🌸</h1>
  <p class="text-lg mb-6 fade-in" style="animation-delay:0.5s;">Selamat datang di <span class="font-semibold text-purple-600">MathLove</span> — dunia belajar yang seru & penuh warna 🎨</p>

  <!-- Game MathLove -->
  <div class="bg-white p-6 rounded-xl shadow-lg mt-10 w-96 mx-auto">
    <h2 class="text-2xl font-bold text-purple-600 mb-4">Mini Game Math 🧮</h2>
    <div class="text-xl mb-2">Score: <span id="score">0</span></div>
    <div class="text-lg mb-4" id="question">Memuat soal...</div>
    <div id="answers" class="grid grid-cols-2 gap-3"></div>
  </div>

  <!-- gelembung -->
  <?php for($i=0; $i<15; $i++){ ?>
    <div class="bubble" style="
      left: <?= rand(0,100) ?>%;
      width: <?= rand(20,60) ?>px;
      height: <?= rand(20,60) ?>px;
      animation-delay: <?= rand(0,10) ?>s;
    "></div>
  <?php } ?>

  <!-- bintang -->
  <?php for($i=0; $i<30; $i++){ ?>
    <div class="star" style="
      top: <?= rand(0,100) ?>%;
      left: <?= rand(0,100) ?>%;
      animation-delay: <?= rand(0,3) ?>s;
    "></div>
  <?php } ?>

<script>
let score = 0;

function generateQuestion() {
    const a = Math.floor(Math.random()*10)+1;
    const b = Math.floor(Math.random()*10)+1;
    const op = ['+', '-', '*'][Math.floor(Math.random()*3)];
    let answer;
    if(op === '+') answer = a+b;
    if(op === '-') answer = a-b;
    if(op === '*') answer = a*b;
