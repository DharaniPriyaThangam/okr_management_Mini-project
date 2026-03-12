-- USERS TABLE
CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL,
    role TEXT CHECK(role IN ('admin','user')) NOT NULL,
    department_id INTEGER
);

-- DEPARTMENTS TABLE
CREATE TABLE departments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL
);

-- OKR CYCLES
CREATE TABLE okr_cycles (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    start_date TEXT,
    end_date TEXT,
    is_active INTEGER DEFAULT 0
);

-- OBJECTIVES
CREATE TABLE objectives (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    description TEXT,
    owner_id INTEGER,
    department_id INTEGER,
    cycle_id INTEGER,
    status TEXT
);

-- KEY RESULTS
CREATE TABLE key_results (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    objective_id INTEGER,
    title TEXT,
    target_value INTEGER,
    current_value INTEGER DEFAULT 0
);
