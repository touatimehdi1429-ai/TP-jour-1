<?php
use App\Security\Security;
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion – Helpdesk</title>
    <style>
        body{font-family:Arial,sans-serif;max-width:520px;margin:6vh auto;padding:24px;color:#18212f;background:#f4f6f9}
        main{background:#fff;padding:28px;border-radius:12px;box-shadow:0 4px 18px #0001}
        label{display:block;margin:16px 0 6px}input{box-sizing:border-box;width:100%;padding:11px;border:1px solid #b8c2cf;border-radius:6px}
        button{margin-top:20px;padding:11px 18px;background:#1f5f99;color:white;border:0;border-radius:6px;cursor:pointer}
        .error{background:#fff0f0;color:#8b1e1e;padding:12px;border-radius:6px}
    </style>
</head>
<body>
<main>
    <h1>Helpdesk</h1>
    <p>Connectez-vous pour gérer vos demandes informatiques.</p>
    <?php if (!empty($error)): ?><p class="error"><?= Security::escape($error) ?></p><?php endif; ?>
    <form method="post" action="login.php">
        <input type="hidden" name="csrf_token" value="<?= Security::escape($csrfToken) ?>">
        <label for="email">Adresse e-mail</label>
        <input id="email" name="email" type="email" autocomplete="username" required maxlength="190">
        <label for="password">Mot de passe</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        <button type="submit">Se connecter</button>
    </form>
</main>
</body>
</html>
