<?php ob_start() ?>

<div class="form-card">
    <h1>Modifier le voyage</h1>
    <form action="#" method="POST">
        <div class="form-group">
            <label for="title">Titre du voyage <span>*</span></label>
            <input type="text" id="title" name="title" required placeholder="Ex: Road trip en Islande">
        </div>
        <div class="form-group">
            <label for="description">Description <span>*</span></label>
            <textarea id="description" name="description" required
                placeholder="Présentez l'ambiance et les points forts du voyage..."></textarea>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="season">Saison idéale <span>*</span></label>
                <select id="season" name="season" required>
                    <option value="">— Sélectionnez —</option>
                    <option value="printemps">Printemps</option>
                    <option value="ete">Été</option>
                    <option value="automne">Automne</option>
                    <option value="hiver">Hiver</option>
                </select>
            </div>
            <div class="form-group">
                <label for="budget">Budget estimé (€) <span>*</span></label>
                <input type="number" id="budget" name="budget" required min="1" placeholder="Ex: 1500">
            </div>
        </div>
        <h2 class="section-title">Étapes du voyage</h2>
        <div id="steps-container">
            <div class="step-item">
                <input type="text" name="step_destination[]" placeholder="Destination (ex: Kyoto)" required>
                <input type="text" name="step_duration[]" placeholder="Durée (ex: 3 jours)" required>
                <button type="button" class="btn btn-danger btn-small" onclick="removeStep(this)">✕</button>
            </div>
        </div>
        <button type="button" class="btn btn-success btn-small" onclick="addStep()"
            style="margin-top: 0.5rem;">+ Ajouter une étape</button>
        <div class="actions">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="liste.html" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<?php
render('default', true, [
	'title' => 'Accueil',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>