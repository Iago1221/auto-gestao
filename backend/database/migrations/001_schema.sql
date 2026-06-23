CREATE TABLE marcas (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE clientes (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    telefone VARCHAR(20),
    email VARCHAR(150),
    status SMALLINT NOT NULL DEFAULT 1 CHECK (status IN (1, 2))
);

CREATE TABLE veiculos (
    id SERIAL PRIMARY KEY,
    placa VARCHAR(10) NOT NULL UNIQUE,
    modelo VARCHAR(100) NOT NULL,
    marca_id INTEGER NOT NULL REFERENCES marcas(id),
    proprietario_id INTEGER NOT NULL REFERENCES clientes(id)
);

CREATE TABLE fornecedores (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    telefone VARCHAR(20),
    email VARCHAR(150)
);

CREATE TABLE itens (
    id SERIAL PRIMARY KEY,
    sku VARCHAR(8) NOT NULL UNIQUE,
    descricao VARCHAR(255) NOT NULL,
    fornecedor_id INTEGER REFERENCES fornecedores(id),
    quantidade INTEGER NOT NULL DEFAULT 0,
    estoque_minimo INTEGER NOT NULL DEFAULT 0,
    custo NUMERIC(12, 2) NOT NULL DEFAULT 0,
    preco_venda NUMERIC(12, 2) NOT NULL DEFAULT 0
);

CREATE TABLE servicos (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    preco_padrao NUMERIC(12, 2) NOT NULL DEFAULT 0
);

CREATE TABLE ordens_servico (
    id SERIAL PRIMARY KEY,
    status SMALLINT NOT NULL DEFAULT 1 CHECK (status IN (1, 2, 3)),
    veiculo_id INTEGER NOT NULL REFERENCES veiculos(id),
    created_at TIMESTAMP NOT NULL DEFAULT NOW()
);

CREATE TABLE agendamentos (
    id SERIAL PRIMARY KEY,
    data DATE NOT NULL,
    hora TIME NOT NULL,
    ordem_servico_id INTEGER NOT NULL UNIQUE REFERENCES ordens_servico(id) ON DELETE CASCADE
);

CREATE TABLE servicos_os (
    id SERIAL PRIMARY KEY,
    ordem_servico_id INTEGER NOT NULL REFERENCES ordens_servico(id) ON DELETE CASCADE,
    servico_id INTEGER NOT NULL REFERENCES servicos(id),
    quantidade INTEGER NOT NULL DEFAULT 1,
    preco_cobrado NUMERIC(12, 2) NOT NULL
);

CREATE TABLE itens_os (
    id SERIAL PRIMARY KEY,
    ordem_servico_id INTEGER NOT NULL REFERENCES ordens_servico(id) ON DELETE CASCADE,
    item_id INTEGER NOT NULL REFERENCES itens(id),
    quantidade INTEGER NOT NULL DEFAULT 1,
    preco_cobrado NUMERIC(12, 2) NOT NULL
);

CREATE TABLE movimentacoes (
    id SERIAL PRIMARY KEY,
    item_id INTEGER NOT NULL REFERENCES itens(id),
    quantidade INTEGER NOT NULL,
    tipo SMALLINT NOT NULL CHECK (tipo IN (1, 2, 3)),
    ordem_servico_id INTEGER REFERENCES ordens_servico(id),
    created_at TIMESTAMP NOT NULL DEFAULT NOW()
);

CREATE INDEX idx_veiculos_proprietario ON veiculos(proprietario_id);
CREATE INDEX idx_ordens_veiculo ON ordens_servico(veiculo_id);
CREATE INDEX idx_movimentacoes_item ON movimentacoes(item_id);

INSERT INTO marcas (nome) VALUES
    ('Chevrolet'), ('Fiat'), ('Ford'), ('Honda'), ('Hyundai'),
    ('Renault'), ('Toyota'), ('Volkswagen'), ('Outra');

INSERT INTO servicos (nome, preco_padrao) VALUES
    ('Lavagem Simples', 35.00),
    ('Lavagem Completa', 60.00),
    ('Polimento', 150.00),
    ('Troca de Óleo', 120.00),
    ('Alinhamento e Balanceamento', 180.00);
