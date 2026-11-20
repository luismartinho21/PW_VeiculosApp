USE vehiclesdb;

CREATE TABLE IF NOT EXISTS favoritos (
  utilizador_id INT NOT NULL,
  veiculo_id INT NOT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (utilizador_id, veiculo_id),
  INDEX idx_favoritos_veiculo (veiculo_id),
  CONSTRAINT fk_favorito_utilizador FOREIGN KEY (utilizador_id)
    REFERENCES utilizadores(id) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_favorito_veiculo FOREIGN KEY (veiculo_id)
    REFERENCES veiculos(id) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
