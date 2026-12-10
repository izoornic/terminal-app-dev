-- V 2.2.14: ispravka hijerarhije lokacija bankomata (blokacijas) posle buga u izmeni lokacije.
--
-- Izmena podlokacije je postavljala parent_id = sopstveni id (podlokacija "samoj sebi"),
-- a izmena glavne lokacije bi postavila parent_id = NULL. Ispravka:
--   1. podlokacija (is_duplicate = 1) sa parent_id = id dobija glavnu lokaciju sa istim PIB-om,
--      ali samo kad je takva glavna lokacija tacno jedna;
--   2. glavna lokacija (is_duplicate = 0) dobija parent_id = id.
--
-- Rucno, posle deploy-a, na prod bazi. Idempotentno: drugo pokretanje ne menja nista.

-- Pre: redovi koji ce biti ispravljeni.
SELECT b.id, b.bl_naziv, b.bl_naziv_sufix, b.bl_adresa, b.pib, b.is_duplicate, b.parent_id AS stari_parent,
       IF(b.is_duplicate = 0, b.id, g.id) AS novi_parent
FROM blokacijas b
LEFT JOIN (SELECT pib, MIN(id) AS id FROM blokacijas WHERE is_duplicate = 0 GROUP BY pib HAVING COUNT(*) = 1) g ON g.pib = b.pib
WHERE (b.is_duplicate = 1 AND b.parent_id = b.id)
   OR (b.is_duplicate = 0 AND NOT (b.parent_id <=> b.id));

UPDATE blokacijas b
JOIN (SELECT pib, MIN(id) AS id FROM blokacijas WHERE is_duplicate = 0 GROUP BY pib HAVING COUNT(*) = 1) g ON g.pib = b.pib
SET b.parent_id = g.id
WHERE b.is_duplicate = 1 AND b.parent_id = b.id;

UPDATE blokacijas
SET parent_id = id
WHERE is_duplicate = 0 AND NOT (parent_id <=> id);

-- Posle: mora biti prazno. Red koji ostane je podlokacija bez jedinstvene glavne lokacije sa istim PIB-om.
SELECT id, bl_naziv, bl_adresa, pib, is_duplicate, parent_id
FROM blokacijas
WHERE (is_duplicate = 1 AND (parent_id = id OR parent_id IS NULL))
   OR (is_duplicate = 0 AND NOT (parent_id <=> id));
