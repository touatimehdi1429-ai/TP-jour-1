<?php
use App\Security\Security;
$isPrivileged = in_array($currentUser['role'] ?? '', ['technician', 'admin'], true);
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tickets – Helpdesk</title>
    <style>
        body{font-family:Arial,sans-serif;max-width:1050px;margin:32px auto;padding:0 18px;color:#18212f;background:#f4f6f9}
        header{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap}
        main,.ticket,.create{background:#fff;padding:22px;border-radius:10px;margin:18px 0;box-shadow:0 2px 12px #0000000c}
        label{display:block;margin:12px 0 5px}input,textarea,select{box-sizing:border-box;width:100%;padding:9px;border:1px solid #bac4d0;border-radius:5px}
        textarea{min-height:75px}button{padding:9px 14px;border:0;border-radius:5px;background:#205f99;color:white;cursor:pointer;margin-top:12px}
        button.danger{background:#a52a2a}.muted{color:#5d6877}.notice{padding:12px;border-radius:6px;background:#e8f7ed;color:#176437}.error{padding:12px;border-radius:6px;background:#fff0f0;color:#8b1e1e}
        .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:12px}.row{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
        .ticket h2{margin-top:0}.ticket form{margin-top:12px;padding-top:12px;border-top:1px solid #e4e8ee}
    </style>
</head>
<body>
<header>
    <div>
        <h1>Helpdesk – Gestion des tickets</h1>
        <p class="muted">Connecté : <?= Security::escape($currentUser['firstname'] . ' ' . $currentUser['lastname']) ?> (<?= Security::escape($currentUser['role']) ?>)</p>
    </div>
    <form method="post" action="logout.php">
        <input type="hidden" name="csrf_token" value="<?= Security::escape($csrfToken) ?>">
        <button type="submit">Se déconnecter</button>
    </form>
</header>
<main>
    <?php if ($success !== null): ?><p class="notice"><?= Security::escape($success) ?></p><?php endif; ?>
    <?php if ($error !== null): ?><p class="error"><?= Security::escape($error) ?></p><?php endif; ?>

    <section class="create">
        <h2>Créer un ticket</h2>
        <form method="post" action="index.php">
            <input type="hidden" name="csrf_token" value="<?= Security::escape($csrfToken) ?>">
            <input type="hidden" name="action" value="create">
            <label for="title">Titre</label>
            <input id="title" name="title" maxlength="180" required>
            <label for="description">Description (10 caractères minimum)</label>
            <textarea id="description" name="description" minlength="10" required></textarea>
            <label for="priority">Priorité</label>
            <select id="priority" name="priority">
                <option value="low">Basse</option><option value="normal" selected>Normale</option>
                <option value="high">Haute</option><option value="urgent">Urgente</option>
            </select>
            <button type="submit">Créer le ticket</button>
        </form>
    </section>

    <h2><?= $isPrivileged ? 'Tous les tickets' : 'Mes tickets' ?></h2>
    <?php if ($ticketList === []): ?>
        <p class="muted">Aucun ticket à afficher.</p>
    <?php endif; ?>

    <?php foreach ($ticketList as $ticket): ?>
        <article class="ticket">
            <h2>#<?= Security::escape($ticket->getId()) ?> – <?= Security::escape($ticket->getTitle()) ?></h2>
            <p><?= nl2br(Security::escape($ticket->getDescription())) ?></p>
            <p class="muted">
                Demandeur : <?= Security::escape($ticket->getCreatorName()) ?> ·
                Priorité : <?= Security::escape($ticket->getPriority()) ?> ·
                Statut : <?= Security::escape($ticket->getStatus()) ?>
            </p>
            <p class="muted">Créé le : <?= Security::escape($ticket->getCreatedAt()) ?> · Mis à jour le : <?= Security::escape($ticket->getUpdatedAt()) ?></p>

            <form method="post" action="index.php">
                <input type="hidden" name="csrf_token" value="<?= Security::escape($csrfToken) ?>">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" value="<?= Security::escape($ticket->getId()) ?>">
                <div class="grid">
                    <div><label>Titre</label><input name="title" maxlength="180" required value="<?= Security::escape($ticket->getTitle()) ?>"></div>
                    <div><label>Priorité</label><select name="priority">
                        <?php foreach (['low' => 'Basse', 'normal' => 'Normale', 'high' => 'Haute', 'urgent' => 'Urgente'] as $value => $label): ?>
                            <option value="<?= Security::escape($value) ?>" <?= $ticket->getPriority() === $value ? 'selected' : '' ?>><?= Security::escape($label) ?></option>
                        <?php endforeach; ?>
                    </select></div>
                    <?php if ($isPrivileged): ?>
                    <div><label>Statut</label><select name="status">
                        <?php foreach (['open' => 'Ouvert', 'in_progress' => 'En cours', 'waiting' => 'En attente', 'closed' => 'Fermé'] as $value => $label): ?>
                            <option value="<?= Security::escape($value) ?>" <?= $ticket->getStatus() === $value ? 'selected' : '' ?>><?= Security::escape($label) ?></option>
                        <?php endforeach; ?>
                    </select></div>
                    <?php endif; ?>
                </div>
                <label>Description</label>
                <textarea name="description" minlength="10" required><?= Security::escape($ticket->getDescription()) ?></textarea>
                <button type="submit">Enregistrer les modifications</button>
            </form>

            <?php $canDelete = ($currentUser['role'] === 'admin') || ($currentUser['role'] === 'user' && (int) $currentUser['id'] === $ticket->getUserId()); ?>
            <?php if ($canDelete): ?>
            <form method="post" action="index.php" onsubmit="return confirm('Supprimer ce ticket ?');">
                <input type="hidden" name="csrf_token" value="<?= Security::escape($csrfToken) ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= Security::escape($ticket->getId()) ?>">
                <button class="danger" type="submit">Supprimer</button>
            </form>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</main>
</body>
</html>
