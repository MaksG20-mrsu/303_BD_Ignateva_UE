Set-Content -Path "db_init.sql" -Value @"
-- Таблица сотрудников (с поддержкой увольнения)
CREATE TABLE employees (
    employee_id INTEGER PRIMARY KEY AUTOINCREMENT,
    full_name TEXT NOT NULL,
    phone TEXT,
    hire_date DATE DEFAULT CURRENT_DATE,
    is_fired BOOLEAN DEFAULT 0, -- 0 = работает, 1 = уволен
    salary_percentage REAL NOT NULL CHECK(salary_percentage > 0 AND salary_percentage <= 100) -- % от выручки
);

-- Справочник услуг
CREATE TABLE services (
    service_id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE,
    duration_minutes INTEGER NOT NULL CHECK(duration_minutes > 0),
    price REAL NOT NULL CHECK(price >= 0)
);

-- Записи на обслуживание (Предварительная запись)
CREATE TABLE appointments (
    appointment_id INTEGER PRIMARY KEY AUTOINCREMENT,
    client_name TEXT NOT NULL,
    client_phone TEXT NOT NULL,
    employee_id INTEGER NOT NULL,
    appointment_date DATETIME NOT NULL,
    status TEXT DEFAULT 'Запланировано' CHECK(status IN ('Запланировано', 'Выполнено', 'Отменено')),
    FOREIGN KEY (employee_id) REFERENCES employees(employee_id) ON DELETE RESTRICT
);

-- Услуги в рамках конкретной записи (Связь многие-ко-многим)
CREATE TABLE appointment_services (
    appointment_id INTEGER NOT NULL,
    service_id INTEGER NOT NULL,
    PRIMARY KEY (appointment_id, service_id),
    FOREIGN KEY (appointment_id) REFERENCES appointments(appointment_id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(service_id) ON DELETE RESTRICT
);

-- Фактически выполненные работы (для расчета зарплаты)
CREATE TABLE completed_works (
    work_id INTEGER PRIMARY KEY AUTOINCREMENT,
    appointment_id INTEGER NOT NULL UNIQUE, -- Одна запись = одна выполненная работа
    completion_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    total_amount REAL NOT NULL CHECK(total_amount >= 0),
    FOREIGN KEY (appointment_id) REFERENCES appointments(appointment_id) ON DELETE RESTRICT
);

-- ==========================================
-- Заполнение тестовыми данными
-- ==========================================

INSERT INTO employees (full_name, phone, salary_percentage, is_fired) VALUES 
('Иванов Иван', '+79991112233', 30.0, 0),
('Петров Петр', '+79994445566', 40.0, 1); -- Уволенный сотрудник

INSERT INTO services (name, duration_minutes, price) VALUES 
('Замена масла', 30, 1500.0),
('Шиномонтаж', 60, 3000.0),
('Диагностика', 45, 1000.0);

-- Запись к работающему мастеру
INSERT INTO appointments (client_name, client_phone, employee_id, appointment_date) VALUES 
('Сидоров А.', '+79990001122', 1, '2026-12-05 10:00:00');

-- Услуги для этой записи
INSERT INTO appointment_services (appointment_id, service_id) VALUES 
(1, 1), (1, 3);

-- Выполненная работа (для начисления ЗП)
INSERT INTO completed_works (appointment_id, total_amount) VALUES 
(1, 2500.0);
"@