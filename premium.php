<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

// Connect to database
$conn = new mysqli("localhost", "juma", "Jumaa@123", "football_predictions");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if user is premium
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT is_premium FROM users WHERE user_id = ?");
$stmt->bind_param("s", $user_id);
$stmt->execute();
$stmt->bind_result($is_premium);
$stmt->fetch();
$stmt->close();
$conn->close();

if (!$is_premium) {
    // Redirect non-premium users
    header("Location: homepage.php?error=not_premium");
    exit();
}
?>

<!-- Now include your HTML content for premium games -->
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Match Predictions — Style Mock</title>
  <style>
    :root{
      --bg:#0f1514;
      --panel:#1f2423;
      --muted:#3a3f3e;
      --accent:#e6b85a;
      --chip-win:#2ecc71;
      --chip-draw:#f1c40f;
      --chip-loss:#e74c3c;
      --text:#e9f0ef;
    }
    *{box-sizing:border-box}
    body{margin:0;font-family:Inter, system-ui, Arial; background:linear-gradient(180deg,#0b0f0f 0%, #333 100%); color:var(--text)}
    header{background:#0b4236;padding:18px 28px;display:flex;align-items:center;gap:18px}
    header img{height:44px}
    header nav{margin-left:auto}
    header a{color:rgba(255,255,255,0.9);margin-left:18px;text-decoration:none}

    .container{max-width:1100px;margin:28px auto;padding:0 18px}
    .card{background:var(--panel);border-radius:8px;padding:14px;margin-bottom:18px;box-shadow:0 6px 18px rgba(0,0,0,0.4);border:1px solid rgba(255,255,255,0.03)}
    .league{display:flex;align-items:center;gap:10px;font-weight:700;color:var(--accent);padding:8px 10px;border-radius:6px;background:linear-gradient(90deg, rgba(255,255,255,0.02), transparent)}
    .match-row{display:grid;grid-template-columns:120px 1fr 200px 120px;gap:12px;align-items:center;padding:14px 10px;border-radius:6px;background:linear-gradient(90deg, rgba(255,255,255,0.01), transparent);margin-top:12px}
    .time{color:var(--muted);font-size:14px;font-weight:600}
    .teams{display:flex;flex-direction:column;gap:6px}
    .team{display:flex;align-items:center;gap:12px}
    .team .name{font-weight:600}
    .form{display:flex;gap:6px}
    .chip{width:22px;height:22px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:12px;color:#fff}
    .win{background:var(--chip-win)}
    .draw{background:var(--chip-draw);color:#222}
    .loss{background:var(--chip-loss)}

    .odds{font-weight:700;text-align:center}
    .tips{display:flex;flex-direction:column;gap:8px;align-items:flex-start}
    .tip-btn{border:1px solid rgba(255,255,255,0.06);padding:6px 12px;border-radius:20px;background:transparent;color:var(--text);font-weight:600}
    .prob{font-weight:700;text-align:center}

    .bookmaker{display:flex;align-items:center;justify-content:center}
    .bookmaker img{height:36px}

    /* small screens */
    @media (max-width:880px){
      .match-row{grid-template-columns:80px 1fr}
      .odds,.tips,.prob,.bookmaker{display:none}
      .match-row .teams{margin-left:6px}
    }
  </style>
</head>
<body>
  <header>
    <img src="/mnt/data/46380629-6906-419e-8ab4-0d1605a78fcc.png" alt="logo" />
    <nav>
      <a href="#">Home</a>
      <a href="#">Predictions</a>
      <a href="#">Articles</a>
    </nav>
  </header>

  <main class="container">
    <section class="card">
      <div class="league"><img src="england.png" alt="">ENGLAD: <span style="margin-left:8px;color:var(--text);font-weight:800">Epl</span></div>

      <div class="match-row">
        <div class="time">23:00</div>
        <div class="teams">
          <div class="team">
            <div class="name"><img src="manchesteru.png" alt="">Manchester Utd</div>
            <div class="form" style="margin-left:12px">
              <div class="chip win">W</div>
              <div class="chip win">W</div>
              <div class="chip win">W</div>
              <div class="chip draw">D</div>
              <div class="chip draw">D</div>
            </div>
          </div>
          <div class="team">
            <div class="name"><img src="everton.png" alt="">Everton</div>
            <div class="form" style="margin-left:12px">
              <div class="chip win">W</div>
              <div class="chip loss">L</div>
              <div class="chip loss">L</div>
              <div class="chip draw">D</div>
              <div class="chip win">W</div>
            </div>
          </div>
        </div>

        <div class="odds">1.41</div>

        <div style="display:flex;flex-direction:column;gap:8px;align-items:flex-end">
          <button class="tip-btn">Home (1)</button>
          <div class="prob">78.13%</div>
        </div>
      </div>

    </section>

    <section class="card">
      <div class="league"><img src="italy.png" alt="">ITALY: <span style="margin-left:8px;color:var(--text);font-weight:800">Laliga</span></div>

      <div class="match-row">
        <div class="time">20:30</div>
        <div class="teams">
          <div class="team">
            <div class="name"><img src="torino.png" alt="">Torino</div>
            <div class="form" style="margin-left:12px">
              <div class="chip win">W</div>
              <div class="chip win">W</div>>
              <div class="chip draw">D</div>
              <div class="chip draw">D</div>
              <div class="chip draw">D</div>
            </div>
          </div>
          <div class="team">
            <div class="name"><img src="como.png" alt="">Como</div>
            <div class="form" style="margin-left:12px">
              <div class="chip win">W</div>
              <div class="chip win">D</div>
              <div class="chip win">W</div>
              <div class="chip win">D</div>
              <div class="chip draw">D</div>
            </div>
          </div>
        </div>

        <div class="odds">1.42</div>

        <div style="display:flex;flex-direction:column;gap:8px;align-items:flex-end">
          <button class="tip-btn">Draw (X)</button>
          <div class="prob">43.42%</div>
        </div>
      </div>
  <div class="match-row">
        <div class="time">22:45</div>
        <div class="teams">
          <div class="team">
            <div class="name"><img src="sassuolo.png" alt="">Sassuolo</div>
            <div class="form" style="margin-left:12px">
              <div class="chip draw">D</div>
              <div class="chip loss">L</div>
              <div class="chip win">W</div>
              <div class="chip loss">L</div>
            </div>
          </div>
          <div class="team">
            <div class="name"><img src="pisa.png" alt="">Pisa</div>
            <div class="form" style="margin-left:12px">
              <div class="chip draw">D</div>
              <div class="chip draw">D</div>
              <div class="chip draw">D</div>
              <div class="chip win">W</div>
            </div>
          </div>
        </div>

        <div class="odds">2.15</div>

        <div style="display:flex;flex-direction:column;gap:8px;align-items:flex-end">
          <button class="tip-btn">Home (1)</button>
          <div class="prob">41.43%</div>
        </div>
      </div>
     </section>

    

  </main>
</body>
</html>
