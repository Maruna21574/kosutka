<?php
require_once __DIR__ . '/includes/bootstrap.php';
http_response_code(404);
$page = '404';
$noindex = true;
$title = 'Stránka sa nenašla';
include __DIR__ . '/includes/header.php';
?>
<section class="section not-found">
  <div class="container center">
    <div class="nf-code">404</div>
    <h1>Táto stránka <mark>sa ostrihala</mark></h1>
    <p class="lead">Stránku, ktorú hľadáte, sme nenašli. Možno ju premiestnili.</p>
    <a href="<?= url() ?>" class="btn btn-primary btn-lg">Späť na úvod</a>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
