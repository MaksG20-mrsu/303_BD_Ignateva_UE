Set-Content -Path "data_add.sql" -Value @"
INSERT INTO users (email, first_name, last_name, gender, registration_date) VALUES 
('student1@mrsu.ru', 'Алексей', 'Смирнов', 'Мужской', datetime('now')),
('student2@mrsu.ru', 'Мария', 'Кузнецова', 'Женский', datetime('now')),
('student3@mrsu.ru', 'Дмитрий', 'Попов', 'Мужской', datetime('now')),
('student4@mrsu.ru', 'Елена', 'Васильева', 'Женский', datetime('now')),
('ignateva@mrsu.ru', 'Ульяна', 'Игнатьева', 'Женский', datetime('now'));
INSERT INTO movies (title, release_year, genre_id) VALUES 
('Матрица', 1999, (SELECT genre_id FROM genres WHERE name = 'Боевик')),
('Мальчишник в Вегасе', 2009, (SELECT genre_id FROM genres WHERE name = 'Комедия')),
('Зеленая миля', 1999, (SELECT genre_id FROM genres WHERE name = 'Драма'));
INSERT INTO reviews (user_id, movie_id, rating, review_text, review_date) VALUES 
((SELECT user_id FROM users WHERE email = 'ignateva@mrsu.ru'), 
 (SELECT movie_id FROM movies WHERE title = 'Матрица'), 
 5, 'Отличный фильм, заставляет задуматься.', datetime('now')),
((SELECT user_id FROM users WHERE email = 'ignateva@mrsu.ru'), 
 (SELECT movie_id FROM movies WHERE title = 'Мальчишник в Вегасе'), 
 4, 'Легкая комедия на вечер.', datetime('now')),
((SELECT user_id FROM users WHERE email = 'ignateva@mrsu.ru'), 
 (SELECT movie_id FROM movies WHERE title = 'Зеленая миля'), 
 5, 'Очень трогательная история.', datetime('now'));
"@