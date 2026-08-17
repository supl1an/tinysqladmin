<?php

/** @var array $databases */
?>

<h1>Databases</h1>

<ul>

    <?php foreach ($databases as $db): ?>

        <li>

            <a href="
index.php?
controller=Dashboard
&action=tables
&database=<?= $db ?>
">

                <?= $db ?>

            </a>

        </li>

    <?php endforeach; ?>

</ul>