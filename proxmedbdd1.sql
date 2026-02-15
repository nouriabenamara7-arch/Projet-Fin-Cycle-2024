
CREATE TABLE medecins (
    id_med INT(10) AUTO_INCREMENT PRIMARY KEY,
    nom_med VARCHAR(255) NOT NULL,
    date_naiss_med DATE NOT NULL,
    prenom_med VARCHAR(255)  NOT NULL,
    email_med varchar(256) NOT NULL,
    mdp_med varchar(128) NOT NULL,
    tel_med INT(10) NOT NULL,
    sexe_medecin varchar(5) NOT NULL,
    pays_med varchar(128) NOT NULL,
    wilaya_med varchar(128) NOT NULL,
    commune_med varchar(128) NOT NULL,
    num_CNI_med varchar(100) NOT NULL,
    annee_diplome_med year(4) NOT NULL,
    specialite_med varchar (20) NOT NULL,
    coordonnees_med_long varchar (100) NOT NULL,
    coordonnees_med_lat varchar (100) NOT NULL,
    date_inscription_med datetime DEFAULT current_timestamp(),
    statut enum('En attente', 'Approuvé', 'Refusé') NOT NULL DEFAULT ('En attente')
);

CREATE TABLE patients (
    id_patient INT(10) AUTO_INCREMENT PRIMARY KEY,
    nom_patient varchar(30) NOT NULL,
    prenom_patient varchar(30) NOT NULL,
    date_naiss_patient DATE NOT NULL,
    email_patient varchar(128) NOT NULL,
    tel_patient INT(10) NOT NULL,
    sexe_patient varchar(5) NOT NULL,
    mdp_patient varchar(128) NOT NULL,
    date_creation datetime DEFAULT current_timestamp()
);

CREATE TABLE admins (
    email_admin varchar(100) NOT NULL,
    mdp_admin varchar(100) NOT NULL
);



