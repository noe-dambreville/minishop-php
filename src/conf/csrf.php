<?php
function jetonCsrf()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

function champCsrf()
{
    return '<input type="hidden" name="csrf" value="' . jetonCsrf() . '">';
}

function csrfValide()
{
    $jetonRecu = $_POST['csrf'] ?? null;

    return is_string($jetonRecu) && isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $jetonRecu);
}
