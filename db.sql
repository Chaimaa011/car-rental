CREATE TABLE marque(
    id int(3) AUTO_INCREMENT PRIMARY KEY,
    marque varchar(50),
    logo varchar(50)
    );
CREATE TABLE voiture(
    id int(3) AUTO_INCREMENT PRIMARY KEY,
    matricule varchar(50),
    serie varchar (50),
    model int(4),
    couleur varchar(50),
    carburant varchar(50),
    puissance varchar(50),
    prix float(10),
    image varchar(100),
    marque_id int(4),
    CONSTRAINT fk1 FOREIGN KEY (marque_id) REFERENCES marque(id)
    );