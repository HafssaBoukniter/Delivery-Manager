--SQL — Recherche et filtrage des livraisons

--afficher toutes les livraisons enregistrées
SELECT * FROM deliveries;

--afficher uniquement les livraisons en attente
SELECT * FROM deliveries WHERE status = 'pending';

--afficher uniquement les livraisons effectuées
SELECT * FROM deliveries WHERE status = 'delivered';

--rechercher les livraisons dont le montant dépasse 500 DH
SELECT * FROM deliveries WHERE amount > 500;

--afficher les livraisons effectuées entre deux dates.
SELECT * FROM deliveries WHERE delivery_date BETWEEN '2026-01-01' AND '2026-03-01';

--rechercher les livraisons associées à un livreur précis
SELECT * FROM deliveries WHERE courier_id = 1;

--rechercher les livraisons dont la description contient un mot précis
SELECT * FROM deliveries WHERE description LIKE '%Samsung%';

--afficher les livraisons triées par date ou par montant
SELECT * FROM deliveries ORDER BY amount DESC;

--afficher les 5 livraisons ayant les montants les plus élevés
SELECT * FROM deliveries ORDER BY amount DESC LIMIT 5;

--afficher les 10 dernières livraisons enregistrées
SELECT * FROM deliveries ORDER BY id DESC LIMIT 10; 