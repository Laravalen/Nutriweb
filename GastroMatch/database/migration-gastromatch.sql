-- MIGRAÇÃO para banco NutriWeb já existente. Execute uma única vez.
USE nutriweb_mvp;
ALTER TABLE recipes ADD COLUMN image_url VARCHAR(500) NULL;
ALTER TABLE community_posts ADD COLUMN image_url VARCHAR(500) NULL;
UPDATE recipes SET image_url = CASE id
 WHEN 1 THEN 'https://images.unsplash.com/photo-1551183053-bf91a1d81141?w=1200&auto=format&fit=crop&q=85'
 WHEN 2 THEN 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=1200&auto=format&fit=crop&q=85'
 WHEN 3 THEN 'https://images.unsplash.com/photo-1476124369491-e7addf5db371?w=1200&auto=format&fit=crop&q=85'
 WHEN 4 THEN 'https://images.unsplash.com/photo-1551183053-bf91a1d81141?w=1200&auto=format&fit=crop&q=85'
 WHEN 5 THEN 'https://images.unsplash.com/photo-1488477181946-6428a0291777?w=1200&auto=format&fit=crop&q=85'
 WHEN 6 THEN 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=1200&auto=format&fit=crop&q=85'
 WHEN 7 THEN 'https://images.unsplash.com/photo-1508747703725-719777637510?w=1200&auto=format&fit=crop&q=85'
 WHEN 8 THEN 'https://images.unsplash.com/photo-1511381939415-e44015466834?w=1200&auto=format&fit=crop&q=85'
 ELSE image_url END;
