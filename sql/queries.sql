-- use skillnest;
-- -- Afficher les cours
-- select * from courses;
-- -- Afficher titre, formateur de la table cours
-- select titre,formateur,prix from courses;
-- --Afficher des collones de la table cours avec condition
-- select titre,formateur,prix,statut from courses 
-- where statut = 'publie';
-- SELECT titre,formateur,prix from courses
-- WHERE prix = 0;
-- --double condition using and
-- SELECT titre,langue,niveau from courses WHERE
-- niveau = 'debutant' AND langue = 'fr';
-- --using between
-- SELECT titre,prix from courses where prix BETWEEN 100 and 300 ;

-- SELECT titre,prix from courses where prix BETWEEN 100 and 300 
-- and titre = 'C#';
-- -- using or
-- SELECT titre,langue from courses where langue = 'fr' or langue = 'en';
-- -- using differente requettes avec like
-- SELECT titre from courses where titre LIKE '%C';
-- SELECT titre from courses where titre LIKE 'C%';
-- SELECT titre from courses where titre LIKE '%a%';
-- --using in 
-- SELECT titre from courses where titre in ('Java','Figma');
-- -- order by 
-- SELECT titre,date_publication from courses 
-- ORDER BY date_publication DESC;

-- SELECT titre,note from courses
-- ORDER BY note DESC LIMIT 5;
-- -- distinct
-- SELECT DISTINCT formateur from courses;
-- UPDATE courses set note = null where categorie_id=2;
-- SELECT titre,note from courses WHERE
-- note is NULL;
-- -- les fonctions d agregations
-- SELECT COUNT(*) from courses WHERE statut = 'publie';
-- SELECT ROUND(AVG(prix),2) as moyenne_total FROM courses ;
-- SELECT SUM(prix) as prix_total from courses;
-- SELECT MAX(prix) from courses;
-- SELECT MIN(prix) from courses;
-- SELECT sum(nombre_inscrits) as total_inscrits from courses;

-- SELECT sum(prix) * sum(nombre_inscrits) as chiffre_affaires from courses;
-- SELECT niveau , COUNT(*) as nombre_cours from courses
-- GROUP BY niveau;
-- SELECT formateur , sum(nombre_inscrits) as nombre_inscrits_par_format FROM courses
-- GROUP BY formateur ORDER BY nombre_inscrits_par_format DESC; 

-- SELECT formateur , COUNT(*) as nombre_cours from courses
-- where statut = 'publie' GROUP BY formateur  ;

-- SELECT formateur , COUNT(*) as nombre_cours from courses
-- where statut = 'publie' GROUP BY formateur   HAVING COUNT(*) >= 3;

-- --Intersection
-- SELECT * from apprenants 
-- INNER join inscription on apprenants.id_apprenant = inscription.id_appr ;

-- --left join 
-- SELECT * from apprenants 
-- LEFT JOIN inscription on apprenants.id_apprenant = inscription.id_appr;

-- --right join 
-- SELECT * from apprenants 
-- RIGHT join inscription on apprenants.id_apprenant = inscription.id_appr;

-- --full outer join (union)

-- SELECT * from apprenants
-- RIGHT JOIN inscription ON apprenants.id_apprenant = inscription.id_appr
-- UNION
-- SELECT * from apprenants
-- LEFT JOIN inscription ON apprenants.id_apprenant = inscription.id_appr;

-- -- left exclusif a sans b

-- SELECT * FROM apprenants 
-- left JOIN inscription on apprenants.id_apprenant = inscription.id_appr 
-- where inscription.id_appr is null ;

-- -- right exclusif b sans a

-- SELECT * FROM apprenants
-- RIGHT JOIN inscription on apprenants.id_apprenant = inscription.id_appr
-- WHERE apprenants.id_apprenant is null;

-- -- full exclusif 

-- SELECT * FROM apprenants
-- LEFT JOIN inscription ON apprenants.id_apprenant = inscription.id_appr
-- WHERE inscription.id_appr IS NULL
-- UNION
-- SELECT * FROM apprenants
-- RIGHT JOIN inscription ON apprenants.id_apprenant = inscription.id_appr
-- WHERE apprenants.id_apprenant IS NULL;

-- --cross join 
-- SELECT * FROM apprenants CROSS JOIN inscription;

-- -- chercher les cours de Nada
-- SELECT * from apprenants 
-- INNER JOIN inscription on apprenants.id_apprenant = inscription.id_appr
-- where apprenants.nom_complet = "Nada Ouazzani"; 

-- -- les inscrits au cour 2 

-- SELECT nom_complet from apprenants
-- INNER JOIN inscription on apprenants.id_apprenant = inscription.id_appr
-- where inscription.id_cours = 2 ;

-- -- les inscriptions depuis 1 er septembre 2026 

-- SELECT nom_complet from apprenants 
-- INNER JOIN inscription on apprenants.id_apprenant = inscription.id_appr
-- where inscription.date_inscription >= '2026-09-01';

-- -- les apprenants sans age rensigné 

-- SELECT nom_complet , age from apprenants
-- INNER join inscription on apprenants.id_apprenant = inscription.id_appr
-- where age is null ;

-- -- le nombre d inscription de chaque apprenant 

-- SELECT a.nom_complet , COUNT(i.id_cours) as nbr_inscriptions 
-- from apprenants a 
-- INNER JOIN inscription i on a.id_apprenant = i.id_appr
-- group by a.nom_complet ;


-- SELECT a.nom_complet, COUNT(i.id_cours) AS nb_inscriptions
-- FROM apprenants a
-- LEFT JOIN inscription i ON a.id_apprenant = i.id_appr
-- GROUP BY a.id_apprenant, a.nom_complet;

-- -- ceux qui ont les 5 nombreux inscriptions 
-- SELECT a.nom_complet , COUNT(i.id_cours) as nbr_inscr
-- FROM apprenants a 
-- INNER JOIN inscription i on a.id_apprenant = i.id_appr
-- GROUP BY a.nom_complet 
-- ORDER BY nbr_inscr DESC LIMIT 5 ;

-- -- au moins 3 inscriptions 

-- SELECT a.nom_complet , COUNT(i.id_cours) as nbr_inscr
-- FROM apprenants a 
-- INNER JOIN inscription i on a.id_apprenant = i.id_appr
-- GROUP BY a.nom_complet HAVING nbr_inscr >= 3 ;

-- -- la derniere inscription de chaque apprenant 

-- SELECT a.nom_complet , max(i.date_inscription) as derrniere_inscription
-- FROM apprenants a 
-- INNER JOIN inscription i on a.id_apprenant = i.id_appr
-- GROUP BY a.nom_complet ;

-- SELECT a.nom_complet, MAX(i.date_inscription) AS derniere_inscription
-- FROM apprenants a
-- LEFT JOIN inscription i ON a.id_apprenant = i.id_appr
-- GROUP BY a.id_apprenant, a.nom_complet;