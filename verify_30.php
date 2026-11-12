<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/MovieModel.php';

$m = (new MovieModel())->getMovieById(30);
print_r($m);

