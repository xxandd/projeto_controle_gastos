CREATE DATABASE IF NOT EXISTS controle_gastos DEFAULT CHARACTER SET utf8mb4;
USE controle_gastos;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    foto VARCHAR(255)
);

CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL
);

CREATE TABLE despesas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    descricao VARCHAR(100) NOT NULL,
    valor DECIMAL(10, 2) NOT NULL,
    data_gasto DATE NOT NULL,
    usuario_id INT NOT NULL,
    categoria_id INT NOT NULL,
    tags VARCHAR(255),
    comprovante VARCHAR(255),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);

INSERT INTO categorias (nome) VALUES
('Alimentação'), ('Transporte'), ('Contas de Casa'), ('Lazer'),
('Saúde'), ('Educação'), ('Assinaturas'), ('Vestuário'),
('Pets'), ('Viagens'), ('Beleza e Cuidados'), ('Impostos');

INSERT INTO usuarios (nome, email, senha, foto) VALUES
('Usuário Padrão', 'user@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'padrao.jpg'),
('Ana Silva', 'ana@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ana.jpg'),
('Bruno Costa', 'bruno@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'bruno.jpg'),
('Carla Souza', 'carla@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'carla.jpg'),
('Diego Lima', 'diego@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'diego.jpg'),
('Elena Rocha', 'elena@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'elena.jpg'),
('Fábio Alves', 'fabio@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'fabio.jpg'),
('Gisele Martins', 'gisele@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'gisele.jpg'),
('Hugo Ferreira', 'hugo@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'hugo.jpg');

INSERT INTO despesas (descricao, valor, data_gasto, usuario_id, categoria_id, tags, comprovante) VALUES
('Almoço no restaurante', 45.90, '2026-11-20', 1, 1, 'Pix, Essencial', 'comprovante_almoco.jpg'),
('Abastecimento de gasolina', 180.00, '2026-11-21', 2, 2, 'Cartão de Crédito, Fixo', 'nota_posto.pdf'),
('Conta de energia elétrica', 210.50, '2026-11-22', 3, 3, 'Débito Automático, Fixo', 'conta_luz.pdf'),
('Ingressos de cinema', 68.00, '2026-11-24', 4, 4, 'Cartão de Crédito, Fim de Semana', NULL),
('Compra de medicamentos', 95.30, '2026-11-25', 5, 5, 'Pix, Urgente', 'recibo_farmacia.jpg'),
('Mensalidade curso online', 129.90, '2026-11-27', 6, 6, 'Cartão de Crédito, Recorrente', NULL),
('Streaming de música e vídeo', 54.90, '2026-11-29', 7, 7, 'Cartão de Crédito, Recorrente', NULL),
('Ração e petiscos', 115.00, '2026-12-01', 8, 9, 'Pix, Mensal', 'nota_pet.jpg');
