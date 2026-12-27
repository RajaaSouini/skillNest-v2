--les cours publies avec leur categorie
SELECT c.titre_course , categ.nom_categorie from courses c
INNER JOIN categories categ on c.categorie_id = categ.id_categorie  WHERE c.statut = "publie";

--les lessons d un cours dans l ordre

SELECT c.titre_course , l.titre_lesson , l.position_lesson from lessons l
INNER JOIN courses c on l.id_cour = c.id_course where c.id_course =  2 ORDER BY l.position_lesson;
--mes cours avec ma progression

SELECT u.nom_complet , c.titre_course , e.date_inscription , e.progression 
FROM enrollments e 
INNER JOIN users u on e.id_user = u.id_user
INNER JOIN courses c on e.id_cours = c.id_course
WHERE u.id_user = 2
ORDER BY e.date_inscription;

--Nombre d inscrits par cours 

SELECT c.id_course , c.titre_course , COUNT(e.id_user) as nbr_inscrits
FROM courses c 
LEFT JOIN enrollments e on e.id_cours = c.id_course 
GROUP BY c.id_course
ORDER BY nbr_inscrits DESC;

--duree total des leçons de chaque cours 
SELECT c.id_course , c.titre_course, sum(l.duration_minutes) as duree_total_minutes
FROM courses c RIGHT JOIN lessons l 
on l.id_cour = c.id_course 
GROUP BY c.id_course 
ORDER BY duree_total_minutes DESC;

SELECT c.id_course , c.titre_course, sum(l.duration_minutes) as duree_total_minutes
FROM courses c LEFT JOIN lessons l 
on l.id_cour = c.id_course 
GROUP BY c.id_course 
ORDER BY duree_total_minutes DESC;

--Apprenants inscrits à au moins 2 cours 
SELECT u.id_user , u.nom_complet , COUNT(e.id_cours) as nbr_cours
FROM users u 
INNER JOIN enrollments e on e.id_user = u.id_user
GROUP BY u.id_user 
HAVING COUNT(e.id_cours) >= 2
ORDER BY nbr_cours DESC;

--count v1 au nombre reel d inscription 
SELECT c.id_course, c.titre_course,
c.students_count AS students_count_v1,
COUNT(e.id_user) AS inscrits_reels,
c.students_count - COUNT(e.id_user) AS ecart
FROM courses AS c
LEFT JOIN enrollments AS e ON e.id_cours = c.id_course
GROUP BY c.id_course, c.titre_course, c.students_count
ORDER BY c.id_course;