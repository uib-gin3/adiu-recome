<?php
// About page with the meaning of the name and the purpose of the application
require_once __DIR__ . '/app/session.php';

$pageTitle = t('about.title');
$currentPage = 'about';
require __DIR__ . '/app/header.php';
?>
    <article>
      <h1><?php echo t('about.heading'); ?></h1>
      <p><?php echo t('about.text'); ?></p>
      <p><?php echo t('about.batch'); ?></p>
    </article>
<?php
require __DIR__ . '/app/footer.php';
