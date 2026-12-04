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
            $trips->delete();
            redirectTo('/');
        }
    } else {
    $error['global'] = 'Echec de la suppression';
    }
}

render('delete', false, [
	'error' => $error,
]);
