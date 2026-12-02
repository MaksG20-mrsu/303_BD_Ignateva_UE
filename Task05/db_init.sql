Set-Content -Path "db_init.sql" -Value @"
-- Создание таблиц в 3НФ с учетом правил логической целостности
CREATE TABLE users (
    user_id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT NOT NULL UNIQUE,
    first_name TEXT NOT NULL,
    last_name TEXT NOT NULL,
    gender TEXT NOT NULL CHECK (gender IN ('Мужской', 'Женский')),
    registration_date DATETIME DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE genres (
    genre_id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE
);
CREATE TABLE movies (
    movie_id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    release_year INTEGER NOT NULL,
    genre_id INTEGER,
    FOREIGN KEY (genre_id) REFERENCES genres(genre_id) ON DELETE SET NULL
);
CREATE TABLE reviews (
    review_id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    movie_id INTEGER NOT NULL,
    rating INTEGER NOT NULL CHECK (rating >= 0 AND rating <= 5),
    review_text TEXT,
    review_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (movie_id) REFERENCES movies(movie_id) ON DELETE RESTRICT
);
CREATE INDEX idx_users_last_name ON users(last_name);
CREATE INDEX idx_movies_title ON movies(title);
CREATE INDEX idx_movies_year ON movies(release_year);
INSERT INTO users (email, first_name, last_name, gender) VALUES 
('ivanov@mail.ru', 'Иван', 'Иванов', 'Мужской'),
('petrova@mail.ru', 'Анна', 'Петрова', 'Женский');
INSERT INTO genres (name) VALUES ('Боевик'), ('Комедия'), ('Драма');
INSERT INTO movies (title, release_year, genre_id) VALUES 
('Терминатор', 1984, 1),
('Иван Васильевич меняет профессию', 1973, 2),
('Форрест Гамп', 1994, 3);
INSERT INTO reviews (user_id, movie_id, rating, review_text) VALUES 
(1, 1, 5, 'Классика'),
(2, 2, 4, 'Очень смешно');
"@