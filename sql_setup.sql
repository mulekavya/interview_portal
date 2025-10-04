CREATE DATABASE interview_portal;

USE interview_portal;

CREATE TABLE companies (
    company_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    domain VARCHAR(100)
);

CREATE TABLE questions (
    question_id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT,
    question_text TEXT,
    difficulty VARCHAR(20),
    year INT,
    FOREIGN KEY (company_id) REFERENCES companies(company_id)
);

CREATE TABLE answers (
    answer_id INT AUTO_INCREMENT PRIMARY KEY,
    question_id INT,
    answer_text TEXT,
    FOREIGN KEY (question_id) REFERENCES questions(question_id)
);