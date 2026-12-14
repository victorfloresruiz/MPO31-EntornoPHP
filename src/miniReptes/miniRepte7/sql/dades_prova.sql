SET NAMES utf8mb4;
USE resell;
-- Usuari de demostració: no pot iniciar sessió (no té cap hash vàlid)
INSERT INTO usuaris (id,nom,email,password) VALUES (1,'Demo','demo@example.com','!');
INSERT INTO categories (id,nom) VALUES (1,'Consoles'),(2,'Videojocs'),(3,'Ordinadors'),(4,'Mòbils'),(5,'Roba'),(6,'Bicicletes'),(7,'Altres');
INSERT INTO anuncis (titol,descripcio,preu,categoria_id,usuari_id) VALUES
('Nintendo Switch','Amb base i dos comandaments.',180,1,1),
('PlayStation 4','500 GB, funciona perfectament.',120,1,1),
('Zelda Breath of the Wild','Amb la caixa original.',35,2,1),
('Portàtil Lenovo','8 GB de RAM i SSD de 256 GB.',220,3,1),
('iPhone 11','Bateria al 84%.',190,4,1),
('Jaqueta texana','Talla M, poc usada.',18,5,1),
('Bicicleta de muntanya','Roda de 27,5 polzades.',150,6,1),
('Làmpada d''escriptori','LED regulable.',12,7,1);
