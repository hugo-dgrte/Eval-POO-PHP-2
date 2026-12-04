<?php ob_start() ?>

<div class="trip-card">
    <div class="trip-header">
        <h1><?= htmlspecialchars($trip['title'])?></h1>
        <div class="trip-meta">
            <span class="badge ete"><?= htmlspecialchars($trip['season'])?></span>
            <span><i class="fa-solid fa-wallet"></i> Budget estimé : <strong><?= htmlspecialchars($trip['budget'])?> €</strong></span>
        </div>
    </div>
    <div class="section">
        <h2>Description</h2>
        <p class="description">
            <?= htmlspecialchars($trip['description'])?>
        </p>
    </div>
    <div class="section">
        <h2>Étapes de l'itinéraire</h2>
        <ul class="steps-list">
            <?php foreach($steps as $step) : ?>
            <li>
                <span class="step-destination"><?= htmlspecialchars($step['destination'])?></span>
                <span class="step-duration"><i class="fa-regular fa-calendar"></i><?= htmlspecialchars($step['duration'])?></span>
            </li>
            <?php endforeach ?>
        </ul>
    </div>
    <div class="actions">
        <a href="/" class="btn btn-secondary">← Retour</a>
        <a href="/edit?id=<?= htmlspecialchars($trip['id']) ?>" class="btn btn-warning">Modifier</a>
        <a href="/delete?id=<?= htmlspecialchars($trip['id']) ?>" class="btn btn-danger">Supprimer</a>
    </div>
</div>

<?php
render('default', true, [
	'title' => 'Accueil',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>