DROP TABLE IF EXISTS REALISATION;
DROP TABLE IF EXISTS CATEGORIE;



CREATE TABLE CATEGORIE (
    id_categorie INT PRIMARY KEY AUTO_INCREMENT,
    nom_categorie VARCHAR(255)
);



CREATE TABLE REALISATION (
    id_realisation INT PRIMARY KEY AUTO_INCREMENT,
    nom_image VARCHAR(60),
    auteur VARCHAR(60),
    lien_image VARCHAR(255),
    date_image DATE,
    description_image TEXT,
    id_categorie INT REFERENCES CATEGORIE(id_categorie),
    type_realisation ENUM(
        'Science',
        'Art',
        'Sport',
        'Humaine'
    )
);




INSERT INTO CATEGORIE VALUES
(NULL, 'Renaissance'),
(NULL, 'moyenage'),
(NULL, 'Moderne'),
(NULL, 'futur'),
(NULL, 'actuel');



INSERT INTO REALISATION VALUES
(NULL, 'La joconde', 'Leonard De Vinci', 'http://lien_image', '2021-06-15', 'ceci est la descrpition de la realisation', 1, 'Art'),
(NULL, 'lance pierre', 'Michel', 'http://lien_image2', '2001-04-15', 'ceci est la descrpition de la realisation', 2, 'Science'),
(NULL, 'la nuit etoilee', 'Van Gogh', 'http://lien_image3', '2021-12-25', 'ceci est la descrpition de la realisation', 3, 'Art');

/*EXEMPLE DE INSERT :
Attention utiliser sequence pour les attributs id
INSERT INTO CATEGORIE VALUES
(NULL, 'blabla');

INSERT INTO REALISATION VALUES
(NULL, 'la super peinture', 'http://lien_image', '2021-06-15', 'ceci est la descrpition de la realisation', 1, 'peinture');
*/


-- SELECT * FROM CATEGORIE;
-- SELECT * from realisation;
