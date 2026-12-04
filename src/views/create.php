<?php ob_start() ?>

<div class="form-card">
    <h1>Nouveau voyage</h1>
	<span class="error"><?= isset($error['global']) ? $error['global'] : ''?></span>
    <form action="#" method="POST">
        <div class="form-group">
            <label for="title">Titre du voyage <span>*</span></label>
            <input type="text" id="title" name="title" required placeholder="Ex: Road trip en Islande" value="<?= isset($_POST['title']) ? $_POST['title'] : ''?>">
			<span class="error"><?= isset($error['title']) ? $error['title'] : ''?></span>
        </div>
        <div class="form-group">
            <label for="description">Description <span>*</span></label>
            <textarea id="description" name="description" required
                placeholder="Présentez l'ambiance et les points forts du voyage..." value="<?= isset($_POST['description']) ? $_POST['description'] : ''?>"></textarea>
				<span class="error"><?= isset($error['description']) ? $error['description'] : ''?></span>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="season">Saison idéale <span>*</span></label>
                <select id="season" name="season" required >
                    <option value="">— Sélectionnez —</option>
                    <option value="printemps">Printemps</option>
                    <option value="ete">Été</option>
                    <option value="automne">Automne</option>
                    <option value="hiver">Hiver</option>
                </select>
				<span class="error"><?= isset($error['season']) ? $error['season'] : ''?></span>
            </div>
            <div class="form-group">
                <label for="budget">Budget estimé (€) <span>*</span></label>
                <input type="number" id="budget" name="budget" required min="1" placeholder="Ex: 1500" value="<?= isset($_POST['title']) ? $_POST['budget'] : ''?>">
				<span class="error"><?= isset($error['budget']) ? $error['global'] : ''?></span>
            </div>
        </div>
        <h2 class="section-title">Étapes du voyage</h2>
        <div id="steps-container">
            <div class="step-item">
                <input type="text" name="destination" placeholder="Destination (ex: Kyoto)"  value="<?= isset($_POST['title']) ? $_POST['destination'] : ''?>">
                <input type="text" name="duration" placeholder="Durée (ex: 3 jours)"  value="<?= isset($_POST['title']) ? $_POST['duration'] : ''?>">
				<?= isset($error['duration']) ? $error['duration'] : ''?></span>
                <button type="button" class="btn btn-danger btn-small" onclick="removeStep(this)">✕</button>
            </div>
        </div>
        <button type="button" class="btn btn-success btn-small" onclick="addStep()"
            style="margin-top: 0.5rem;">+ Ajouter une étape</button>
        <div class="actions">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="/" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<?php
render('default', true, [
	'title' => 'Création d\'un voyage',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>