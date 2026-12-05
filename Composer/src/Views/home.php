<?php

declare(strict_types=1);

/** @var \App\Models\Message $message */

?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>MVC – zalążek</title>
</head>
<body>
    <h1><?= htmlspecialchars($message->text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h1>
</body>
</html>
