--SQL — Calculs et statistiques sur les livraisons

--calculer le montant total des livraisons
SELECT SUM(amount) AS total_montant FROM deliveries;

--calculer le montant total des livraisons effectuées
SELECT SUM(amount) AS total_montant_delivered FROM deliveries WHERE status = 'delivered';

--calculer le montant total des livraisons en attente
SELECT SUM(amount) AS total_montant_delivered FROM deliveries WHERE status = 'pending';

--calculer le nombre total de livraisons
SELECT COUNT(*) AS total_delivered FROM deliveries;

--calculer le montant moyen des livraisons
SELECT AVG(amount) AS moyenne_montant FROM deliveries;

--
-- Identifier la livraison ayant le montant le plus élevé
SELECT MAX(amount) AS montant_max FROM deliveries;

-- Identifier la livraison ayant le montant le moins  élevé
SELECT MIN(amount) AS montant_min FROM deliveries;

--calculer le montant total des livraisons effectuées pendant un mois précis
SELECT SUM(amount) AS total_montant_juin FROM deliveries WHERE MONTH(delivery_date) = 6 AND YEAR(delivery_date) = 2026;

--calculer le montant total des livraisons effectuées pendant un mois précis
SELECT COUNT(amount) AS total_livraisons_mai FROM deliveries WHERE MONTH(delivery_date) = 6 AND YEAR(delivery_date) = 2026;

SELECT *FROM deliveries;