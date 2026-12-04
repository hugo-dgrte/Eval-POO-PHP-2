<?php ob_start() ?>

<h1>Supprimer</h1>

<p>Voulez-vous vraiment supprimer le voyage </p>
<span class="error"><?= isset($error['global']) ? $error['global'] : ''?></span>

<form action="" method="post">
	<a class="btn btn-warning" href="/">Annuler</a>
	<button class="btn btn-danger" type="submit">Supprimer</button>
</form>

<?php
render('default', true, [
	'title' => 'Accueil',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>