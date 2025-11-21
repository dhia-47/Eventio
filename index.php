<?php
include "inc/db.php";

// Fetch events
$stmt = $conn->prepare("SELECT * FROM events ORDER BY date ASC");
$stmt->execute();
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Event Pass Generator</title>
<link rel="stylesheet" href="assets/style.css">
<style>
hr { border: 0; border-top: 1px solid rgba(255,255,255,0.1); margin: 30px 0; }
.section-title { text-align:center; color:#6ee7b7; margin-bottom:16px; font-size:18px; }
#viewPass input[type=text] { width: calc(100% - 120px); display:inline-block; margin-right:8px; }
#viewPass button { display:inline-block; }
</style>
</head>
<body>
<main class="container">
<h1>Générateur de Pass Événementiel</h1>

<form id="passForm" action="pass.php" method="post" enctype="multipart/form-data">
  <label>Nom complet
    <input type="text" name="fullname" placeholder="Ex: Ahmed Ben Ali" required>
  </label>

  <label>Rôle
    <select name="role" id="roleSelect" required>
      <option value="participant">Participant</option>
      <option value="vip">VIP</option>
      <option value="staff">Staff</option>
    </select>
  </label>

  <label>Événement
    <select name="event_id" required>
      <option value="">-- Sélectionner un événement --</option>
      <?php foreach($events as $event): ?>
        <option value="<?php echo $event['id']; ?>">
          <?php echo htmlspecialchars($event['name'].' | '.$event['date'].' | '.$event['location']); ?>
        </option>
      <?php endforeach; ?>
    </select>
  </label>

  <label>Photo (facultative)
    <input type="file" name="photo" accept="image/*">
  </label>

  <div class="actions">
    <button type="submit">Générer le pass</button>
  </div>
</form>

<hr>

<div class="section-title">Voir mon pass existant</div>
<form id="viewPass" action="pass.php" method="get">
  <input type="text" name="code" placeholder="Ex: PASS_5f8c9b7..." required>
  <button type="submit">Voir mon Pass</button>
</form>

</main>
</body>
</html>
