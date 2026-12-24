--ERROR 1062 (23000): Duplicate entry '2-1' for key 'enrollments.PRIMARY'
INSERT INTO enrollments (id_user, id_cours) VALUES (2, 1);

--ERROR 3819 (HY000): Check constraint 'enrollments_chk_1' is violated. 
--progression entre 0 et 100
INSERT INTO enrollments(id_user , id_cours,progression) VALUES (9,1,120);

--ERROR 1451 (23000): Cannot delete or update a parent row: a foreign key constraint fails (`skillnest-v2`.`enrollments`, CONSTRAINT `enrollments_ibfk_2` FOREIGN KEY (`id_cours`) REFERENCES `courses` (`id_course`) ON DELETE RESTRICT ON UPDATE CASCADE)
delete from courses where id_course = 1;

--ERROR 1062 (23000): Duplicate entry '1-1' for key 'lessons.id_cour'
INSERT INTO lessons (id_cour , titre_lesson , position_lesson , duration_minutes) VALUES
(1, 'Doublon' , 1 , 10);

--ERROR 1062 (23000): Duplicate entry 'amina@skillnest.test' for key 'users.email'
INSERT INTO users (nom_complet , email, password_hash) VALUES
('Test', 'amina@skillnest.test','x');