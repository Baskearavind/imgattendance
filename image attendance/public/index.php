<?php // public/index.php
// Simple front-end (Register & Mark Attendance)
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Image-Based Attendance</title>
<link rel="stylesheet" href="assets/style.css" />
</head>
<body>
<div class="container">
<header>
<h1>Image-Based Attendance</h1>
<nav>
<a href="#register" class="tab-link active" data-tab="register">Register</a>
<a href="#mark" class="tab-link" data-tab="mark">Mark Attendance</a>
<a href="history.php" class="right">History</a>
</nav>
</header>


<section id="register" class="tab active">
<form action="register.php" method="post" enctype="multipart/form-data" class="card">
<h2>Register Student</h2>
<label>Name
<input name="name" required maxlength="100" />
</label>
<label>Roll No
<input name="roll" required maxlength="50" />
</label>
<label>Reference Photo (JPG/PNG/WEBP)
<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" required />
</label>
<button type="submit">Save</button>
<p class="hint">Tips: Good lighting, single person, frontal face.</p>
</form>
</section>


<section id="mark" class="tab">
<form action="mark.php" method="post" enctype="multipart/form-data" class="card">
<h2>Mark Attendance</h2>
<label>Upload Photo
<input type="file" name="probe" accept="image/jpeg,image/png,image/webp" required />
</label>
<label>Match Threshold (0–64)
<input type="number" name="threshold" min="0" max="64" value="10" />
</label>
<button type="submit">Match & Mark</button>
<p class="hint">Lower threshold = stricter match (default 10).</p>
</form>
</section>
</div>


<script src="assets/script.js"></script>
</body>
</html>