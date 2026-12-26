-- colonne "description" ajoutée à la table "products"
ADD COLUMN  variety VARCHAR(255) NOT NULL AFTER orgin,
ADD COLUMN process VARCHAR(255) NOT NULL AFTER variety;

--Donnees d'exemple (à remplacer par produit réel)
INSERT INTO products (name, origin, variety, process,roast,description, weight_g, price_cents, stock) VALUES
('Yirgacheffe', 'Éthiopie', 'Heirloom', 'Lavé', 'light', 'Notes florales et agrumes.', 250, 1090, 20),
('Huila', 'Colombie', 'Caturra', 'Lavé', 'medium', 'Caramel, noisette, acidité douce.', 250, 990, 15),
('Kilimandjaro', 'Tanzanie', 'Bourbon', 'Lavé', 'dark', 'Fruits rouges, chocolat noir.', 250, 1050, 0),
('Sumatra Mandheling', 'Indonésie', 'Typica', 'Naturel', 'dark', 'Corps plein, notes terreuses.', 250, 1150, 10),
('Guatemala Antigua', 'Guatemala', 'Bourbon', 'Lavé', 'medium', 'Chocolat au lait, épices douces.', 250, 1020, 5),
('Costa Rica Tarrazú', 'Costa Rica', 'Caturra', 'Lavé', 'light', 'Agrumes, miel, acidité vive.', 250, 980, 8),
('Kenya AA', 'Kenya', 'SL28/SL34', 'Lavé', 'medium', 'Fruits rouges, acidité brillante.', 250, 1120, 12),
('Brazil Santos', 'Brésil', 'Bourbon', 'Naturel', 'medium-dark', 'Noix, chocolat au lait.', 250, 950, 25),
('Ethiopia Sidamo', 'Éthiopie', 'Heirloom', 'Lavé', 'light-medium', 'Fruité et floral.', 250, 1080, 18),
('Panama Geisha', 'Panama', 'Geisha', 'Lavé', 'light-medium', 'Notes florales et jasmin.', 250, 2500, 2);
