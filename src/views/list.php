<?php ob_start() ?>

<h1>Tous les voyages</h1>
<div class="grid">

    <?php foreach($trips as $trip) : ?>
    <article class="card">
        <h2><?= htmlspecialchars($trip['title'])?></h2>
        <div class="card-info">
            <span class="badge ete"><?= htmlspecialchars($trip['season'])?></span>
            <span><i class="fa-solid fa-wallet"></i><?= htmlspecialchars($trip['budget'])?> €</span>
        </div>
        <p class="description"><?=htmlspecialchars( $trip['description'])?></p>
        <div class="actions">
            <a href="/details?id=<?= htmlspecialchars($trip['id'])?>" class="btn btn-primary">Voir l'itinéraire</a>
        </div>
    </article>
    <?php endforeach ?>
</div>

<?php
render('default', true, [
	'title' => 'Accueil',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>