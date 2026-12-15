<?php require_once __DIR__.'/includes/config.php'; $page_slug='committee-meetings-calendar'; $title='Committee Meetings Calendar | Lycoming Arts'; $description=''; require __DIR__.'/includes/header.php'; ?>
<section class="page-heading calendar-heading"><div><p class="eyebrow">Lycoming Arts</p><h1>Committee Meetings Calendar</h1></div><a class="button calendar-switch" href="<?=e($base)?>/events">Events Calendar</a></section>
<section class="calendar-full calendar-contained" aria-label="Committee meetings calendar"><!-- Elfsight Event Calendar | Committee Meetings Calendar -->
<script src="https://elfsightcdn.com/platform.js" async></script><div class="elfsight-app-0bc84e03-cae3-41fa-ac47-51e8569405d2" data-elfsight-app-lazy></div></section>

<?php require __DIR__.'/includes/footer.php'; ?>
