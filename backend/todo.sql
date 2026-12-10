CREATE TABLE IF NOT EXISTS tasks (
    sn INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    task_id VARCHAR(50) NOT NULL UNIQUE,
    task_name VARCHAR(255) NOT NULL,
    task_date DATE NOT NULL DEFAULT (CURRENT_DATE),
    task_status VARCHAR(20) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tasks (task_id, task_name, task_status) VALUES
('TSK-101', 'Design database schema', 'done'),
('TSK-102', 'Connect JS dataset to PHP', 'pending');
