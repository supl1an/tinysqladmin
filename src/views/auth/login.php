<?php

/** @var string $error */
?>

<div class="login-form-wrapper">
    <h1>TinySqlAdmin</h1>
    <form action="index.php?view=auth/login" class="form login-form container" method="post">
        <div class="field">
            <label for="host" class="label">Host:</label>
            <input class="input" name="host" value="localhost">
        </div>
        <div class="field">
            <label for="database" class="label">Database:</label>
            <input class="input" name="database">
        </div>
        <div class="field">
            <label for="username" class="label">User:</label>
            <input class="input" name="username">
        </div>
        <div class="field">
            <label for="password" class="label">Password:</label>
            <input type="password" class="input" name="password">
        </div>
        <button class="btn submit" type="submit">Log in</button>
    </form>
    <div class="error"><?= $error; ?></div>
</div>