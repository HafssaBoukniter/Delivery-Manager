--SQL — Insertion et manipulation des données

--Insertion de 6 livreurs dans la table couriers
INSERT INTO couriers (name, phone, vehicle_type, description)
VALUES
('Ahmed Benali', '0612345678', 'motorcycle', 'Livreur expérimenté'),
('Sara Amrani', '0623456789', 'car', 'Disponible à temps plein'),
('Youssef Alaoui', '0634567890', 'motorcycle', 'Connaissance de la ville'),
('Salma Idrissi', '0645678901', 'car', 'Livreuse professionnelle'),
('Omar Tazi', '0656789012', 'motorcycle', 'Disponible le weekend'),
('Imane Berrada', '0667890123', 'car', 'Livreuse expérimentée');

--Insertion de 30 livraisons dans la table deliveries
INSERT INTO deliveries
(order_reference, description, amount, status, delivery_date, courier_id)
VALUES
('CMD-001', 'Smartphone Samsung', 2500.00, 'delivered', '2026-01-05', 1),
('CMD-002', 'Vêtements et accessoires', 350.00, 'pending', '2026-01-08', 2),
('CMD-003', 'Ordinateur portable', 6500.00, 'delivered', '2026-01-12', 3),
('CMD-004', 'Livres scolaires', 180.00, 'delivered', '2026-01-15', 4),
('CMD-005', 'Chaussures de sport', 750.00, 'pending', '2026-01-20', 5),
('CMD-006', 'Télévision Samsung', 4200.00, 'delivered', '2026-02-03', 6),
('CMD-007', 'Accessoires téléphone', 120.00, 'pending', '2026-02-07', 1),
('CMD-008', 'Réfrigérateur', 3800.00, 'delivered', '2026-02-11', 2),
('CMD-009', 'Sac à main', 450.00, 'delivered', '2026-02-16', 3),
('CMD-010', 'Montre connectée', 950.00, 'pending', '2026-02-22', 4),
('CMD-011', 'Table et chaises', 3200.00, 'delivered', '2026-03-04', 5),
('CMD-012', 'Produits cosmétiques', 280.00, 'pending', '2026-03-09', 6),
('CMD-013', 'Machine à laver', 2900.00, 'delivered', '2026-03-13', 1),
('CMD-014', 'Casque audio', 600.00, 'delivered', '2026-03-18', 2),
('CMD-015', 'Fournitures de bureau', 220.00, 'pending', '2026-03-25', 3),
('CMD-016', 'Appareil photo', 4500.00, 'delivered', '2026-04-02', 4),
('CMD-017', 'Parfum', 850.00, 'pending', '2026-04-06', 5),
('CMD-018', 'Canapé', 7200.00, 'delivered', '2026-04-12', 6),
('CMD-019', 'Clavier et souris', 300.00, 'delivered', '2026-04-19', 1),
('CMD-020', 'Vélo électrique', 5800.00, 'pending', '2026-04-27', 2),
('CMD-021', 'Tablette Apple', 3900.00, 'delivered', '2026-05-03', 3),
('CMD-022', 'Jouets pour enfants', 250.00, 'pending', '2026-05-08', 4),
('CMD-023', 'Imprimante', 1100.00, 'delivered', '2026-05-14', 5),
('CMD-024', 'Chaise de bureau', 680.00, 'delivered', '2026-05-20', 6),
('CMD-025', 'Micro-ondes', 1300.00, 'pending', '2026-05-26', 1),
('CMD-026', 'Console de jeux', 5200.00, 'delivered', '2026-06-02', 2),
('CMD-027', 'Produits alimentaires', 400.00, 'pending', '2026-06-09', 3),
('CMD-028', 'Lit et matelas', 6100.00, 'delivered', '2026-06-15', 4),
('CMD-029', 'Écouteurs Bluetooth', 550.00, 'delivered', '2026-06-22', 5),
('CMD-030', 'Climatiseur', 4800.00, 'pending', '2026-06-28', 6);