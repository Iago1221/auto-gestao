ALTER TABLE agendamentos DROP COLUMN IF EXISTS status;

ALTER TABLE ordens_servico DROP CONSTRAINT IF EXISTS ordens_servico_status_check;

UPDATE ordens_servico SET status = CASE
    WHEN status = 3 THEN 2
    WHEN status = 4 THEN 3
    ELSE 1
END;

ALTER TABLE ordens_servico ADD CONSTRAINT ordens_servico_status_check CHECK (status IN (1, 2, 3));
