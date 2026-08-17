<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tinySQLadmin</title>
    <link rel="stylesheet" type="text/css" href="css/reset.css">
    <link rel="stylesheet" type="text/css" href="css/styles.css">
</head>

<body>

    <?php if ($this->isAuthenticated()): ?>
        <aside>
            <h1>tinySQLadmin</h1>
            <?php require './views/layouts/sidebar.php'; ?>
        </aside>
    <?php endif; ?>

    <main>
        <?php require $content; ?>
    </main>
    <script>
        console.log(<?= json_encode($_SESSION) ?>)
    </script>
</body>

</html>