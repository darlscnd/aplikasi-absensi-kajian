CREATE TABLE students (
  id SERIAL PRIMARY KEY,
  uid VARCHAR(64) UNIQUE NOT NULL,
  first_name VARCHAR(64) NOT NULL,
  last_name VARCHAR(64) NOT NULL,
  class_name VARCHAR(32) NOT NULL,
  active BOOLEAN DEFAULT TRUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE daily_status (
  id SERIAL PRIMARY KEY,
  student_id INT NOT NULL REFERENCES students(id) ON DELETE CASCADE,
  status_date DATE NOT NULL,
  has_menstruation BOOLEAN NOT NULL,
  source VARCHAR(32) DEFAULT 'rfid',
  notes VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT uniq_student_date UNIQUE (student_id, status_date)
);

CREATE TABLE webhook_log (
  id SERIAL PRIMARY KEY,
  payload JSONB,
  received_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);