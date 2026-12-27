SET NAMES utf8mb4;

INSERT INTO categories (nom_categorie, description_categorie) VALUES
('Développement web', 'HTML, CSS, JavaScript et PHP'),
('Base de données', 'SQL, modélisation et MySQL'),
('Design', 'UI, UX et outils de maquettage'),
('Outils', 'Git, GitHub et Docker');

INSERT INTO courses (titre_course, description_course, formateur, niveau, langue, duree, categorie_id, students_count, prix, note, statut, date_publication) VALUES
('HTML et CSS pour débutants', 'Créer ses premières pages web', 'Sara Benali', 'debutant', 'fr', 12, 1, 120, 0.00, 4.6, 'publie', '2026-09-01'),
('JavaScript essentiel', 'Les bases du langage JavaScript', 'Karim Alaoui', 'intermediaire', 'fr', 20, 1, 85, 299.00, 4.4, 'publie', '2026-09-15'),
('PHP et PDO', 'Programmer côté serveur avec PHP', 'Karim Alaoui', 'intermediaire', 'fr', 18, 1, 60, 349.00, 4.2, 'publie', '2026-10-01'),
('SQL pour tous', 'Interroger une base MySQL', 'Nadia Idrissi', 'debutant', 'fr', 15, 2, 40, 199.00, 4.7, 'publie', '2026-10-10'),
('Modélisation ERD', 'Concevoir une base de données', 'Nadia Idrissi', 'intermediaire', 'fr', 10, 2, 30, 249.00, 4.1, 'publie', '2026-11-01'),
('Figma : les bases', 'Maquetter une interface', 'Salma Tazi', 'debutant', 'en', 8, 3, 15, 149.00, NULL, 'publie', '2026-11-20'),
('Docker avancé', 'Compose et déploiement', 'Youssef Amrani', 'avance', 'fr', 14, 4, 0, 399.00, NULL, 'brouillon', NULL),
('Git et GitHub', 'Travailler en équipe avec Git', 'Youssef Amrani', 'debutant', 'fr', 6, 4, 0, 0.00, NULL, 'brouillon', NULL);


INSERT INTO users (nom_complet, email, password_hash, role_user) VALUES
('Admin SkillNest', 'admin@skillnest.test', '$2y$10$SJu2K4iYqA6I7pY7f89MgeROImR3tjnx3PenGIzjUBK9koQ/ZI2Te', 'admin'),
('Amina El Fassi', 'amina@skillnest.test', '$2y$10$QGw0QUn4B/mE8WJfiWAbNuSjvwMzIMhBt/WwXaSJiUb/HaAwoU00O', 'apprenant'),
('Omar Bennani', 'omar@skillnest.test', '$2y$10$QGw0QUn4B/mE8WJfiWAbNuSjvwMzIMhBt/WwXaSJiUb/HaAwoU00O', 'apprenant'),
('Lina Chraibi', 'lina@skillnest.test', '$2y$10$QGw0QUn4B/mE8WJfiWAbNuSjvwMzIMhBt/WwXaSJiUb/HaAwoU00O', 'apprenant'),
('Yassine Berrada', 'yassine@skillnest.test', '$2y$10$QGw0QUn4B/mE8WJfiWAbNuSjvwMzIMhBt/WwXaSJiUb/HaAwoU00O', 'apprenant'),
('Hajar Tahiri', 'hajar@skillnest.test', '$2y$10$QGw0QUn4B/mE8WJfiWAbNuSjvwMzIMhBt/WwXaSJiUb/HaAwoU00O', 'apprenant'),
('Mehdi Lahlou', 'mehdi@skillnest.test', '$2y$10$QGw0QUn4B/mE8WJfiWAbNuSjvwMzIMhBt/WwXaSJiUb/HaAwoU00O', 'apprenant'),
('Salma Ouazzani', 'salma@skillnest.test', '$2y$10$QGw0QUn4B/mE8WJfiWAbNuSjvwMzIMhBt/WwXaSJiUb/HaAwoU00O', 'apprenant'),
('Reda Kettani', 'reda@skillnest.test', '$2y$10$QGw0QUn4B/mE8WJfiWAbNuSjvwMzIMhBt/WwXaSJiUb/HaAwoU00O', 'apprenant');


INSERT INTO lessons (id_cour, titre_lesson, position_lesson, duration_minutes) VALUES
(1, 'Structure d''une page HTML', 1, 30), (1, 'Les balises de texte', 2, 25), (1, 'Premiers styles CSS', 3, 40), (1, 'Mise en page avec Flexbox', 4, 45),
(2, 'Variables et types', 1, 35), (2, 'Fonctions', 2, 40), (2, 'Manipuler le DOM', 3, 50),
(3, 'Installer PHP', 1, 20), (3, 'Connexion PDO', 2, 45), (3, 'Requêtes préparées', 3, 50), (3, 'Sessions', 4, 40),
(4, 'SELECT et WHERE', 1, 30), (4, 'Les jointures', 2, 55), (4, 'GROUP BY et HAVING', 3, 45),
(5, 'Entités et attributs', 1, 25), (5, 'Cardinalités', 2, 35), (5, 'Du MCD au SQL', 3, 40),
(6, 'Interface de Figma', 1, 20), (6, 'Composants', 2, 30), (6, 'Prototype', 3, 35);


INSERT INTO enrollments (id_user, id_cours, date_inscription, progression) VALUES
(2, 1, '2026-10-05', 100), (2, 2, '2026-10-20', 60), (2, 3, '2026-11-02', 20),
(3, 1, '2026-10-06', 80),  (3, 4, '2026-11-10', 45), (3, 5, '2026-11-15', 10),
(4, 1, '2026-10-12', 100), (4, 2, '2026-10-25', 30), (4, 5, '2026-11-18', 0),
(5, 2, '2026-10-28', 75),  (5, 3, '2026-11-05', 50),
(6, 1, '2026-10-14', 55),  (6, 3, '2026-11-08', 90), (6, 4, '2026-11-12', 100),
(7, 4, '2026-11-14', 25),  (7, 5, '2026-11-20', 70),
(8, 1, '2026-10-18', 40),  (8, 5, '2026-11-22', 15),
(9, 2, '2026-11-01', 5),   (9, 3, '2026-11-09', 0);