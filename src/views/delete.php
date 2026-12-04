<?php ob_start() ?>

<?php
render('default', true, [
	'title' => 'Accueil',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>