<?php

$trip = new Models\Trip();
$step = new Models\Step();

$error = [];

if (isset($_GET['id'])) {
    try {
        $trip->setId($_GET['id']);
    } catch (\Exception $e) {
        $error['id'] = $e->getMessage();
    }

    if (!empty($_POST) && empty($error)) {

	try {
		$trip->setTitle($_POST['title']);
	} catch (\Exception $e) {
		$error['title'] = $e->getMessage();
	}
	try {
		$trip->setDescription($_POST['description']);
	} catch (\Exception $e) {
		$error['description'] = $e->getMessage();
	}
	try {
		$trip->setSeason($_POST['season']);
	} catch (\Exception $e) {
		$error['season'] = $e->getMessage();
	}
	try {
		$trip->setBudget($_POST['budget']);
	} catch (\Exception $e) {
		$error['budget'] = $e->getMessage();
	}

	if (empty($error)) {
		if ($trip->create()) {
			redirectTo('/');
		} else {
			$error['global'] = 'Echec de l\'enregistrement';
		}
	}
}
}

render('create', false, [
	'error' => $error,
]);
