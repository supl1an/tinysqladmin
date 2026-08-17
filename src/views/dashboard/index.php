<?php

/** @var array $databases */
?>

<h2>Databases</h2>
<ul>
    <?php foreach ($databases as $db): ?>
        <li>
            <a href="index.php?view=database&name=<?= $db ?>">
                <?= $db ?>
            </a>
        </li>
    <?php endforeach; ?>

</ul>