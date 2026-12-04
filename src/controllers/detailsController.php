<?php

$trips = new Models\Trip();
$steps = new Models\Step();

$trip = false;
$step = false;
$error = [];

if (isset($_GET['id'])) {
    try {
        $trips->setId($_GET['id']);
        $steps->setId($_GET['id']);
    } catch (\Exception $e) {
        $error['id'] = $e->getMessage();
    }

    if (empty($error)) {
        $trip = $trips->findById();
        $step = $steps->findAllByTripId();
    } if (empty($trip) || empty($step) ) {
        redirectTo('/');
    } {
			
		}
} else {
    redirectTo('/');
}

render('details', false, [
    'trip' => $trip,
    'steps' => $step,
	'error' => $error,
]);
