<?php
require_once 'test-connexion.php';

$message ="";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reference = trim($_POST["order_reference"]);
    $description = trim($_POST["description"]);
    $amount = trim($_POST["amount"]);
    $date = trim($_POST["delivery_date"]);
    $status = $_POST["status"];
    $courier_id = trim($_POST["courier_id"]);
    $sql = "INSERT INTO deliveries (order_reference, description, amount, status, delivery_date, courier_id)
    VALUES (:reference,:description,:amount,:status,:date,:courier_id)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':reference' => $reference,
        ':description' => $description,
        ':amount' => $amount,
        ':date' => $date,
        ':status' => $status,
        ':courier_id' => $courier_id
    ]);

    $message = 'Livraison ajoutée avec succès !';
}
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f7fb">
    <title>Delivery Manager</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #202a3b;
            --muted: #778196;
            --line: #e8ecf3;
            --purple: #6655dc;
            --purple-dark: #5141c4;
            --purple-soft: #f2f0ff;
            font-family: Arial, Helvetica, sans-serif;
        }
        * { box-sizing: border-box; }
        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            color: var(--ink);
            background: radial-gradient(ellipse at 90% 8%, rgba(224,220,255,.4), transparent 28%), #f5f7fb;
        }
        button, input, textarea, select { font: inherit; }
        .topbar {
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 max(6vw, 24px);
            background: rgba(255,255,255,.9);
            border-bottom: 1px solid #e7ebf2;
        }
        .brand { display: flex; align-items: center; gap: 11px; color: var(--ink); font-size: 16px; font-weight: 700; }
        .brand-mark { width: 37px; height: 37px; display: grid; place-items: center; color: white; background: linear-gradient(145deg,#8274f5,#5f4ed1); border-radius: 12px; }
        .brand-mark svg { width: 22px; height: 22px; }
        .brand-light { color: #7c8493; font-weight: 500; }
        .topbar-label { display: flex; align-items: center; gap: 8px; color: #798397; font-size: 12px; font-weight: 600; }
        .online-dot { width: 7px; height: 7px; background: #42bd8b; border-radius: 50%; box-shadow: 0 0 0 3px #e7f8f0; }
        .content { width: min(900px, calc(100% - 36px)); margin: 36px auto 60px; }
        .breadcrumb { display: flex; gap: 10px; color: #8992a3; font-size: 12px; }
        .breadcrumb strong { color: #555f72; font-weight: 600; }
        .crumb-separator { color: #c4cad4; }
        .page-heading { display: flex; align-items: center; justify-content: space-between; margin: 24px 0; }
        .eyebrow { margin: 0 0 7px; color: #8072e8; font-size: 10px; font-weight: 700; letter-spacing: 1.3px; }
        h1, h2, p { margin-top: 0; }
        h1 { margin-bottom: 7px; font-size: clamp(25px,3vw,31px); letter-spacing: -.7px; }
        .subtitle { margin: 0; color: var(--muted); font-size: 14px; }
        .heading-icon { width: 50px; height: 50px; display: grid; place-items: center; color: var(--purple); background: #eeecff; border: 1px solid #e5e1ff; border-radius: 15px; }
        .heading-icon svg { width: 26px; height: 26px; }
        .form-card { overflow: hidden; background: #fff; border: 1px solid #e9edf4; border-radius: 16px; box-shadow: 0 12px 35px rgba(42,53,83,.055); }
        .form-section { padding: 28px 34px 30px; }
        .section-heading { display: flex; align-items: flex-start; gap: 13px; margin-bottom: 23px; }
        .section-number { width: 34px; height: 34px; flex: 0 0 34px; display: grid; place-items: center; color: var(--purple); background: var(--purple-soft); border-radius: 11px; font-size: 11px; font-weight: 700; }
        .section-heading h2 { margin: 1px 0 5px; font-size: 15px; }
        .section-heading p { margin: 0; color: #8992a3; font-size: 12px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; padding-left: 47px; }
        .field { min-width: 0; display: flex; flex-direction: column; gap: 8px; }
        .field-full { grid-column: 1 / -1; }
        .field label, .field legend { padding: 0; color: #364155; font-size: 12px; font-weight: 700; }
        .required { color: #ed7479; }
        .field input:not([type=radio]), .field textarea, .field select {
            width: 100%; min-height: 45px; padding: 11px 13px; color: #273247; background: #fff;
            border: 1px solid #e1e6ee; border-radius: 9px; outline: none; font-size: 13px;
        }
        .field input::placeholder, .field textarea::placeholder { color: #aab1be; }
        .field input:focus, .field textarea:focus, .field select:focus { border-color: #9d93f1; box-shadow: 0 0 0 3px rgba(102,85,220,.1); }
        .field textarea { min-height: 100px; resize: vertical; line-height: 1.55; }
        .field small { color: #949cad; font-size: 11px; line-height: 1.4; }
        .input-wrap, .select-wrap { position: relative; }
        .input-icon { position: absolute; top: 50%; left: 13px; color: #929bae; font-size: 16px; transform: translateY(-51%); }
        .input-wrap input { padding-left: 32px !important; }
        .amount-wrap input { padding-right: 48px !important; }
        .input-suffix { position: absolute; top: 50%; right: 13px; color: #929bae; font-size: 12px; transform: translateY(-50%); }
        .field input[type=date] { color: #424d60; }
        .form-divider { height: 1px; background: #edf0f5; }
        .status-field { min-width: 0; margin: 0; padding: 0; border: 0; }
        .status-field legend { margin-bottom: 10px; }
        .status-options { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .status-option { position: relative; cursor: pointer; }
        .status-option input { position: absolute; width: 1px; height: 1px; opacity: 0; }
        .status-card { min-height: 65px; display: flex; align-items: center; gap: 11px; padding: 12px 14px; border: 1px solid #e5e9f0; border-radius: 10px; }
        .status-option input:checked + .status-card { background: #faf9ff; border-color: #a79df2; box-shadow: 0 0 0 2px rgba(102,85,220,.07); }
        .status-option input:focus-visible + .status-card { outline: 3px solid rgba(102,85,220,.2); }
        .status-indicator { width: 10px; height: 10px; flex: 0 0 10px; border-radius: 50%; }
        .pending-indicator { background: #e8a747; box-shadow: 0 0 0 4px #fff4df; }
        .delivered-indicator { background: #36b783; box-shadow: 0 0 0 4px #e6f8f1; }
        .status-card strong, .status-card small { display: block; }
        .status-card strong { margin-bottom: 3px; color: #394459; font-size: 12px; }
        .status-card small { color: #929bac; font-size: 10px; }
        .field select { appearance: none; padding-right: 40px; cursor: pointer; }
        .select-chevron { position: absolute; top: 50%; right: 13px; width: 18px; height: 18px; color: #8892a4; pointer-events: none; transform: translateY(-50%); }
        .form-footer { min-height: 78px; display: flex; align-items: center; justify-content: space-between; gap: 18px; padding: 16px 34px; background: #fcfcfe; border-top: 1px solid #edf0f5; }
        .form-footer p { display: flex; align-items: center; gap: 8px; margin: 0; color: #8992a3; font-size: 11px; }
        .footer-dot { width: 7px; height: 7px; background: #7c70e5; border-radius: 50%; }
        .submit-button { min-height: 43px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 0 17px; color: white; background: var(--purple); border: 0; border-radius: 9px; box-shadow: 0 5px 12px rgba(102,85,220,.19); cursor: pointer; font-size: 12px; font-weight: 700; }
        .submit-button:hover { background: var(--purple-dark); }
        .submit-button svg { width: 17px; height: 17px; }
        .page-footnote { margin: 14px 2px 0; color: #9aa2b0; font-size: 11px; text-align: right; }
        @media (max-width: 640px) {
            .topbar { height: 66px; padding: 0 18px; }
            .topbar-label { font-size: 0; }
            .content { width: calc(100% - 28px); margin-top: 25px; }
            .page-heading { margin: 20px 0; }
            .subtitle { max-width: 290px; font-size: 12px; line-height: 1.5; }
            .form-section { padding: 23px 19px 25px; }
            .form-grid { grid-template-columns: 1fr; gap: 18px; padding-left: 0; }
            .field-full { grid-column: auto; }
            .status-options { grid-template-columns: 1fr; }
            .form-footer { align-items: stretch; flex-direction: column; padding: 17px 19px; }
            .submit-button { width: 100%; min-height: 46px; }
            .page-footnote { text-align: left; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="brand">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><path d="M3.5 7.5 12 3l8.5 4.5v9L12 21l-8.5-4.5v-9Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m4 7.8 8 4.4 8-4.4M12 12.2V21" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>
            </span>
            <span>Delivery<span class="brand-light">Manager</span></span>
        </div>
        <div class="topbar-label"><span class="online-dot"></span> Espace de gestion</div>
    </header>

    <main class="content">
        <nav class="breadcrumb" aria-label="Fil d’Ariane"><span>Livraisons</span><span class="crumb-separator">/</span><strong>Nouvelle livraison</strong></nav>

        <div class="page-heading">
            <div>
                <p class="eyebrow">GESTION DES LIVRAISONS</p>
                <h1>Ajouter une livraison</h1>
                <p class="subtitle">Renseignez les informations de la commande pour l’enregistrer.</p>
            </div>
        </div>

        <?php if ($message !== ''): ?>
            <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form class="form-card" method="post" action="">
            <section class="form-section" aria-labelledby="order-section-title">
                <div class="section-heading">
                    <span class="section-number">01</span>
                    <div><h2 id="order-section-title">Informations de la commande</h2><p>Les champs marqués d’un astérisque sont obligatoires.</p></div>
                </div>

                <div class="form-grid">
                    <div class="field field-full">
                        <label for="order_reference">Référence de la commande <span class="required">*</span></label>
                        <div class="input-wrap">
                            <span class="input-icon" aria-hidden="true">#</span>
                            <input id="order_reference" name="order_reference" type="text" maxlength="50" placeholder="Ex. CMD-031" required>
                        </div>
                        <small>Maximum 50 caractères.</small>
                    </div>

                    <div class="field field-full">
                        <label for="description">Description de la commande <span class="required">*</span></label>
                        <textarea id="description" name="description" rows="4" placeholder="Décrivez brièvement le contenu de la commande…" required></textarea>
                    </div>

                    <div class="field">
                        <label for="amount">Montant de la commande <span class="required">*</span></label>
                        <div class="input-wrap amount-wrap">
                            <input id="amount" name="amount" type="number" min="0.01" step="0.01" placeholder="0,00" required>
                            <span class="input-suffix">DH</span>
                        </div>
                    </div>

                    <div class="field">
                        <label for="delivery_date">Date de livraison <span class="required">*</span></label>
                        <input id="delivery_date" name="delivery_date" type="date" required>
                    </div>
                </div>
            </section>

            <div class="form-divider"></div>

            <section class="form-section" aria-labelledby="tracking-section-title">
                <div class="section-heading">
                    <span class="section-number">02</span>
                    <div><h2 id="tracking-section-title">Suivi de la livraison</h2><p>Choisissez le statut et le livreur responsable.</p></div>
                </div>

                <div class="form-grid">
                    <fieldset class="field field-full status-field">
                        <legend>Statut de la livraison <span class="required">*</span></legend>
                        <div class="status-options">
                            <label class="status-option">
                                <input type="radio" name="status" value="pending" required>
                                <span class="status-card">
                                    <span class="status-indicator pending-indicator"></span>
                                    <span><strong>En attente</strong><small>La livraison n’est pas encore effectuée</small></span>
                                </span>
                            </label>
                            <label class="status-option">
                                <input type="radio" name="status" value="delivered" required>
                                 <span class="status-card">
                                    <span class="status-indicator delivered-indicator"></span>
                                    <span><strong>Livrée</strong><small>La commande a été remise au client</small></span>
                                </span>
                            </label>
                        </div>
                    </fieldset>

                    <div class="field field-full">
                        <label for="courier_id">Livreur responsable <span class="required">*</span></label>
                        <div class="select-wrap">
                            <select id="courier_id" name="courier_id" required>
                                <option value="" selected disabled>Choisir un livreur</option>
                                <option value="1">Ahmed Benali — Moto</option>
                                <option value="2">Sara Amrani — Voiture</option>
                                <option value="3">Youssef Alaoui — Moto</option>
                                <option value="4">Salma Idrissi — Voiture</option>
                                <option value="5">Omar Tazi — Moto</option>
                                <option value="6">Imane Berrada — Voiture</option>
                            </select>
                            <svg class="select-chevron" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                        <small>Choisissez le livreur responsable de cette livraison.</small>
                    </div>
                </div>
            </section>

            <footer class="form-footer">
                <p><span class="footer-dot" aria-hidden="true"></span> Les champs obligatoires doivent être remplis.</p>
                <button class="submit-button" type="submit">
                    Enregistrer la livraison
                    <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
            </footer>
        </form>
        <p class="page-footnote">Interface de saisie des livraisons.</p>
    </main>
</body>
</html>
