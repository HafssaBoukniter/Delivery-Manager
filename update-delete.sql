--SQL — Insertion et manipulation des données

-- Modifier les informations d'une livraison déjà enregistrée dans la table deliveries
UPDATE deliveries SET status = 'pending' WHERE amount > 300.00;

-- Par exemple : changer le montant, le statut ou la date de livraison
DELETE FROM deliveries WHERE delivery_date = '2026-06-02';