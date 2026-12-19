<?php require_once __DIR__.'/../data.php'; ?>
<!DOCTYPE html>
<html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Portofolio <?= $nama ?></title>
<link rel="icon" type="image/png" href="assets/favicon.png">
<link href="https://fonts.googleapis.com/css2?family=Anton&family=Caveat:wght@600&family=Inter:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head><body>
<nav><a class="merek" href="#informasi"><img src="assets/logo.png" alt="Logo" width="38" height="38"><b><?= $nama ?></b></a><div>
<?php foreach (["informasi"=>"Informasi","achievement"=>"Achievement","organisasi"=>"Organisasi","proyek"=>"Proyek","kontak"=>"Kontak"] as $id=>$l): ?>
<a href="#<?= $id ?>"><?= $l ?></a>
<?php endforeach; ?>
</div></nav><main>
