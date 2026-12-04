<!DOCTYPE html>
<html lang="fr">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="assets/css/style.css">
	<?php if (!empty($css)) { ?>
		<link rel="stylesheet" href="assets/css/<?= $css ?>.css">
	<?php } ?>
	<title><?= isset($title) ? $title : '' ?></title>
</head>
<body>
	<header>
        <nav>
            <a href="list" class="nav-brand">
                <i class="fa-solid fa-compass"></i> TripPlanner
            </a>
            <div class="nav-links">
                <a href="list">Accueil</a>
                <a href="create">Nouveau voyage</a>
            </div>
        </nav>
    </header>
	<main>
		<?= $content ?>
	</main>
	<footer>
    <p>&copy; 2026 TripPlanner - Planificateur d'itinéraires de voyage</p>
	</footer>
	<script>
		function addStep() {
    const container = document.getElementById('steps-container');
    const stepItem = document.createElement('div');
    stepItem.className = 'step-item';
    stepItem.innerHTML = `
        <input type="text" name="step_destination[]" placeholder="Destination (ex: Kyoto)" required>
        <input type="text" name="step_duration[]" placeholder="Durée (ex: 3 jours)" required>
        <button type="button" class="btn btn-danger btn-small" onclick="removeStep(this)">✕</button>
    `;
    container.appendChild(stepItem);
}

function removeStep(button) {
    const container = document.getElementById('steps-container');
    if (container.children.length > 1) {
        button.parentElement.remove();
    } else {
        alert('Un voyage doit contenir au moins une étape.');
    }
}
	</script>
</body>
</html>