-- 1. Tots, del més recent al més antic
SELECT * FROM anuncis ORDER BY creat DESC, id DESC;
-- 2. D'una categoria
SELECT * FROM anuncis WHERE categoria_id = 1;
-- 3. D'un usuari
SELECT * FROM anuncis WHERE usuari_id = 1;
-- 4. JOIN amb categoria i propietari
SELECT a.*, c.nom AS categoria, u.nom AS propietari FROM anuncis a
JOIN categories c ON c.id = a.categoria_id JOIN usuaris u ON u.id = a.usuari_id;
-- 5. Per ID
SELECT * FROM anuncis WHERE id = 1;
-- 6. Quants anuncis té un usuari
SELECT COUNT(*) FROM anuncis WHERE usuari_id = 1;
-- 7. Anuncis per categoria (LEFT JOIN: també les buides)
SELECT c.nom, COUNT(a.id) AS total FROM categories c
LEFT JOIN anuncis a ON a.categoria_id = c.id GROUP BY c.id, c.nom;
-- 8. Ordenats per preu
SELECT * FROM anuncis ORDER BY preu ASC;
-- 9. Preu mitjà d'una categoria
SELECT AVG(preu) FROM anuncis WHERE categoria_id = 1;
