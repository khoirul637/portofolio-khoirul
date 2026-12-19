<?php include 'includes/header.php'; ?>
<section id="informasi">
<section class="hero">
  <div class="raksasa" aria-hidden="true">PORTFOLIO</div>
  <?php if (file_exists(__DIR__.'/assets/foto.png')): ?><img class="foto" src="assets/foto.png" alt="Foto <?= $nama ?>"><?php endif; ?>
  <div class="intro">
    <span class="halo">Halo, saya</span>
    <h1><?= $nama ?></h1>
    <p class="ketik" data-teks="<?= htmlspecialchars($peran) ?>"><?= htmlspecialchars($peran) ?></p>
    <p><?= $bio ?></p>
  </div>
  <ul class="stat"><?php foreach($stat as [$a,$t]): ?><li<?= mb_strlen($a)>4 ? ' class="stat-teks"' : '' ?>><b><?= h($a) ?></b><span><?= h($t) ?></span></li><?php endforeach; ?></ul>
</section>
<div class="dua">
  <section><h2>Pendidikan & keahlian</h2>
  <?php foreach($pendidikan as [$th,$s,$j]): ?><p><b><?= $s ?></b><br><?= $j ?> <em><?= $th ?></em></p><?php endforeach; ?>
  <?php foreach($skill as [$s,$n,$logo]): ?>
<div class="bar muncul"><?php $w=preg_split('/\s+/',trim($s)); $ini=h(mb_strtoupper(count($w)>1 ? mb_substr($w[0],0,1).mb_substr($w[1],0,1) : mb_substr($s,0,2))); $lokal=substr($logo,-4)==='.svg'; if($logo && (!$lokal || is_file(__DIR__.'/'.$logo))): ?><img src="<?= $lokal ? $logo : "https://cdn.jsdelivr.net/gh/devicons/devicon@v2.16.0/icons/$logo/$logo-original.svg" ?>" alt="" width="30" height="30" data-ini="<?= $ini ?>" onerror="this.outerHTML='&lt;span class=lencana&gt;'+this.dataset.ini+'&lt;/span&gt;'"><?php else: ?><span class="lencana"><?= $ini ?></span><?php endif; ?><span><?= $s ?></span><em><?= $n ?>%</em><i><u style="width:<?= $n ?>%"></u></i></div>
<?php endforeach; ?></section>
  <section><h2>Cara kerja analisis</h2><ol class="proses"><?php foreach($proses as [$j,$d]): ?><li class="muncul"><b><?= $j ?></b><br><?= $d ?></li><?php endforeach; ?></ol></section>
</div>

</section>
<section id="achievement">
<h2 class="judul">Achievement</h2>
<?php
  // posisi titik di peta (persen) dihitung otomatis dari jumlah tahun
  $tahun=array_keys($achievement); $n=count($tahun); $ys=[68,28,60,34,66];
  $pt=[]; foreach($tahun as $i=>$th){ $pt[]=[$n>1 ? 14+$i*(72/($n-1)) : 50, $ys[$i%5]]; }
  $d="M0,".$pt[0][1]." L".$pt[0][0].",".$pt[0][1];
  for($i=1;$i<$n;$i++){ $mx=($pt[$i-1][0]+$pt[$i][0])/2; $d.=" C$mx,".$pt[$i-1][1]." $mx,".$pt[$i][1]." ".$pt[$i][0].",".$pt[$i][1]; }
  $d.=" L100,".$pt[$n-1][1];
?>
<p class="petunjuk">Klik titik tahun di peta untuk melihat prestasinya.</p>
<div class="peta muncul">
  <svg viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true"><path d="<?= $d ?>" vector-effect="non-scaling-stroke"/></svg>
  <?php foreach($tahun as $i=>$th): ?>
  <button class="titik" data-tahun="<?= h($th) ?>" aria-expanded="false" aria-controls="th-<?= h($th) ?>" style="left:<?= $pt[$i][0] ?>%;top:<?= $pt[$i][1] ?>%"><i></i><b><?= h($th) ?></b></button>
  <?php endforeach; ?>
</div>
<?php foreach($achievement as $th=>$daftar): ?>
<div class="rincian" id="th-<?= h($th) ?>" hidden>
  <h3>Prestasi <?= h($th) ?></h3>
  <ul><?php foreach($daftar as [$p,$pos,$pen]): ?>
    <li><b><?= h($p) ?></b><span class="posisi"><?= h($pos) ?></span><small><?= h($pen) ?></small></li>
  <?php endforeach; ?></ul>
</div>
<?php endforeach; ?>
</section>
<section id="organisasi">
<h2 class="judul">Organisasi</h2>
<p class="petunjuk">Klik salah satu organisasi di layar untuk melihat peranku.</p>
<div class="monitor muncul">
  <div class="layar">
    <div class="menu-org">
      <?php foreach($organisasi as $i=>[$nm,$peran,$per,$img,$ds]): ?>
      <button data-org="<?= $i ?>"><b><?= h($nm) ?></b><small><?= h($per) ?></small></button>
      <?php endforeach; ?>
    </div>
    <?php foreach($organisasi as $i=>[$nm,$peran,$per,$img,$ds]): ?>
    <div class="detail-org" id="org-<?= $i ?>" hidden>
      <figure><?php if($img && file_exists(__DIR__.'/'.$img)): ?><img src="<?= h($img) ?>" alt="<?= h($nm) ?>"><?php else: ?><span><?= h(mb_substr($nm,0,2)) ?></span><?php endif; ?></figure>
      <div>
        <small><?= h($per) ?></small>
        <h3><?= h($nm) ?></h3>
        <em><?= h($peran) ?></em>
        <p><?= h($ds) ?></p>
        <button class="kembali" type="button">&#8592; Semua organisasi</button>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <div class="kaki" aria-hidden="true"></div>
</div>
</section>
<section id="proyek">
<h2 class="judul">Proyek</h2>
<div class="rak"><?php foreach($proyek as [$j,$k,$link,$img]): ?>
<a class="gantung" href="<?= h($link) ?>" target="_blank" rel="noopener noreferrer"><div class="thumb"><?php if($img && file_exists(__DIR__.'/'.$img)): ?><img src="<?= h($img) ?>" alt="<?= h($j) ?>" loading="lazy"><?php else: ?><span><?= h($j) ?></span><?php endif; ?></div><h3><?= h($j) ?></h3><p><?= h($k) ?></p></a>
<?php endforeach; ?></div>
<div class="tombol"><button data-arah="-1" aria-label="Geser ke kiri">&#8592;</button><button data-arah="1" aria-label="Geser ke kanan">&#8594;</button></div>
</section>
<section id="kontak">
<h2 class="judul">Open to New Collaborations</h2>
<p>Saya terbuka untuk proyek dan kolaborasi baru.</p>
<ul class="kontak">
<li><a href="mailto:<?= $email ?>"><?= $email ?></a></li>
<li><a href="https://wa.me/<?= $wa ?>">WhatsApp</a></li>
<li><a href="<?= $linkedin ?>" target="_blank" rel="noopener">LinkedIn</a></li>
<li><a href="<?= $github ?>">GitHub</a></li>
<li><?= $kota ?></li>
</ul>

</section>
<?php include 'includes/footer.php'; ?>
