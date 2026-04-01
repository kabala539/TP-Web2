import sqlite3
-- Création de la table CLIENT
 def initialiser_bdd():
    with sqlite3.connect("bdd.db") as con:
        cursor = con.cursor()   
    CREATE TABLE T_Client (
    Id_Client INTEGER PRIMARY KEY AUTOINCREMENT,
    Nom_Client TEXT NOT NULL,
    Prenom_Client TEXT,
    Telephone_Client TEXT UNIQUE
);

-- Création de la table ARTICLE (Le catalogue)
CREATE TABLE T_Article (
    Id_Article INTEGER PRIMARY KEY AUTOINCREMENT,
    Designation TEXT NOT NULL,
    Prix_Unitaire REAL NOT NULL
);

-- Création de la table COMMANDE
CREATE TABLE T_Commande (
    Id_Commande INTEGER PRIMARY KEY AUTOINCREMENT,
    Date_Depot TEXT NOT NULL,
    Statut_Commande TEXT CHECK(Statut_Commande IN ('En cours', 'Prêt', 'Livré')),
    FK_Id_Client INTEGER,
    FOREIGN KEY (FK_Id_Client) REFERENCES T_Client(Id_Client)
);

-- Création de la table LIGNE_COMMANDE (Table de jointure pour le N,N)
CREATE TABLE T_Ligne_Commande (
    FK_Id_Commande INTEGER,
    FK_Id_Article INTEGER,
    Quantite INTEGER DEFAULT 1,
    PRIMARY KEY (FK_Id_Commande, FK_Id_Article),
    FOREIGN KEY (FK_Id_Commande) REFERENCES T_Commande(Id_Commande),
    FOREIGN KEY (FK_Id_Article) REFERENCES T_Article(Id_Article)
);

-- Création de la table PAIEMENT
CREATE TABLE T_Paiement (
    Id_Paiement INTEGER PRIMARY KEY AUTOINCREMENT,
    Date_Paiement TEXT,
    Montant_Verse REAL,
    Mode_Paiement TEXT, -- Espèces, Carte, Mobile Money
    FK_Id_Commande INTEGER,
    FOREIGN KEY (FK_Id_Commande) REFERENCES T_Commande(Id_Commande)
);