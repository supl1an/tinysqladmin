<?php

/** @var string $database */
/** @var string $query */
/** @var array $columns */
/** @var array $rows */
/** @var int|null $affectedRows */
/** @var string|null $error */
?>

<h2>SQL</h2>

<form class="form" method="post" action="?view=sql-execute">

    <div class="field">
        <label for="database">Database:</label>

        <input
            type="text"
            id="database"
            name="database"
            value="<?= htmlspecialchars($database) ?>">
    </div>

    <div class="field">
        <label for="query">SQL query:</label>

        <textarea
            id="query"
            name="query"
            rows="4"
            cols="100"><?= htmlspecialchars($query) ?></textarea>
    </div>

    <button class="btn" type="submit">Execute</button>

</form>

<?php if ($error !== null): ?>

    <div class="error">
        <?= htmlspecialchars($error) ?>
    </div>

<?php endif; ?>


<?php if ($affectedRows !== null): ?>
    <p>Query executed successfully.<?= $affectedRows ?> row(s) affected.</p>
<?php endif; ?>

<?php if (!empty($columns)): ?>
    <h3>Result</h3>

    <table>

        <thead>
            <tr>
                <?php foreach ($columns as $column): ?>
                    <th>
                        <?= htmlspecialchars($column) ?>
                    </th>
                <?php endforeach; ?>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($rows as $row): ?>

                <tr>

                    <?php foreach ($columns as $column): ?>

                        <td>
                            <?= htmlspecialchars((string) ($row[$column] ?? '')) ?>
                        </td>

                    <?php endforeach; ?>

                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

<?php elseif ($affectedRows === 0): ?>

    <p>Query executed successfully. No rows were affected.</p>

<?php endif; ?>