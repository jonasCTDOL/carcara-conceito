CREATE EXTENSION IF NOT EXISTS postgis;

CREATE TABLE IF NOT EXISTS relatos (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    telefone VARCHAR(20),
    observacao TEXT,
    localizacao GEOMETRY(Point, 4326),
    imagem_path VARCHAR(255),
    data_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
