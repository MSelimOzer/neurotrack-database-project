-- ============================================================
-- CS306 Database Systems Term Project – Phase 4
-- Group 41: Zehra Nehir Durak (34070), Mustafa Selim Özer (33793)
-- Cognitive Performance Tracking Database – Full SQL Dump
-- ============================================================

DROP DATABASE IF EXISTS cognitive_db;
CREATE DATABASE cognitive_db;
USE cognitive_db;

-- ============================================================
-- TABLE DEFINITIONS
-- ============================================================

CREATE TABLE User (
    user_id      CHAR(20)     PRIMARY KEY,
    name         VARCHAR(50)  NOT NULL,
    email        VARCHAR(60)  NOT NULL UNIQUE,
    total_score  INTEGER      DEFAULT 0,
    created_at   DATE         NOT NULL
);

CREATE TABLE DailyRecord (
    record_id     CHAR(20)  PRIMARY KEY,
    user_id       CHAR(20)  NOT NULL,
    date          DATE      NOT NULL,
    screen_time   INTEGER   NOT NULL,
    phone_pickups INTEGER   NOT NULL,
    FOREIGN KEY (user_id) REFERENCES User(user_id)
        ON DELETE CASCADE
);

CREATE TABLE DistractionTime (
    distraction_id INTEGER      PRIMARY KEY,
    record_id      CHAR(20)     NOT NULL,
    app_name       VARCHAR(20)  NOT NULL,
    time_spent     INTEGER      NOT NULL,
    FOREIGN KEY (record_id) REFERENCES DailyRecord(record_id)
        ON DELETE CASCADE
);

CREATE TABLE NeuroScore (
    neuroscore_id  CHAR(20)  PRIMARY KEY,
    user_id        CHAR(20)  NOT NULL,
    recent_score   INTEGER   NOT NULL,
    weekly_change  INTEGER   DEFAULT 0,
    calculated_at  DATE      NOT NULL,
    FOREIGN KEY (user_id) REFERENCES User(user_id)
        ON DELETE CASCADE
);

CREATE TABLE Memory (
    memory_id      CHAR(20)      PRIMARY KEY,
    neuroscore_id  CHAR(20)      NOT NULL,
    game_score     INTEGER       NOT NULL,
    accuracy       DECIMAL(5,2)  NOT NULL,
    reaction_time  DECIMAL(8,2)  NOT NULL,
    test_date      DATE          NOT NULL,
    FOREIGN KEY (neuroscore_id) REFERENCES NeuroScore(neuroscore_id)
        ON DELETE CASCADE
);

CREATE TABLE Attention (
    attention_id   CHAR(20)      PRIMARY KEY,
    neuroscore_id  CHAR(20)      NOT NULL,
    puzzle_score   INTEGER       NOT NULL,
    accuracy       DECIMAL(5,2)  NOT NULL,
    reaction_time  DECIMAL(8,2)  NOT NULL,
    test_date      DATE          NOT NULL,
    FOREIGN KEY (neuroscore_id) REFERENCES NeuroScore(neuroscore_id)
        ON DELETE CASCADE
);

-- ============================================================
-- MOCK DATA
-- ============================================================

INSERT INTO User (user_id, name, email, total_score, created_at) VALUES
('U001', 'Ali Yilmaz',    'ali.yilmaz@example.com',    245, '2026-03-01'),
('U002', 'Ayse Demir',    'ayse.demir@example.com',    310, '2026-03-02'),
('U003', 'Mehmet Kaya',   'mehmet.kaya@example.com',   198, '2026-03-03'),
('U004', 'Zeynep Arslan', 'zeynep.arslan@example.com', 355, '2026-03-04'),
('U005', 'Can Ekinci',    'can.ekinci@example.com',    287, '2026-03-05');

