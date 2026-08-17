<?php

/** @var array $databases */
/** @var array $tables */
/** @var string|null $selectedDatabase */
?>

<ul>
    <?php foreach ($databases as $database): ?>

        <li class="database">

            <a href="?view=database&name=<?= urlencode($database) ?>">
                <?= htmlspecialchars($database) ?>
            </a>

            <?php if ($database === $selectedDatabase): ?>

                <ul class="tables">

                    <?php foreach ($tables as $table): ?>

                        <li>
                            <a href="?view=table&database=<?= urlencode($database) ?>&table=<?= urlencode($table) ?>">
                                <?= htmlspecialchars($table) ?>
                            </a>
                        </li>

                    <?php endforeach; ?>

                </ul>

            <?php endif; ?>

        </li>

    <?php endforeach; ?>

</ul>

<div class="sidebar-nav">
    <a href="?view=logout" class="logout-btn btn">Logout</a>
    <a href="?view=sql" class="sql-btn btn">SQL</a>
</div>