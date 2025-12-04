INSERT INTO packages (name, duration, description, price) VALUES
('Aventura no Pantanal', '3 dias', 'Explore trilhas, passeios na natureza e visitas a áreas de preservação.', 'R$ 1.200'),
('Safari Completo', '5 dias', 'Pacote completo com safari fotográfico, passeio de barco, trilhas e hospedagem premium.', 'R$ 2.500'),
('Experiência Cultural Pantaneira', '2 dias', 'Vivencie a cultura local com culinária típica, música regional e atividades tradicionais.', 'R$ 900');

INSERT INTO package_includes (package_id, item) VALUES
(1, 'Hospedagem'),
(1, 'Café da Manhã'),
(1, 'Guia Local'),
(1, 'Trilha Ecológica'),
(1, 'Transporte Local');

INSERT INTO package_includes (package_id, item) VALUES
(2, 'Hospedagem Premium'),
(2, 'Refeições Inclusas'),
(2, 'Safari Fotográfico'),
(2, 'Passeio de Barco'),
(2, 'Guia Especializado');

INSERT INTO package_includes (package_id, item) VALUES
(3, 'Hospedagem Rústica'),
(3, 'Culinária Típica'),
(3, 'Apresentação Cultural'),
(3, 'Cavalgada Tradicional');