INSERT INTO DailyRecord (record_id, user_id, date, screen_time, phone_pickups) VALUES
('R001', 'U001', '2026-03-10', 240, 55),
('R002', 'U001', '2026-03-11', 210, 48),
('R003', 'U002', '2026-03-10', 300, 70),
('R004', 'U002', '2026-03-11', 280, 65),
('R005', 'U003', '2026-03-10', 190, 40),
('R006', 'U003', '2026-03-11', 220, 45),
('R007', 'U004', '2026-03-10', 160, 30),
('R008', 'U004', '2026-03-11', 175, 34),
('R009', 'U005', '2026-03-10', 260, 60),
('R010', 'U005', '2026-03-11', 230, 50);

INSERT INTO DistractionTime (distraction_id, record_id, app_name, time_spent) VALUES
(1,  'R001', 'Instagram', 60),  (2,  'R001', 'YouTube',   45),
(3,  'R002', 'WhatsApp',  35),  (4,  'R002', 'Instagram', 50),
(5,  'R003', 'TikTok',    90),  (6,  'R003', 'YouTube',   40),
(7,  'R004', 'Instagram', 75),  (8,  'R004', 'Twitter',   30),
(9,  'R005', 'YouTube',   20),  (10, 'R005', 'WhatsApp',  25),
(11, 'R006', 'TikTok',    35),  (12, 'R006', 'Instagram', 40),
(13, 'R007', 'YouTube',   15),  (14, 'R007', 'WhatsApp',  10),
(15, 'R008', 'Instagram', 20),  (16, 'R008', 'Twitter',   15),
(17, 'R009', 'TikTok',    70),  (18, 'R009', 'Instagram', 55),
(19, 'R010', 'YouTube',   30),  (20, 'R010', 'WhatsApp',  20);

INSERT INTO NeuroScore (neuroscore_id, user_id, recent_score, weekly_change, calculated_at) VALUES
('N001', 'U001', 78,  4, '2026-03-10'), ('N002', 'U001', 81,  3, '2026-03-17'),
('N003', 'U002', 88,  6, '2026-03-10'), ('N004', 'U002', 90,  2, '2026-03-17'),
('N005', 'U003', 64, -1, '2026-03-10'), ('N006', 'U003', 67,  3, '2026-03-17'),
('N007', 'U004', 92,  5, '2026-03-10'), ('N008', 'U004', 95,  3, '2026-03-17'),
('N009', 'U005', 73,  1, '2026-03-10'), ('N010', 'U005', 76,  3, '2026-03-17');

INSERT INTO Memory (memory_id, neuroscore_id, game_score, accuracy, reaction_time, test_date) VALUES
('M001', 'N001', 75, 82.50, 1.85, '2026-03-10'), ('M002', 'N002', 79, 85.00, 1.72, '2026-03-17'),
('M003', 'N003', 86, 91.20, 1.40, '2026-03-10'), ('M004', 'N004', 89, 93.10, 1.35, '2026-03-17'),
('M005', 'N005', 60, 70.00, 2.10, '2026-03-10'), ('M006', 'N006', 65, 74.80, 1.95, '2026-03-17'),
('M007', 'N007', 91, 95.50, 1.22, '2026-03-10'), ('M008', 'N008', 94, 97.00, 1.15, '2026-03-17'),
('M009', 'N009', 70, 79.40, 1.88, '2026-03-10'), ('M010', 'N010', 74, 81.00, 1.76, '2026-03-17');

INSERT INTO Attention (attention_id, neuroscore_id, puzzle_score, accuracy, reaction_time, test_date) VALUES
('A001', 'N001', 80, 84.00, 1.90, '2026-03-10'), ('A002', 'N002', 83, 86.30, 1.80, '2026-03-17'),
('A003', 'N003', 87, 90.50, 1.45, '2026-03-10'), ('A004', 'N004', 91, 92.80, 1.38, '2026-03-17'),
('A005', 'N005', 62, 71.20, 2.20, '2026-03-10'), ('A006', 'N006', 66, 75.00, 2.00, '2026-03-17'),
('A007', 'N007', 93, 96.00, 1.18, '2026-03-10'), ('A008', 'N008', 96, 97.40, 1.10, '2026-03-17'),
('A009', 'N009', 72, 80.00, 1.92, '2026-03-10'), ('A010', 'N010', 77, 83.60, 1.81, '2026-03-17');

