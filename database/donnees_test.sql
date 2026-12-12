-- Données d'exemple (facultatif). À importer après schema.sql.
SET NAMES utf8mb4;
USE ecole;

INSERT INTO classes (nom, niveau) VALUES
 ('6ème A', 'Collège'), ('5ème A', 'Collège'), ('Terminale S', 'Lycée');

INSERT INTO enseignants (nom, prenom, telephone, email, specialite) VALUES
 ('Traoré', 'Awa', '70000001', 'awa.traore@exemple.ml', 'Mathématiques'),
 ('Diarra', 'Moussa', '70000002', 'moussa.diarra@exemple.ml', 'Français'),
 ('Keïta', 'Fanta', '70000003', 'fanta.keita@exemple.ml', 'Histoire-Géographie');

INSERT INTO matieres (nom, coefficient, enseignant_id) VALUES
 ('Mathématiques', 4, 1), ('Français', 4, 2), ('Histoire-Géographie', 2, 3);

INSERT INTO eleves (matricule, nom, prenom, date_naissance, sexe, classe_id, telephone_parent) VALUES
 ('EL20260001', 'Coulibaly', 'Ibrahim', '2013-04-12', 'M', 1, '76000001'),
 ('EL20260002', 'Sidibé', 'Mariam', '2013-09-03', 'F', 1, '76000002'),
 ('EL20260003', 'Maïga', 'Oumar', '2012-01-25', 'M', 2, '76000003');
