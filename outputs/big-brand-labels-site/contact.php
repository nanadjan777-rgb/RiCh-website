<?php
$pageTitle='Contact'; require_once __DIR__.'/includes/header.php';
if ($_SERVER['REQUEST_METHOD']==='POST') { db()->prepare('INSERT INTO messages (name,email,subject,message) VALUES (?,?,?,?)')->execute([$_POST['name'],$_POST['email'],$_POST['subject'],$_POST['message']]); flash('success','Message sent.'); redirect('contact.php'); }
page_intro('Contact','Send a booking, support, or promotion inquiry.');
?>
<section class="section-pad"><div class="container"><form class="surface p-4 row g-3" method="post"><div class="col-md-6"><input class="form-control" name="name" required placeholder="Name"></div><div class="col-md-6"><input class="form-control" type="email" name="email" required placeholder="Email"></div><div class="col-12"><input class="form-control" name="subject" required placeholder="Subject"></div><div class="col-12"><textarea class="form-control" name="message" rows="6" required placeholder="Message"></textarea></div><div><button class="btn btn-gold">Send Message</button></div></form></div></section>
<?php require_once __DIR__.'/includes/footer.php'; ?>