-- ============================================================
-- TRIGGER 1 (Zehra Nehir Durak)
-- Name: trg_update_total_score_on_neuroscore_insert
-- Description: When a new NeuroScore is inserted, automatically
--   updates the user's total_score in the User table.
--   If recent_score >= 80, adds 10 points (rewarding high performance).
--   If recent_score < 80, adds 5 points (still rewarding participation).
-- ============================================================

DELIMITER $$
CREATE TRIGGER trg_update_total_score_on_neuroscore_insert
AFTER INSERT ON NeuroScore
FOR EACH ROW
BEGIN
    IF NEW.recent_score >= 80 THEN
        UPDATE User
        SET total_score = total_score + 10
        WHERE user_id = NEW.user_id;
    ELSE
        UPDATE User
        SET total_score = total_score + 5
        WHERE user_id = NEW.user_id;
    END IF;
END$$
DELIMITER ;

-- ============================================================
-- TRIGGER 2 (Mustafa Selim Özer)
-- Name: trg_prevent_negative_weekly_change
-- Description: When a NeuroScore is inserted or updated, if
--   weekly_change is negative (score declined), it is clamped
--   to 0. This protects the user's score from going below baseline.
--   Case 1: weekly_change is negative → set to 0
--   Case 2: weekly_change is non-negative → keep as is
-- ============================================================

DELIMITER $$
CREATE TRIGGER trg_prevent_negative_weekly_change
BEFORE INSERT ON NeuroScore
FOR EACH ROW
BEGIN
    IF NEW.weekly_change < 0 THEN
        SET NEW.weekly_change = 0;
    END IF;
END$$
DELIMITER ;

-- ============================================================
-- STORED PROCEDURE 1 (Zehra Nehir Durak)
-- Name: sp_get_user_performance_summary
-- Description: Given a user_id, returns the user's name,
--   their latest NeuroScore, average memory accuracy, and
--   average attention accuracy — a full cognitive summary.
-- Parameters: p_user_id CHAR(20)
-- ============================================================

DELIMITER $$
CREATE PROCEDURE sp_get_user_performance_summary(IN p_user_id CHAR(20))
BEGIN
    SELECT
        u.name                                              AS user_name,
        u.total_score                                       AS total_score,
        (SELECT recent_score FROM NeuroScore
         WHERE user_id = p_user_id
         ORDER BY calculated_at DESC LIMIT 1)              AS latest_neuro_score,
        ROUND((SELECT AVG(m.accuracy)
               FROM Memory m
               JOIN NeuroScore ns ON m.neuroscore_id = ns.neuroscore_id
               WHERE ns.user_id = p_user_id), 2)           AS avg_memory_accuracy,
        ROUND((SELECT AVG(a.accuracy)
               FROM Attention a
               JOIN NeuroScore ns ON a.neuroscore_id = ns.neuroscore_id
               WHERE ns.user_id = p_user_id), 2)           AS avg_attention_accuracy
    FROM User u
    WHERE u.user_id = p_user_id;
END$$
DELIMITER ;

-- ============================================================
-- STORED PROCEDURE 2 (Mustafa Selim Özer)
-- Name: sp_get_top_distraction_apps
-- Description: Given a user_id and a limit N, returns the top N
--   most-used distraction apps for that user (by total time spent),
--   ordered descending. Useful for identifying worst habits.
-- Parameters: p_user_id CHAR(20), p_limit INT
-- ============================================================

DELIMITER $$
CREATE PROCEDURE sp_get_top_distraction_apps(IN p_user_id CHAR(20), IN p_limit INT)
BEGIN
    SELECT
        dt.app_name,
        SUM(dt.time_spent) AS total_time_spent
    FROM DistractionTime dt
    JOIN DailyRecord dr ON dt.record_id = dr.record_id
    WHERE dr.user_id = p_user_id
    GROUP BY dt.app_name
    ORDER BY total_time_spent DESC
    LIMIT p_limit;
END$$
DELIMITER ;
