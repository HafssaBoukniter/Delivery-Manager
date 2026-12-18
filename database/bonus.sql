--Bonus

--SQL — Requêtes avancées

--fficher chaque livraison avec le nom du livreur responsable en utilisant une jointure
SELECT d.* , c.name as courier_name FROM deliveries as d INNER JOIN couriers as c ON c.id = d.courier_id;

--afficher tous les livreurs avec le nombre de livraisons associées, y compris ceux qui n'ont effectué aucune livraison
SELECT c.name as courier_name , COUNT(d.courier_id) as nombre_livraisons FROM couriers as c LEFT JOIN deliveries as d ON c.id = d.courier_id GROUP BY c.name;

--identifier les livreurs qui n'ont encore effectué aucune livraison
SELECT c.name FROM couriers AS c LEFT JOIN deliveries AS d ON c.id = d.courier_id WHERE d.courier_id IS NULL ;

--calculer le montant total des livraisons pour chaque livreur
SELECT c.name , SUM(d.amount) as montant_total FROM deliveries AS d INNER JOIN couriers AS c ON c.id = d.courier_id GROUP BY c.name;

--calculer le nombre de livraisons effectuées par chaque livreur
SELECT c.name , COUNT(d.id) as nombre_total FROM deliveries AS d INNER JOIN couriers AS c ON c.id = d.courier_id GROUP BY c.name;

--dentifier les livreurs dont le montant total des livraisons dépasse 5 000 DH
SELECT c.name , SUM(d.amount) AS montant_total FROM couriers AS c INNER JOIN deliveries AS d ON c.id = d.courier_id GROUP BY c.name HAVING SUM(d.amount) > 5000;

--identifier le mois pendant lequel le montant total des livraisons était le plus élevé
SELECT MONTH(delivery_date) as mois , SUM(amount) AS montant_total FROM deliveries GROUP BY MONTH(delivery_date) ORDER BY montant_total DESC LIMIT 1;   

--afficher les livraisons dont le montant est supérieur à la moyenne des livraisons
SELECT * FROM deliveries WHERE amount > (SELECT AVG(amount) FROM deliveries);

--comparer le montant total des livraisons entre deux mois différents
SELECT
    CASE
        WHEN SUM(CASE WHEN MONTH(delivery_date) = 1 THEN amount ELSE 0 END) > SUM(CASE WHEN MONTH(delivery_date) = 2 THEN amount ELSE 0 END)
        THEN 'Le premier mois est supérieur à deuxième'

        WHEN SUM(CASE WHEN MONTH(delivery_date) = 1 THEN amount ELSE 0 END) < SUM(CASE WHEN MONTH(delivery_date) = 2 THEN amount ELSE 0 END)
        THEN 'deuxième mois est supérieur à Janvier'

        ELSE 'Les deux mois ont le même montant total'
    END AS comparaison
FROM deliveries
WHERE YEAR(delivery_date) = 2026;