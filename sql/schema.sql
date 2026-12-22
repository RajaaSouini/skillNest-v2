create table if NOT exists categories(
    id_categorie int AUTO_INCREMENT PRIMARY key,
    nom_categorie varchar(100)  NOT NULL UNIQUE,
    description_categorie TEXT NULL,
    date_creation DATE NOT NULL DEFAULT(CURRENT_DATE)
);

CREATE Table courses(
    id_course INT AUTO_INCREMENT PRIMARY KEY ,
    titre_course VARCHAR(150) NOT NULL ,
    description_course VARCHAR(100) NOT NULL,
    formateur VARCHAR(100) NOT NULL ,
    niveau ENUM('debutant' , 'intermediaire' , 'avance') NOT NULL DEFAULT 'debutant',
    langue ENUM('fr' , 'ar' , 'en') NOT NULL DEFAULT 'fr',
    duree INT NOT NULL  check (duree > 0) COMMENT 'En heures',
    categorie_id INT NOT NULL,
    students_count INT not NULL check (students_count >= 0) DEFAULT 0,
    Foreign Key (categorie_id) REFERENCES categories(id_categorie) 
    on delete RESTRICT 
    on update CASCADE
);           
alter Table courses
ADD COLUMN  prix DECIMAL(10,2) NOT NULL DEFAULT 0 check(prix >= 0) COMMENT 'En dh',
ADD COLUMN  note DECIMAL(2, 1) NULL check(note >= 0 and note <= 5),     
ADD COLUMN statut ENUM('brouillon' , 'publie') NOT NULL DEFAULT 'brouillon',
ADD COLUMN date_publication DATE NULL;

create Table if not exists users(
    id_user int AUTO_INCREMENT PRIMARY key,
    nom_complet VARCHAR(100) NOT NULL,
    email VARCHAR(200) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role_user ENUM('apprenant','admin') DEFAULT 'apprenant',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE Table if not exists lessons(
    id_lesson INT AUTO_INCREMENT PRIMARY KEY ,
    id_cour INT NOT NULL,
    titre_lesson VARCHAR(150) NOT NULL,
    position_lesson INT NOT NULL check (position_lesson > 0),
    duration_minutes INT NOT NULL check (duration_minutes > 0),
    UNIQUE (id_cour, position_lesson),
    Foreign Key (id_cour) REFERENCES courses(id_course) on delete CASCADE
    on update CASCADE
);

CREATE Table if NOT exists enrollments(
    id_user INT ,
    id_cours INT,
    PRIMARY KEY(id_user , id_cours),
    FOREIGN KEY (id_user) REFERENCES users(id_user) 
    on delete RESTRICT on update CASCADE,
    FOREIGN KEY (id_cours) REFERENCES courses(id_course) 
    on delete RESTRICT on update CASCADE,
    date_inscription DATE DEFAULT(CURDATE()),
    progression INT NOT NULL check (progression >=0 AND progression <= 100) DEFAULT 0 
);

