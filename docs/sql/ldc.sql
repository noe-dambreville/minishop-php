-- Data Control Language

CREATE USER 'app_auth'@'localhost' IDENTIFIED BY 'motdepasse_auth';
GRANT SELECT, INSERT, UPDATE ON minishop_bdd.Utilisateur TO 'app_auth'@'localhost';
GRANT SELECT, INSERT, UPDATE ON minishop_bdd.Client TO 'app_auth'@'localhost';
GRANT SELECT, INSERT, UPDATE ON minishop_bdd.Connexion TO 'app_auth'@'localhost';
GRANT SELECT, UPDATE ON minishop_bdd.administrateur TO 'app_auth'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON minishop_bdd.pin TO 'app_auth'@'localhost';

CREATE USER 'app_stock'@'localhost' IDENTIFIED BY 'motdepasse_auth';
GRANT SELECT, INSERT, UPDATE ON minishop_bdd.produit TO 'app_stock'@'localhost';
GRANT SELECT, INSERT ON minishop_bdd.gerer TO 'app_stock'@'localhost';
GRANT SELECT, UPDATE ON minishop_bdd.commande TO 'app_stock'@'localhost';
GRANT SELECT ON minishop_bdd.contenir TO 'app_stock'@'localhost';
GRANT SELECT, INSERT ON minishop_bdd.valider TO 'app_stock'@'localhost';
GRANT SELECT ON minishop_bdd.client TO 'app_stock'@'localhost';
GRANT SELECT ON minishop_bdd.administrateur TO 'app_stock'@'localhost';

-- Boutique côté client : panier et passage de commande
GRANT SELECT, INSERT, UPDATE ON minishop_bdd.panier TO 'app_stock'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON minishop_bdd.composer TO 'app_stock'@'localhost';
GRANT INSERT ON minishop_bdd.commande TO 'app_stock'@'localhost';
GRANT INSERT ON minishop_bdd.contenir TO 'app_stock'@'localhost';
FLUSH PRIVILEGES;
