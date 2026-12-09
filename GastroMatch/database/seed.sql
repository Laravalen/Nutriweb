USE gastromatch_mvp;

-- Usuários de teste (Admin, Chefs Aprovados, Chef Pendente e Clientes em Joinville e Curitiba)
INSERT INTO users (id, name, email, password, role, city, latitude, longitude, is_subscriber) VALUES
(1, 'Curadoria GastroMatch', 'admin@nutriweb.com.br', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Joinville, SC', -26.30440000, -48.84870000, 1),
(2, 'Chef Helena Mansur', 'helena@osteriamansur.com.br', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'creator', 'Joinville, SC', -26.29850000, -48.84620000, 1),
(3, 'Chef Kenji Takahashi', 'kenji@umamilab.com.br', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'creator', 'Joinville, SC', -26.31100000, -48.84200000, 1),
(4, 'Chef Lucas Mendes', 'lucas@bistrosul.com.br', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'creator', 'Joinville, SC', -26.30100000, -48.85100000, 0),
(5, 'Mariana Costa (Joinville)', 'mariana@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'Joinville, SC', -26.30500000, -48.85000000, 0),
(6, 'Rafael Souza (Curitiba - Fora do Raio)', 'rafael@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'Curitiba, PR', -25.42840000, -49.27330000, 1);

-- Perfis Profissionais (2 aprovados, 1 pendente na fila do Admin)
INSERT INTO creator_profiles (user_id, business_name, specialty, cnpj, alvara_number, diploma_code, sanitary_terms_accepted, delivery_radius_km, status, reviewed_by) VALUES
(2, 'Osteria Mansur', 'Cozinha Italiana Artesanal', '12.345.678/0001-90', 'ALV-SC-2026-884', 'IGP-2018-441', 1, 15, 'approved', 1),
(3, 'Umami Lab Joinville', 'Alta Gastronomia Asiática', '98.765.432/0001-10', 'ALV-SC-2026-912', 'LE-CORDON-992', 1, 12, 'approved', 1),
(4, 'Bistrô do Sul', 'Cozinha Brasileira Contemporânea', '45.111.222/0001-55', 'ALV-SC-2026-305', '', 1, 10, 'pending', NULL);

-- Receitas Exclusivas
INSERT INTO recipes (id, creator_id, title, category, dietary_restriction, difficulty, prep_time_minutes, price, included_in_club, description, ingredients, steps, zero_waste_tip, video_stream_token, rating) VALUES
(1, 2, 'Agnolotti del Plin com Manteiga de Sálvia e Nozes', 'Italiana', 'Vegetariana', 'Avançado', 65, 34.90, 1,
 'Massa fresca artesanal recheada com ricota de ovelha, espinafre branqueado e nozes tostadas.',
 "300g de farinha 00\n3 gemas caipiras\n250g de ricota fresca drenada\n80g de nozes pecã tostadas\n15 folhas de sálvia fresca\n90g de manteiga sem sal",
 "1. Misture a farinha com as gemas até obter massa lisa e deixe descansar 30 min.\n2. Processe a ricota com nozes e noz-moscada.\n3. Abra a massa fina, recheie e feche formando os plins.\n4. Cozinhe por 2 minutos e finalize na manteiga espumante com sálvia.",
 "Use os talos do espinafre branqueado em um caldo vegetal aromático para hidratar o recheio.",
 'NW-DRM-ITALIA-001', 4.9),

(2, 3, 'Ramen Tonkotsu Express com Tare de Missô Envelhecido', 'Asiática', 'Sem lactose', 'Intermediário', 45, 29.90, 1,
 'Caldo cremoso emulsificado em 45 minutos com barriga de porco braseada e ovo marinado ajitsuke.',
 "200g de macarrão alcalino para ramen\n500ml de caldo base concentrado\n2 colheres de tare de missô\n2 ovos caipiras marinados (6min30s)\n120g de chashu fatiado\nCebolinha e nori",
 "1. Aqueça o tare de missô no fundo da tigela.\n2. Adicione o caldo fervente emulsificando com fouet.\n3. Cozinhe o macarrão por 90 segundos e escorra bem.\n4. Monte com chashu maçaricado, ovo marinado e cebolinha.",
 "Aproveite as aparas da cebolinha e cascas de alho para aromatizar o óleo finalizador (mayu).",
 'NW-DRM-ASIA-002', 5.0),

(3, 2, 'Risoto de Cogumelos Silvestres e Tartufo', 'Italiana', 'Sem glúten', 'Fácil', 35, 24.90, 1,
 'Arroz Carnaroli cremoso na medida certa sem uso de creme de leite, finalizado com azeite trufado.',
 "180g de arroz Carnaroli\n200g de cogumelos frescos variados\n800ml de caldo de legumes quente\n60ml de vinho branco seco\n50g de parmesão 24 meses\n40g de manteiga gelada",
 "1. Doure os cogumelos em fogo alto e reserve.\n2. Toste o arroz por 2 minutos e deglaceie com vinho branco.\n3. Adicione o caldo aos poucos mexendo sempre por 16 minutos.\n4. Desligue o fogo e faça a mantecatura com manteiga gelada e parmesão.",
 "As bases fibrosas dos cogumelos servem como base principal do caldo de legumes da receita.",
 'NW-DRM-ITALIA-003', 4.8);

-- Kits Mise en Place (Porcionados e Higienizados)
INSERT INTO kits (id, recipe_id, creator_id, title, servings, price, sanitary_certified) VALUES
(1, 1, 2, 'Kit Mise en Place: Agnolotti del Plin (Massa + Recheio + Sálvia)', 2, 78.00, 1),
(2, 2, 3, 'Kit Mise en Place: Ramen Completo (Caldo + Tare + Chashu + Ovos)', 2, 84.50, 1),
(3, 3, 2, 'Kit Mise en Place: Risoto de Cogumelos Frescos Selecionados', 2, 69.00, 1);

-- Posts da Comunidade
INSERT INTO community_posts (recipe_id, user_id, type, content, chef_reply, rating) VALUES
(1, 5, 'result', 'Fiz para o jantar de sexta! A dica de fechar apertando bem o plin evitou que abrisse na água.', 'Ficou excelente, Mariana! O ponto da manteiga noisette faz toda a diferença.', 5),
(1, 6, 'question', 'Posso substituir a farinha 00 por farinha de trigo comum tipo 1?', NULL, 5);

-- Receitas adicionais para que o catálogo e os filtros tenham variedade.
INSERT INTO recipes (id, creator_id, title, category, dietary_restriction, difficulty, prep_time_minutes, price, included_in_club, description, ingredients, steps, zero_waste_tip, video_stream_token, rating) VALUES
(4, 3, 'Nhoque de Mandioquinha com Fonduta de Queijo', 'Brasileira', 'Vegetariana', 'Intermediário', 50, 26.90, 1,
 'Nhoque macio de mandioquinha servido com fonduta aveludada e crocante de sementes tostadas.',
 '500g de mandioquinha cozida e espremida\n1 gema\n120g de farinha de trigo\nSal e noz-moscada\n150g de queijo meia cura\n120ml de creme de leite\nSementes de abóbora tostadas',
 '1. Misture a mandioquinha ainda morna com gema, sal e noz-moscada.\n2. Incorpore a farinha aos poucos, sem sovar demais.\n3. Modele os nhoques e cozinhe até subirem à superfície.\n4. Aqueça o creme, derreta o queijo e sirva sobre os nhoques.\n5. Finalize com sementes tostadas.',
 'As cascas bem higienizadas da mandioquinha podem ser assadas com azeite e ervas até ficarem crocantes.',
 'NW-DRM-BR-004', 4.9),
(5, 2, 'Panna Cotta de Baunilha com Calda de Frutas Vermelhas', 'Italiana', 'Sem glúten', 'Fácil', 25, 19.90, 1,
 'Sobremesa delicada de baunilha, textura sedosa e calda fresca de frutas vermelhas.',
 '400ml de creme de leite\n100ml de leite\n50g de açúcar\n1 colher de chá de baunilha\n6g de gelatina incolor\n150g de frutas vermelhas\n1 colher de sopa de limão',
 '1. Hidrate a gelatina conforme a embalagem.\n2. Aqueça creme, leite, açúcar e baunilha sem ferver.\n3. Dissolva a gelatina na mistura morna.\n4. Distribua em formas e gele por pelo menos 4 horas.\n5. Cozinhe rapidamente as frutas com limão e sirva fria.',
 'Aproveite as cascas de cítricos para aromatizar açúcar ou preparar infusão.',
 'NW-DRM-ITA-005', 4.8),
(6, 3, 'Bowl de Arroz, Legumes Grelhados e Molho de Gergelim', 'Asiática', 'Vegetariana', 'Fácil', 30, 22.90, 1,
 'Uma combinação equilibrada de arroz, legumes tostados e molho cremoso de gergelim com toque cítrico.',
 '200g de arroz japonês\n1 cenoura\n1 abobrinha\n150g de cogumelos\n2 colheres de sopa de tahine\n1 colher de sopa de shoyu\nSuco de meio limão\nGergelim e cebolinha',
 '1. Lave e cozinhe o arroz até ficar macio.\n2. Corte os legumes e grelhe em frigideira bem quente.\n3. Misture tahine, shoyu, limão e água até formar molho fluido.\n4. Monte o bowl com arroz e legumes.\n5. Finalize com molho, gergelim e cebolinha.',
 'Talos de cebolinha e aparas dos legumes podem enriquecer um caldo para a próxima preparação.',
 'NW-DRM-ASIA-006', 4.9),
(7, 2, 'Abóbora Assada com Lentilhas e Ervas Frescas', 'Brasileira', 'Vegetariana', 'Fácil', 40, 21.90, 1,
 'Abóbora caramelizada no forno, lentilhas macias e ervas frescas em um prato colorido e reconfortante.',
 '500g de abóbora cabotiá\n150g de lentilha\n1 cebola roxa\nAzeite\nAlecrim e tomilho\nSalsinha\nSal e pimenta',
 '1. Corte a abóbora em gomos e tempere com azeite, sal e ervas.\n2. Asse a 200°C até dourar e ficar macia.\n3. Cozinhe as lentilhas em água até ficarem macias, mas firmes.\n4. Refogue a cebola e misture às lentilhas.\n5. Sirva com a abóbora e ervas frescas.',
 'Sementes de abóbora podem ser lavadas, secas e tostadas para finalizar o prato.',
 'NW-DRM-BR-007', 4.7),
(8, 3, 'Mousse de Chocolate Intenso com Azeite e Flor de Sal', 'Vegetariana', 'Sem glúten', 'Intermediário', 20, 23.90, 1,
 'Chocolate intenso em uma mousse aerada, finalizada com azeite extravirgem e delicados cristais de flor de sal.',
 '200g de chocolate  meio amargo\n3 ovos pasteurizados\n30g de açúcar\n1 colher de sopa de azeite extravirgem\nFlor de sal',
 '1. Derreta o chocolate em banho-maria e deixe amornar.\n2. Separe claras e gemas; misture as gemas ao chocolate.\n3. Bata as claras com açúcar até obter picos firmes.\n4. Incorpore as claras delicadamente em três etapas.\n5. Refrigere por pelo menos 3 horas e finalize com azeite e flor de sal.',
 'Raspas de chocolate que sobrarem podem ser guardadas para decorar outras sobremesas.',
 'NW-DRM-VEG-008', 5.0);

INSERT INTO kits (id, recipe_id, creator_id, title, servings, price, sanitary_certified) VALUES
(4, 4, 3, 'Kit Nhoque de Mandioquinha com Fonduta', 2, 72.00, 1),
(5, 5, 2, 'Kit Panna Cotta e Frutas Vermelhas', 4, 58.00, 1),
(6, 6, 3, 'Kit Bowl Oriental de Legumes', 2, 64.00, 1),
(7, 7, 2, 'Kit Abóbora Assada e Lentilhas', 2, 55.00, 1),
(8, 8, 3, 'Kit Mousse de Chocolate Intenso', 4, 62.00, 1);

-- Imagens ilustrativas dos pratos (Unsplash).
UPDATE recipes SET image_url = 'https://images.unsplash.com/photo-1551183053-bf91a1d81141?w=1200&auto=format&fit=crop&q=85' WHERE id = 1;
UPDATE recipes SET image_url = 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=1200&auto=format&fit=crop&q=85' WHERE id = 2;
UPDATE recipes SET image_url = 'https://images.unsplash.com/photo-1476124369491-e7addf5db371?w=1200&auto=format&fit=crop&q=85' WHERE id = 3;
UPDATE recipes SET image_url = 'https://images.unsplash.com/photo-1551183053-bf91a1d81141?w=1200&auto=format&fit=crop&q=85' WHERE id = 4;
UPDATE recipes SET image_url = 'https://images.unsplash.com/photo-1488477181946-6428a0291777?w=1200&auto=format&fit=crop&q=85' WHERE id = 5;
UPDATE recipes SET image_url = 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=1200&auto=format&fit=crop&q=85' WHERE id = 6;
UPDATE recipes SET image_url = 'https://images.unsplash.com/photo-1508747703725-719777637510?w=1200&auto=format&fit=crop&q=85' WHERE id = 7;
UPDATE recipes SET image_url = 'https://images.unsplash.com/photo-1511381939415-e44015466834?w=1200&auto=format&fit=crop&q=85' WHERE id = 8;
