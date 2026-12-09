<section class="hero"><div class="wrap two"><div>
<span class="pill">Cooking made easy, for every stage of life</span>
<h1>Cook with confidence. Eat with joy.</h1>
<p class="lead">Tested recipes in easy-to-read print, ebooks you can keep, and relaxed live cooking classes, designed for home cooks aged 45 and over.</p>
<p><a class="btn" href="/recipes">Browse recipes</a> <a class="btn alt" href="/classes">Join a class</a></p></div>
<div class="art"><?= photo($RECIPES[0][0],'Freshly prepared home-cooked meal','hero-photo') ?></div></div></section>
<section class="sec"><div class="wrap"><h2>Fresh from our kitchen</h2><div class="grid3">
<?php foreach (array_slice($RECIPES,0,6) as $r): ?><article class="card"><div class="img"><?= photo($r[0],$r[1]) ?></div><div class="pad"><small><?= e($r[2]) ?></small><h3><?= e($r[1]) ?></h3><p><?= e($r[4]) ?></p><p class="meta"><?= e($r[3]) ?></p></div></article><?php endforeach; ?></div></div></section>
<section class="sec tint"><div class="wrap"><h2>Ebooks to keep forever</h2><div class="grid4">
<?php foreach ($EBOOKS as $b): ?><article class="card"><div class="img"><?= photo($b[0],$b[1]) ?></div><div class="pad"><h3><?= e($b[1]) ?></h3><p><?= e($b[2]) ?></p><b><?= $b[3] ?></b></div></article><?php endforeach; ?></div></div></section>
<section class="sec"><div class="wrap"><h2>Why home cooks choose us</h2><div class="grid3">
<div class="card pad"><div class="feature-photo"><?= photo($RECIPES[1][0],'Large-print cookbook pages and home cooking') ?></div><h3>Large, clear print</h3><p>Every recipe is laid out with big text, simple steps and generous spacing.</p></div>
<div class="card pad"><div class="feature-photo"><?= photo($RECIPES[4][0],'Fresh wholesome ingredients') ?></div><h3>Wholesome choices</h3><p>Heart-friendly, low-sodium and diabetic-friendly options are clearly labeled.</p></div>
<div class="card pad"><div class="feature-photo"><?= photo($CLASSES[0][0],'Friendly cooking class') ?></div><h3>Friendly support</h3><p>Questions? Call or email us. A real person will answer.</p></div></div></div></section>
<section class="sec tint"><div class="wrap"><h2>What our readers say</h2><div class="grid3">
<blockquote class="card pad">“The stew was foolproof and the large print made it so easy to follow.”<br><b>Linda R., Ohio</b></blockquote>
<blockquote class="card pad">“I finally learned to bake bread. The class pace was perfect.”<br><b>Robert M., Pennsylvania</b></blockquote>
<blockquote class="card pad">“Heart-Smart Kitchen changed our dinners. Delicious, not boring.”<br><b>Carol and Jim T., Virginia</b></blockquote></div>
<p class="meta">Sample testimonials. Replace with real customer reviews before launch.</p></div></section>
