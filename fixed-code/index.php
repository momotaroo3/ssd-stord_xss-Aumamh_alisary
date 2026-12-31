<?php
// 1. حماية الكوكيز ومنع الجافاسكريبت من سرقتها (Cookie Hardening)
ini_set('session.cookie_httponly', 1);
session_start();

// 2. سياسة أمان المحتوى (CSP)
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src https://fonts.gstatic.com; script-src 'self'");

// 3. الاتصال بقاعدة البيانات
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SecureBank — Feedback Wall</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
  :root{--bg:#eef2f9;--card:#ffffff;--primary:#2451b8;--primary-dark:#1a3b8c;--text:#1f2430;--muted:#6b7280;--border:#e6e9f0;}
  *{box-sizing:border-box;}
  body{margin:0;font-family:'Inter',system-ui,-apple-system,sans-serif;background:linear-gradient(180deg,#f4f7ff 0%,#eef2f9 100%);color:var(--text);min-height:100vh;padding:40px 16px;}
  .wrap{max-width:640px;margin:0 auto;}
  header.site{display:flex;align-items:center;gap:12px;margin-bottom:28px;}
  .logo{width:48px;height:48px;border-radius:14px;background:linear-gradient(135deg,var(--primary),var(--primary-dark));display:flex;align-items:center;justify-content:center;font-size:24px;color:#fff;box-shadow:0 6px 16px rgba(36,81,184,.35);}
  header.site h1{font-size:20px;margin:0;}
  header.site p{margin:2px 0 0;color:var(--muted);font-size:13px;}
  .card{background:var(--card);border-radius:18px;padding:24px;box-shadow:0 2px 10px rgba(20,30,60,.06);border:1px solid var(--border);margin-bottom:24px;}
  .card h2{font-size:15px;margin:0 0 16px;color:var(--text);}
  input,textarea{width:100%;padding:12px 14px;border-radius:12px;border:1.5px solid var(--border);font-family:inherit;font-size:14px;margin-bottom:12px;background:#fafbfe;resize:vertical;}
  input:focus,textarea:focus{outline:none;border-color:var(--primary);background:#fff;}
  button{background:linear-gradient(135deg,var(--primary),var(--primary-dark));color:#fff;border:none;padding:12px 22px;border-radius:12px;font-weight:600;font-size:14px;cursor:pointer;}
  button:hover{opacity:.92;}
  .section-title{font-size:13px;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.05em;margin:0 0 14px 4px;}
  .comment{display:flex;gap:12px;padding:16px;background:var(--card);border-radius:16px;border:1px solid var(--border);margin-bottom:12px;}
  .avatar{width:38px;height:38px;border-radius:50%;flex-shrink:0;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:14px;background:linear-gradient(135deg,#7c6cf5,#4451d6);}
  .comment .body{flex:1;}
  .comment .name{font-weight:600;font-size:14px;}
  .comment .time{color:var(--muted);font-size:12px;margin-left:8px;font-weight:400;}
  .comment .text{margin-top:4px;font-size:14px;line-height:1.5;color:#333;}
  .badge{display:inline-block;font-size:11px;background:#e3f6e8;color:#1f7a3d;padding:2px 8px;border-radius:20px;margin-left:8px;font-weight:600;}
</style>
</head>
<body>
<div class="wrap">
  <header class="site">
    <div class="logo">🏦</div>
    <div>
      <h1>SecureBank</h1>
      <p>Customer Feedback Wall <span class="badge">FIXED</span></p>
    </div>
  </header>

  <div class="card">
    <h2>Share your feedback</h2>
    <form method="POST" action="add_comment.php">
      <input type="text" name="username" placeholder="Your name" required>
      <textarea name="comment" rows="3" placeholder="Write a comment..." required></textarea>
      <button type="submit">Post comment</button>
    </form>
  </div>

  <p class="section-title">Recent comments</p>
  <?php
  $result = $conn->query("SELECT username, comment, created_at FROM comments ORDER BY id DESC");
  while ($row = $result->fetch_assoc()) {
      // FIX: escape everything before echoing into HTML
      $safeName    = htmlspecialchars($row['username'], ENT_QUOTES, 'UTF-8');
      $safeComment = htmlspecialchars($row['comment'], ENT_QUOTES, 'UTF-8');
      $safeTime    = htmlspecialchars($row['created_at'], ENT_QUOTES, 'UTF-8');
      $initial     = strtoupper(substr($safeName, 0, 1));
      echo "<div class='comment'>";
      echo "<div class='avatar'>$initial</div>";
      echo "<div class='body'>";
      echo "<span class='name'>$safeName</span>";
      echo "<span class='time'>$safeTime</span>";
      echo "<div class='text'>$safeComment</div>";
      echo "</div></div>";
  }
  ?>
</div>
</body>
</html>