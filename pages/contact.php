<?php $sent=false; $err='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 $n=trim($_POST['name']??''); $m=trim($_POST['email']??''); $s=trim($_POST['subject']??''); $b=trim($_POST['message']??'');
 if (!empty($_POST['website'])) { $sent=true; } // honeypot
 elseif ($n===''||!filter_var($m,FILTER_VALIDATE_EMAIL)||$b==='') $err='Please complete all required fields with a valid email.';
 else { $h="From: no-reply@".($_SERVER['HTTP_HOST']??'localhost')."\r\nReply-To: ".str_replace(["\r","\n"],'',$m);
  @mail(EMAIL,'Website enquiry: '.str_replace(["\r","\n"],'',$s),"Name: $n\nEmail: $m\n\n$b",$h); $sent=true; } }
?>
<section class="sec"><div class="wrap two"><div><h1>Contact Us</h1><p class="lead">We reply within one business day.</p>
<p><b>Open Field Media LLC</b><br><?= e(ADDR) ?></p><p><span class="contact-mark" aria-hidden="true">☎</span> <a href="tel:+13046847836"><?= PHONE ?></a><br><span class="contact-mark" aria-hidden="true">✉</span> <a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a></p><p>Hours: Mon–Fri, 9:00 AM–5:00 PM ET</p></div>
<div><?php if ($sent): ?><div class="card pad"><h3>Thank you!</h3><p>Your message has been sent.</p></div><?php else: ?>
<?php if ($err) echo '<p class="errmsg">'.e($err).'</p>'; ?>
<form method="post" class="card pad"><label>Name *<input name="name" required></label><label>Email *<input type="email" name="email" required></label>
<label>Subject<input name="subject" value="<?= e($_GET['subject']??'') ?>"></label><label>Message *<textarea name="message" rows="5" required></textarea></label>
<input class="hp" name="website" tabindex="-1" autocomplete="off"><button class="btn">Send message</button></form><?php endif; ?></div></div></section>
