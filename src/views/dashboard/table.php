<?php

/** @var string $database */
/** @var string $table */
/** @var int $totalPages */
/** @var int $pageNumber */

?>

<h2><?= $database . '.' . $table; ?>
</h2>

<?php if (empty($columns)): ?>

    <p>This table has no columns.</p>

<?php elseif (empty($rows)): ?>

    <p>This table contains no rows.</p>

    <table>
        <thead>
            <tr>
                <?php foreach ($columns as $column): ?>
                    <th>
                        <?= htmlspecialchars($column['Field']) ?>
                    </th>
                <?php endforeach; ?>
            </tr>
        </thead>
    </table>

<?php else: ?>

    <table>
        <thead>
            <tr>
                <?php foreach ($columns as $column): ?>
                    <th>
                        <?= htmlspecialchars($column['Field']) ?>
                    </th>
                <?php endforeach; ?>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($rows as $row): ?>

                <tr>
                    <?php foreach ($columns as $column): ?>

                        <?php $field = $column['Field']; ?>

                        <td>
                            <?= htmlspecialchars((string) ($row[$field] ?? '')) ?>
                        </td>

                    <?php endforeach; ?>
                </tr>

            <?php endforeach; ?>
        </tbody>
    </table>

    <?php if ($totalPages > 1): ?>

        <nav class="pagination">

            <?php if ($pageNumber > 1): ?>

                <a href="?view=table&database=<?= urlencode($database) ?>&table=<?= urlencode($table) ?>&page_number=<?= $pageNumber - 1 ?>">
                    Previous
                </a>

            <?php endif; ?>


            <span>
                Page <?= $pageNumber ?> of <?= $totalPages ?>
            </span>


            <?php if ($pageNumber < $totalPages): ?>

                <a href="?view=table&database=<?= urlencode($database) ?>&table=<?= urlencode($table) ?>&page_number=<?= $pageNumber + 1 ?>">
                    Next
                </a>

            <?php endif; ?>

        </nav>

    <?php endif; ?>

<?php endif; ?>