<?php

declare(strict_types=1);

use Entity\Poster;
use Entity\Exception\EntityNotFoundException;
use Entity\Exception\ParameterException;

try {

    if (!isset($_GET['posterId']) || !ctype_digit($_GET['posterId'])) {
        throw new ParameterException("Mauvais paramètre");
    }

    $posterId = intval($_GET['posterId']);
    header('Content-type: image/jpeg', true, 200);
    $cover =  Poster::findById($posterId);
    echo $cover -> getJpeg();

} catch (ParameterException) {
    http_response_code(400);
} catch (EntityNotFoundException) {
    http_response_code(404);
} catch (Exception) {
    http_response_code(500);
}

