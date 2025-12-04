INSERT INTO admins (name, email, password)
VALUES (
    'Administrador',
    'admin@painel.com',
    SHA2('123456', 256)  -- senha: 123456
);
