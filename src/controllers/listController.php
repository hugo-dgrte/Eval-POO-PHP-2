<?php

$trips = new Models\Trip();

render('list', false, [
    'trips' => $trips->findAll(),
]);