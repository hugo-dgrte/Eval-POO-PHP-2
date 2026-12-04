<?php

$trips = new Models\Trip();

$error = [];

if (isset($_GET['id'])) {
    try {
        $trips->setId($_GET['id']);
    } catch (\Exception $e) {
        $error['id'] = $e->getMessage();
    }

    if (empty($error)) {
        if ($_SERVER["REQUEST_METHOD"] == "POST" ) {
            $trips->update();
            redirectTo('/');
        }
    } else {
    $error['global'] = 'Echec de la suppression';
    }
}

render('edit', false, [
	'error' => $error,
]);
